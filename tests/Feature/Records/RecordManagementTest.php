<?php

namespace Tests\Feature\Records;

use App\Models\Listen;
use App\Models\Record;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Testscenario's F1, F2 en F3 uit het testplan: platen beheren en alleen eigen gegevens zien.
 */
class RecordManagementTest extends TestCase
{
    use RefreshDatabase;

    private function geldigePlaat(array $anders = []): array
    {
        return array_merge([
            'title' => 'Thriller',
            'artist' => 'Michael Jackson',
            'release_year' => 1982,
            'genre' => 'Pop',
            'condition' => 'goed',
        ], $anders);
    }

    // ---------- F1: alleen ingelogd ----------

    public function test_f1_6_collectie_zonder_inloggen_stuurt_naar_inlogscherm(): void
    {
        $this->get('/records')->assertRedirect('/login');
    }

    public function test_startpagina_en_dashboard_gaan_naar_mijn_collectie(): void
    {
        $this->get('/')->assertRedirect('/records');

        $this->actingAs(User::factory()->create())->get('/dashboard')->assertRedirect('/records');
    }

    // ---------- F2: alleen eigen gegevens ----------

    public function test_f2_1_collectie_toont_alleen_eigen_platen(): void
    {
        $jona = User::factory()->create();
        Record::factory()->for($jona)->create(['title' => 'Abbey Road']);
        Record::factory()->create(['title' => 'Plaat van iemand anders']);

        $this->actingAs($jona)->get('/records')
            ->assertOk()
            ->assertSee('Abbey Road')
            ->assertDontSee('Plaat van iemand anders');
    }

    public function test_f2_2_plaat_van_een_ander_bewerken_geeft_403(): void
    {
        $plaat = Record::factory()->create();

        $this->actingAs(User::factory()->create())->get("/records/{$plaat->id}/edit")->assertForbidden();
    }

    public function test_f2_3_plaat_van_een_ander_wijzigen_geeft_403_en_verandert_niets(): void
    {
        $plaat = Record::factory()->create(['title' => 'Origineel']);

        $this->actingAs(User::factory()->create())
            ->put("/records/{$plaat->id}", $this->geldigePlaat(['title' => 'Gehackt']))
            ->assertForbidden();

        $this->assertSame('Origineel', $plaat->fresh()->title);
    }

    public function test_f2_4_plaat_van_een_ander_verwijderen_geeft_403(): void
    {
        $plaat = Record::factory()->create();

        $this->actingAs(User::factory()->create())->delete("/records/{$plaat->id}")->assertForbidden();

        $this->assertModelExists($plaat);
    }

    // ---------- F3: platen beheren ----------

    public function test_f3_1_plaat_toevoegen_met_alle_gegevens(): void
    {
        $jona = User::factory()->create();

        $this->actingAs($jona)->post('/records', $this->geldigePlaat())
            ->assertRedirect('/records')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('records', $this->geldigePlaat(['user_id' => $jona->id]));
        $this->actingAs($jona)->get('/records')->assertSee('Thriller')->assertSee('Michael Jackson')->assertSee('Goed');
    }

    public function test_f3_2_alleen_verplichte_velden_is_genoeg(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/records', ['title' => 'Blue', 'artist' => 'Joni Mitchell'])
            ->assertRedirect('/records');

        $this->assertDatabaseHas('records', ['title' => 'Blue', 'release_year' => null, 'genre' => null, 'condition' => null]);
    }

    public function test_f3_3_titel_en_artiest_zijn_verplicht(): void
    {
        $this->actingAs(User::factory()->create())
            ->from('/records/create')
            ->post('/records', $this->geldigePlaat(['title' => '', 'artist' => '']))
            ->assertRedirect('/records/create')
            ->assertSessionHasErrors(['title' => 'Titel is verplicht.', 'artist' => 'Artiest is verplicht.']);

        $this->assertDatabaseCount('records', 0);
    }

    public function test_f3_4_ongeldig_releasejaar_wordt_geweigerd(): void
    {
        $gebruiker = User::factory()->create();

        foreach ([1800, now()->year + 1, 'abc'] as $jaar) {
            $this->actingAs($gebruiker)->post('/records', $this->geldigePlaat(['release_year' => $jaar]))
                ->assertSessionHasErrors('release_year');
        }

        $this->assertDatabaseCount('records', 0);
    }

    public function test_f3_5_onbekende_conditie_wordt_geweigerd(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/records', $this->geldigePlaat(['condition' => 'kapot']))
            ->assertSessionHasErrors(['condition' => 'Kies een conditie uit de lijst.']);
    }

    public function test_f3_6_te_lange_titel_wordt_geweigerd(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/records', $this->geldigePlaat(['title' => str_repeat('a', 300)]))
            ->assertSessionHasErrors('title');
    }

    public function test_f3_7_plaat_bewerken(): void
    {
        $plaat = Record::factory()->create($this->geldigePlaat());

        $this->actingAs($plaat->user)->get("/records/{$plaat->id}/edit")->assertOk()->assertSee('Thriller');

        $this->actingAs($plaat->user)
            ->put("/records/{$plaat->id}", $this->geldigePlaat(['genre' => 'Funk']))
            ->assertRedirect('/records');

        $this->assertSame('Funk', $plaat->fresh()->genre);
    }

    public function test_f3_8_plaat_verwijderen_verwijdert_ook_de_luistermomenten(): void
    {
        $plaat = Record::factory()->create();
        Listen::factory()->count(3)->for($plaat->user)->for($plaat)->create();

        $this->actingAs($plaat->user)->delete("/records/{$plaat->id}")->assertRedirect('/records');

        $this->assertModelMissing($plaat);
        $this->assertDatabaseCount('listens', 0);
    }

    public function test_f3_9_lege_collectie_toont_een_melding(): void
    {
        $this->actingAs(User::factory()->create())->get('/records')
            ->assertSee('Je collectie is nog leeg');
    }

    public function test_f3_10_zoeken_op_titel_of_artiest(): void
    {
        $jona = User::factory()->create();
        Record::factory()->for($jona)->create(['title' => 'Abbey Road', 'artist' => 'The Beatles']);
        Record::factory()->for($jona)->create(['title' => 'Rumours', 'artist' => 'Fleetwood Mac']);

        $this->actingAs($jona)->get('/records?q=beatles')
            ->assertSee('Abbey Road')
            ->assertDontSee('Rumours');
    }

    public function test_account_verwijderen_verwijdert_ook_platen_en_luistermomenten(): void
    {
        $plaat = Record::factory()->create();
        Listen::factory()->for($plaat->user)->for($plaat)->create();

        $plaat->user->delete();

        $this->assertDatabaseCount('records', 0);
        $this->assertDatabaseCount('listens', 0);
    }
}
