<?php

namespace Tests\Unit;

use App\Services\RecordMatcher;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * T-F6.6: titels en artiesten schoonmaken voordat ze worden vergeleken.
 */
class RecordMatcherNormalizeTest extends TestCase
{
    public static function titels(): array
    {
        return [
            'hoofdletters' => ['THRILLER', 'thriller'],
            'ronde haakjes' => ['Thriller (25th Anniversary Edition)', 'thriller'],
            'vierkante haakjes' => ['Abbey Road [Remastered]', 'abbey road'],
            'leestekens' => ["Sgt. Pepper's Lonely Hearts Club Band!", 'sgt peppers lonely hearts club band'],
            'dubbele spaties' => ['  Kind   of Blue ', 'kind of blue'],
            'letters met accenten blijven staan' => ['Ágætis Byrjun', 'ágætis byrjun'],
            'titel met alleen haakjes' => ['( )', '( )'],
        ];
    }

    #[DataProvider('titels')]
    public function test_titel_wordt_schoongemaakt(string $titel, string $verwacht): void
    {
        $this->assertSame($verwacht, (new RecordMatcher)->normalize($titel));
    }

    public function test_the_aan_het_begin_van_een_artiest_telt_niet_mee(): void
    {
        $matcher = new RecordMatcher;

        $this->assertSame('beatles', $matcher->normalizeArtist('The Beatles'));
        $this->assertSame($matcher->normalizeArtist('Beatles'), $matcher->normalizeArtist('THE BEATLES'));
        $this->assertSame('theory of a deadman', $matcher->normalizeArtist('Theory of a Deadman'));
    }
}
