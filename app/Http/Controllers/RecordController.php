<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRecordRequest;
use App\Http\Requests\UpdateRecordRequest;
use App\Models\Record;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Mijn collectie: platen bekijken, toevoegen, bewerken en verwijderen.
 * Alles gaat via de ingelogde gebruiker, zodat iemand alleen zijn eigen platen ziet.
 */
class RecordController extends Controller
{
    public function index(Request $request): View
    {
        $zoek = trim((string) $request->query('q'));

        $records = $request->user()->records()
            ->when($zoek !== '', fn ($query) => $query->where(fn ($q) => $q
                ->where('title', 'like', "%{$zoek}%")
                ->orWhere('artist', 'like', "%{$zoek}%")))
            ->orderBy('artist')
            ->orderBy('title')
            ->get();

        return view('records.index', ['records' => $records, 'zoek' => $zoek]);
    }

    public function create(): View
    {
        return view('records.create', ['record' => new Record]);
    }

    public function store(StoreRecordRequest $request): RedirectResponse
    {
        $record = $request->user()->records()->create($request->validated());

        return redirect()->route('records.index')->with('status', "\"{$record->title}\" is toegevoegd aan je collectie.");
    }

    public function edit(Record $record): View
    {
        Gate::authorize('update', $record);

        return view('records.edit', ['record' => $record]);
    }

    public function update(UpdateRecordRequest $request, Record $record): RedirectResponse
    {
        Gate::authorize('update', $record);

        $record->update($request->validated());

        return redirect()->route('records.index')->with('status', "\"{$record->title}\" is bijgewerkt.");
    }

    public function destroy(Record $record): RedirectResponse
    {
        Gate::authorize('delete', $record);

        $record->delete();

        return redirect()->route('records.index')->with('status', "\"{$record->title}\" is verwijderd.");
    }
}
