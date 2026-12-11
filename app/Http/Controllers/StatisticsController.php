<?php

namespace App\Http\Controllers;

use App\Services\RecordMatcher;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * Statistieken: de meest gedraaide platen en de favoriete artiesten van de ingelogde gebruiker.
 */
class StatisticsController extends Controller
{
    /** Zoveel platen en artiesten staan er maximaal op de pagina. */
    private const TOP = 5;

    public function index(Request $request, RecordMatcher $matcher): View
    {
        // Alleen eigen platen die minstens één keer zijn gedraaid, met het aantal luistermomenten erbij.
        $records = $request->user()->records()
            ->has('listens')
            ->withCount('listens')
            ->get();

        return view('statistics.index', [
            'topRecords' => $this->top(
                $records->map(fn ($record) => [
                    'name' => $record->title,
                    'artist' => $record->artist,
                    'count' => $record->listens_count,
                ])
            ),
            'topArtists' => $this->topArtists($records, $matcher),
        ]);
    }

    /**
     * Telt de luistermomenten per artiest. "Beatles" en "The Beatles" horen bij elkaar;
     * de naam van de meest gedraaide plaat komt op het scherm.
     */
    private function topArtists(Collection $records, RecordMatcher $matcher): Collection
    {
        return $this->top(
            $records
                ->groupBy(fn ($record) => $matcher->normalizeArtist($record->artist))
                ->map(fn (Collection $group) => [
                    'name' => $group->sortByDesc('listens_count')->first()->artist,
                    'count' => $group->sum('listens_count'),
                ])
        );
    }

    /**
     * Het hoogste aantal bovenaan. Bij een gelijk aantal blijft de volgorde van het alfabet staan.
     */
    private function top(Collection $items): Collection
    {
        return $items
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->sortByDesc('count')
            ->take(self::TOP)
            ->values();
    }
}
