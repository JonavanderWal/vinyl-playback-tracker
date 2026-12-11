<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadFragmentRequest;
use App\Models\Record;
use App\Models\User;
use App\Services\Audd\AuddClient;
use App\Services\Audd\AuddException;
use App\Services\RecordMatcher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Van fragment tot luistermoment: uploaden, laten herkennen door Audd.io (of de stub),
 * de juiste plaat zoeken en het luistermoment opslaan.
 *
 * De uitkomst staat in de sessie onder 'recognition', zodat het resultaatscherm die kan tonen
 * en de gebruiker een plaat kan kiezen zonder het fragment opnieuw te uploaden.
 */
class RecognitionController extends Controller
{
    private const SAVED = 'opgeslagen';

    private const CHOOSE = 'kiezen';

    private const NOT_IN_COLLECTION = 'niet_in_collectie';

    public function create(): View
    {
        return view('recognitions.create');
    }

    public function store(UploadFragmentRequest $request, AuddClient $audd, RecordMatcher $matcher): RedirectResponse
    {
        $fragment = $request->file('fragment');
        $path = $fragment->getRealPath();

        // Een oud resultaat mag niet blijven staan als deze herkenning mislukt.
        $request->session()->forget('recognition');

        try {
            $result = $audd->recognize($path, $fragment->getClientOriginalName());
        } catch (AuddException $e) {
            Log::warning('Herkenning via Audd.io mislukt', ['melding' => $e->getMessage(), 'code' => $e->errorCode]);

            return redirect()->route('recognitions.create')
                ->with('error', 'De herkenning is nu niet beschikbaar. Probeer het later opnieuw.');
        } finally {
            // Altijd verwijderen, ook als de herkenning mislukt: ik bewaar geen muziek (AVG en auteursrecht).
            File::delete($path);
        }

        if (! $result->matched) {
            return redirect()->route('recognitions.create')
                ->with('error', 'Geen nummer herkend. Probeer een langer fragment of neem dichter bij de speaker op.');
        }

        $records = $matcher->findCandidates($request->user(), $result);

        $recognition = [
            'title' => $result->title,
            'artist' => $result->artist,
            'album' => $result->album,
            'year' => $result->releaseYear(),
            'listened_at' => now()->toIso8601String(),
            'record_ids' => $records->modelKeys(),
            'outcome' => $records->isEmpty() ? self::NOT_IN_COLLECTION : self::CHOOSE,
        ];

        // Precies één plaat past: dan is het zeker en sla ik het luistermoment automatisch op.
        if ($records->count() === 1) {
            $recognition = $this->saveListen($request->user(), $records->first(), $recognition);
        }

        $request->session()->put('recognition', $recognition);

        return redirect()->route('recognitions.result');
    }

    /**
     * Het resultaat van de laatste herkenning.
     */
    public function result(Request $request): View|RedirectResponse
    {
        $recognition = $request->session()->get('recognition');

        if ($recognition === null) {
            return redirect()->route('recognitions.create');
        }

        return view('recognitions.result', [
            'recognition' => $recognition,
            'records' => $recognition['outcome'] === self::CHOOSE
                ? $request->user()->records()->whereKey($recognition['record_ids'])->orderBy('title')->get()
                : collect(),
            'listenedAt' => Carbon::parse($recognition['listened_at']),
        ]);
    }

    /**
     * Meerdere platen passen: de gebruiker heeft de juiste plaat gekozen.
     */
    public function choose(Request $request): RedirectResponse
    {
        $recognition = $request->session()->get('recognition');

        // Geen open keuze (meer), bijvoorbeeld na twee keer klikken: niet nog een keer opslaan.
        if (($recognition['outcome'] ?? null) !== self::CHOOSE) {
            return redirect()->route('recognitions.result');
        }

        $validated = $request->validate(
            ['record_id' => ['required', Rule::in($recognition['record_ids'])]],
            ['record_id.*' => 'Kies een plaat uit de lijst.'],
        );

        $record = $request->user()->records()->findOrFail($validated['record_id']);

        $request->session()->put('recognition', $this->saveListen($request->user(), $record, $recognition));

        return redirect()->route('recognitions.result');
    }

    /**
     * Slaat het luistermoment op en geeft de bijgewerkte uitkomst terug.
     */
    private function saveListen(User $user, Record $record, array $recognition): array
    {
        $user->listens()->create([
            'record_id' => $record->id,
            'recognized_title' => $recognition['title'],
            'recognized_artist' => $recognition['artist'],
            'recognized_album' => $recognition['album'],
            'listened_at' => Carbon::parse($recognition['listened_at']),
        ]);

        return [...$recognition, 'outcome' => self::SAVED, 'record_title' => $record->title];
    }
}
