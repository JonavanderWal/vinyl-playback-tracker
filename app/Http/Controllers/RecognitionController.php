<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadFragmentRequest;
use App\Services\Audd\AuddClient;
use App\Services\Audd\AuddException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

/**
 * Fragment uploaden: het geluidsfragment gaat naar Audd.io (of naar de stub) om het nummer te herkennen.
 */
class RecognitionController extends Controller
{
    public function create(): View
    {
        return view('recognitions.create');
    }

    public function store(UploadFragmentRequest $request, AuddClient $audd): RedirectResponse
    {
        $fragment = $request->file('fragment');

        try {
            // Het fragment wordt niet opgeslagen: Audd.io krijgt het tijdelijke uploadbestand,
            // dat PHP na het verzoek zelf weer verwijdert.
            $result = $audd->recognize($fragment->getRealPath(), $fragment->getClientOriginalName());
        } catch (AuddException $e) {
            Log::warning('Herkenning via Audd.io mislukt', ['melding' => $e->getMessage(), 'code' => $e->errorCode]);

            return back()->with('error', 'De herkenning is nu niet beschikbaar. Probeer het later opnieuw.');
        }

        if (! $result->matched) {
            return back()->with('error', 'Geen nummer herkend. Probeer een langer fragment of neem dichter bij de speaker op.');
        }

        $album = $result->album ? " (album: {$result->album}".($result->releaseYear() ? ", {$result->releaseYear()}" : '').')' : '';

        return back()->with('status', "Herkend: {$result->title} – {$result->artist}{$album}");
    }
}
