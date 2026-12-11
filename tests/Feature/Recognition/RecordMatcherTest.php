<?php

namespace Tests\Feature\Recognition;

use App\Models\Record;
use App\Models\User;
use App\Services\Audd\RecognitionResult;
use App\Services\RecordMatcher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Testscenario F6 uit het testplan: de juiste plaat zoeken bij een herkend nummer.
 */
class RecordMatcherTest extends TestCase
{
    use RefreshDatabase;

    private User $jona;

    protected function setUp(): void
    {
        parent::setUp();

        $this->jona = User::factory()->create();
    }

    private function plaat(string $titel, string $artiest): Record
    {
        return Record::factory()->for($this->jona)->create(['title' => $titel, 'artist' => $artiest]);
    }

    /** @return array<int, string> de titels van de gevonden platen */
    private function gevonden(string $artiest, ?string $album): array
    {
        $result = RecognitionResult::match($artiest, 'Een nummer', $album, null, null);

        return (new RecordMatcher)->findCandidates($this->jona, $result)->pluck('title')->all();
    }

    public function test_f6_1_vindt_de_plaat_met_dezelfde_artiest_en_hetzelfde_album(): void
    {
        $this->plaat('Thriller', 'Michael Jackson');
        $this->plaat('Bad', 'Michael Jackson');

        $this->assertSame(['Thriller'], $this->gevonden('Michael Jackson', 'Thriller'));
    }

    public function test_f6_2_afwijkende_albumnaam_past_toch(): void
    {
        $this->plaat('Thriller', 'Michael Jackson');

        $this->assertSame(['Thriller'], $this->gevonden('Michael Jackson', 'Thriller (Remastered)'));
    }

    public function test_f6_3_artiest_met_of_zonder_the_past(): void
    {
        $this->plaat('Abbey Road', 'Beatles');

        $this->assertSame(['Abbey Road'], $this->gevonden('The Beatles', 'Abbey Road'));
    }

    public function test_f6_4_zonder_album_passen_alle_platen_van_de_artiest(): void
    {
        $this->plaat('Thriller', 'Michael Jackson');
        $this->plaat('Bad', 'Michael Jackson');
        $this->plaat('Rumours', 'Fleetwood Mac');

        $this->assertSame(['Bad', 'Thriller'], $this->gevonden('Michael Jackson', null));
    }

    public function test_zelfde_albumnaam_van_een_andere_artiest_past_niet(): void
    {
        $this->plaat('Greatest Hits', 'Queen');

        $this->assertSame([], $this->gevonden('ABBA', 'Greatest Hits'));
    }

    public function test_f2_6_platen_van_een_andere_gebruiker_tellen_niet_mee(): void
    {
        Record::factory()->create(['title' => 'Thriller', 'artist' => 'Michael Jackson']);

        $this->assertSame([], $this->gevonden('Michael Jackson', 'Thriller'));
    }

    public function test_geen_match_van_audd_geeft_geen_platen(): void
    {
        $this->plaat('Thriller', 'Michael Jackson');

        $this->assertCount(0, (new RecordMatcher)->findCandidates($this->jona, RecognitionResult::noMatch()));
    }
}
