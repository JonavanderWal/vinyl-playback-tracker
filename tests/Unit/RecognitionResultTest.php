<?php

namespace Tests\Unit;

use App\Services\Audd\RecognitionResult;
use PHPUnit\Framework\TestCase;

class RecognitionResultTest extends TestCase
{
    public function test_haalt_het_jaar_uit_een_volledige_datum(): void
    {
        $result = RecognitionResult::match('Michael Jackson', 'Billie Jean', 'Thriller', '1982-11-30', 'Epic');

        $this->assertSame(1982, $result->releaseYear());
    }

    public function test_geeft_null_als_er_geen_datum_is(): void
    {
        $result = RecognitionResult::match('Artiest', 'Titel', null, null, null);

        $this->assertNull($result->releaseYear());
    }

    public function test_geeft_null_bij_een_onleesbare_datum(): void
    {
        $result = RecognitionResult::match('Artiest', 'Titel', null, 'onbekend', null);

        $this->assertNull($result->releaseYear());
    }

    public function test_geen_match_heeft_geen_gegevens(): void
    {
        $result = RecognitionResult::noMatch();

        $this->assertFalse($result->matched);
        $this->assertNull($result->artist);
        $this->assertNull($result->releaseYear());
    }
}
