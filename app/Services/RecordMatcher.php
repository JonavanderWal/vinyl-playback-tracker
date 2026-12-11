<?php

namespace App\Services;

use App\Models\Record;
use App\Models\User;
use App\Services\Audd\RecognitionResult;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Zoekt bij een herkend nummer de passende platen in de collectie van een gebruiker
 * (alternatief C uit het technisch ontwerp, hoofdstuk 6).
 *
 * Een plaat past als de artiest én het album gelijk zijn. Namen worden eerst "schoongemaakt",
 * zodat bijvoorbeeld "Thriller (Remastered)" ook past bij "Thriller".
 */
class RecordMatcher
{
    /**
     * @return Collection<int, Record> geen, één of meerdere platen die passen
     */
    public function findCandidates(User $user, RecognitionResult $result): Collection
    {
        if (! $result->matched) {
            return collect();
        }

        $artist = $this->normalizeArtist($result->artist);
        $album = blank($result->album) ? null : $this->normalize($result->album);

        // Alleen de platen van deze gebruiker, nooit die van een ander.
        return $user->records()
            ->orderBy('title')
            ->get()
            ->filter(fn (Record $record) => $this->normalizeArtist($record->artist) === $artist)
            // Zonder album van Audd.io kan ik alleen op artiest zoeken.
            ->filter(fn (Record $record) => $album === null || $this->normalize($record->title) === $album)
            ->values();
    }

    /**
     * Maakt een titel schoon: kleine letters, zonder tekst tussen haakjes, leestekens en dubbele spaties.
     */
    public function normalize(string $text): string
    {
        $clean = preg_replace('/\([^)]*\)|\[[^\]]*\]/u', ' ', Str::lower($text));
        $clean = Str::squish(preg_replace('/[\p{P}\p{S}]+/u', '', $clean));

        // Bestaat een titel alleen uit haakjes of leestekens, dan vergelijk ik de originele tekst.
        return $clean !== '' ? $clean : Str::squish(Str::lower($text));
    }

    /**
     * Zelfde als normalize, en zonder "The " aan het begin: "The Beatles" is gelijk aan "Beatles".
     */
    public function normalizeArtist(string $artist): string
    {
        return preg_replace('/^the\s+/', '', $this->normalize($artist));
    }
}
