<?php

namespace Tests\Feature\Recognition;

use App\Models\Listen;
use App\Models\Record;
use App\Models\User;
use App\Services\Audd\AuddStub;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Testscenario's F6 en F7 uit het testplan: van upload tot luistermoment.
 * Audd.io wordt vervangen door de stub.
 */
class RegisterListenTest extends TestCase
{
    use RefreshDatabase;

    private User $jona;

    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        $this->jona = User::factory()->create();
        $this->actingAs($this->jona);
    }

    private function plaat(string $titel, string $artiest = 'Michael Jackson'): Record
    {
        return Record::factory()->for($this->jona)->create(['title' => $titel, 'artist' => $artiest]);
    }

    private function upload(string $scenario)
    {
        AuddStub::register($scenario);

        return $this->post('/upload', ['fragment' => UploadedFile::fake()->create('fragment.mp3', 300, 'audio/mpeg')]);
    }

    public function test_f6_1_en_f6_5_precies_een_plaat_slaat_het_luistermoment_automatisch_op(): void
    {
        $this->travelTo('2026-12-11 14:32:00');
        $thriller = $this->plaat('Thriller');
        $this->plaat('Bad');

        $this->upload('match')->assertRedirect('/upload/resultaat');

        $listen = Listen::sole();
        $this->assertSame($this->jona->id, $listen->user_id);
        $this->assertSame($thriller->id, $listen->record_id);
        $this->assertSame('Billie Jean', $listen->recognized_title);
        $this->assertSame('Michael Jackson', $listen->recognized_artist);
        $this->assertSame('Thriller', $listen->recognized_album);
        $this->assertSame('2026-12-11 14:32:00', $listen->listened_at->toDateTimeString());

        $this->get('/upload/resultaat')
            ->assertSee('Herkend en opgeslagen')
            ->assertSee('11-12-2026 om 14:32');
    }

    public function test_resultaat_verversen_slaat_niet_nog_een_keer_op(): void
    {
        $this->plaat('Thriller');
        $this->upload('match');

        $this->get('/upload/resultaat')->assertOk();
        $this->get('/upload/resultaat')->assertOk();

        $this->assertDatabaseCount('listens', 1);
    }

    public function test_f6_4_meerdere_platen_laat_de_gebruiker_kiezen(): void
    {
        $this->plaat('Thriller');
        $bad = $this->plaat('Bad');
        $this->plaat('Rumours', 'Fleetwood Mac');

        $this->upload('no_album')->assertRedirect('/upload/resultaat');

        $this->assertDatabaseCount('listens', 0);
        $this->get('/upload/resultaat')
            ->assertSee('Bij welke plaat hoort dit nummer?')
            ->assertSee('Thriller')
            ->assertSee('Bad')
            ->assertDontSee('Rumours');

        $this->post('/upload/resultaat', ['record_id' => $bad->id])->assertRedirect('/upload/resultaat');

        $this->assertSame($bad->id, Listen::sole()->record_id);
        $this->assertNull(Listen::sole()->recognized_album);
        $this->get('/upload/resultaat')->assertSee('Herkend en opgeslagen');

        // Nog een keer klikken slaat geen tweede luistermoment op.
        $this->post('/upload/resultaat', ['record_id' => $bad->id]);
        $this->assertDatabaseCount('listens', 1);
    }

    public function test_f6_4_alleen_een_plaat_uit_de_lijst_mag_gekozen_worden(): void
    {
        $this->plaat('Thriller');
        $this->plaat('Bad');
        $rumours = $this->plaat('Rumours', 'Fleetwood Mac');
        $vanEenAnder = Record::factory()->create(['title' => 'Thriller', 'artist' => 'Michael Jackson']);

        $this->upload('no_album');

        foreach ([null, $rumours->id, $vanEenAnder->id] as $id) {
            $this->post('/upload/resultaat', ['record_id' => $id])
                ->assertSessionHasErrors(['record_id' => 'Kies een plaat uit de lijst.']);
        }

        $this->assertDatabaseCount('listens', 0);
    }

    public function test_plaat_niet_in_collectie_geeft_een_melding_en_slaat_niets_op(): void
    {
        $this->plaat('Rumours', 'Fleetwood Mac');

        $this->upload('match')->assertRedirect('/upload/resultaat');

        $this->assertDatabaseCount('listens', 0);
        $this->get('/upload/resultaat')
            ->assertSee('Deze plaat staat nog niet in je collectie')
            ->assertSee('Plaat toevoegen');
    }

    public function test_f2_6_luistermoment_komt_nooit_bij_de_plaat_van_een_ander(): void
    {
        Record::factory()->create(['title' => 'Thriller', 'artist' => 'Michael Jackson']);
        $eigen = $this->plaat('Thriller');

        $this->upload('match');

        $this->assertSame($eigen->id, Listen::sole()->record_id);
    }

    public function test_f7_bij_geen_match_of_een_fout_wordt_niets_opgeslagen(): void
    {
        $this->plaat('Thriller');

        $this->upload('no_match')->assertRedirect('/upload')->assertSessionHas('error');

        $this->assertDatabaseCount('listens', 0);
        $this->get('/upload/resultaat')->assertRedirect('/upload');
    }

    public function test_mislukte_herkenning_wist_het_vorige_resultaat(): void
    {
        $this->plaat('Thriller');
        $this->withSession(['recognition' => ['outcome' => 'opgeslagen']]);

        $this->upload('unavailable')->assertRedirect('/upload')->assertSessionMissing('recognition');
    }

    public function test_resultaat_zonder_herkenning_stuurt_naar_het_uploadscherm(): void
    {
        $this->get('/upload/resultaat')->assertRedirect('/upload');
        $this->post('/upload/resultaat', ['record_id' => 1])->assertRedirect('/upload/resultaat');
        $this->assertDatabaseCount('listens', 0);
    }
}
