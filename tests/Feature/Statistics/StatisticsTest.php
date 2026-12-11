<?php

namespace Tests\Feature\Statistics;

use App\Models\Listen;
use App\Models\Record;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * T-F8 en T-F2.5: de meest gedraaide platen en de favoriete artiesten van de gebruiker.
 */
class StatisticsTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }

    /** Maakt een plaat die een aantal keer is gedraaid. */
    private function plaat(string $title, string $artist, int $aantal, ?User $user = null): Record
    {
        $user ??= $this->user;
        $record = Record::factory()->for($user)->create(['title' => $title, 'artist' => $artist]);
        Listen::factory()->count($aantal)->for($user)->for($record)->create();

        return $record;
    }

    /** Opent de pagina en geeft een statistiek terug als naam => aantal, in de volgorde van het scherm. */
    private function statistiek(string $naam, ?User $user = null): array
    {
        return $this->actingAs($user ?? $this->user)->get('/statistieken')
            ->assertOk()
            ->viewData($naam)
            ->pluck('count', 'name')
            ->all();
    }

    // T-F8.1
    public function test_meest_gedraaide_platen_met_de_testdata_uit_de_seeder(): void
    {
        $this->seed(DatabaseSeeder::class);
        $jona = User::firstWhere('email', 'jona@test.nl');

        $this->assertSame(
            ['Thriller' => 12, 'Abbey Road' => 7, 'Rumours' => 6, 'Bad' => 3, 'Kind of Blue' => 2],
            $this->statistiek('topRecords', $jona),
        );
    }

    // T-F8.1
    public function test_platen_staan_op_het_scherm_in_de_juiste_volgorde_met_een_staaf(): void
    {
        $this->plaat('Rumours', 'Fleetwood Mac', 1);
        $this->plaat('Thriller', 'Michael Jackson', 4);

        $this->actingAs($this->user)->get('/statistieken')
            ->assertSeeInOrder(['Meest gedraaide platen', 'Thriller', 'width: 100%', '4×', 'Rumours', 'width: 25%', '1×'], false);
    }

    // T-F8.1
    public function test_alleen_de_top_5_en_geen_platen_die_nooit_zijn_gedraaid(): void
    {
        foreach (range(1, 6) as $i) {
            $this->plaat("Plaat {$i}", "Artiest {$i}", $i);
        }
        $this->plaat('Nooit gedraaid', 'Niemand', 0);

        $this->assertSame(
            ['Plaat 6' => 6, 'Plaat 5' => 5, 'Plaat 4' => 4, 'Plaat 3' => 3, 'Plaat 2' => 2],
            $this->statistiek('topRecords'),
        );
        $this->assertSame(
            ['Artiest 6' => 6, 'Artiest 5' => 5, 'Artiest 4' => 4, 'Artiest 3' => 3, 'Artiest 2' => 2],
            $this->statistiek('topArtists'),
        );
    }

    // T-F8.2
    public function test_favoriete_artiesten_met_de_testdata_uit_de_seeder(): void
    {
        $this->seed(DatabaseSeeder::class);
        $jona = User::firstWhere('email', 'jona@test.nl');

        // Michael Jackson heeft twee platen: Thriller (12) en Bad (3).
        $this->assertSame(
            ['Michael Jackson' => 15, 'The Beatles' => 7, 'Fleetwood Mac' => 6, 'Miles Davis' => 2],
            $this->statistiek('topArtists', $jona),
        );
    }

    // T-F8.2
    public function test_artiesten_staan_op_het_scherm_in_de_juiste_volgorde(): void
    {
        $this->plaat('Rumours', 'Fleetwood Mac', 1);
        $this->plaat('Thriller', 'Michael Jackson', 4);

        $this->actingAs($this->user)->get('/statistieken')
            ->assertSeeInOrder(['Favoriete artiesten', '1. Michael Jackson', '4 keer gedraaid', '2. Fleetwood Mac', '1 keer gedraaid']);
    }

    // T-F8.3
    public function test_melding_als_er_nog_geen_luistermomenten_zijn(): void
    {
        Record::factory()->for($this->user)->create();

        $this->actingAs($this->user)->get('/statistieken')
            ->assertOk()
            ->assertSeeText('Nog geen luistermomenten. Upload een fragment om te beginnen.')
            ->assertDontSee('Meest gedraaide platen');
    }

    // T-F8.4
    public function test_verschillende_schrijfwijzen_van_een_artiest_tellen_samen(): void
    {
        $this->plaat('Help!', 'beatles', 1);
        $this->plaat('Abbey Road', 'The Beatles', 3);

        // De naam van de meest gedraaide plaat staat op het scherm.
        $this->assertSame(['The Beatles' => 4], $this->statistiek('topArtists'));
    }

    // T-F8.5
    public function test_gelijk_aantal_staat_op_alfabet(): void
    {
        $this->plaat('Rumours', 'Fleetwood Mac', 2);
        $this->plaat('abbey Road', 'the Beatles', 2);
        $this->plaat('Bad', 'Michael Jackson', 2);

        $this->assertSame(['abbey Road', 'Bad', 'Rumours'], array_keys($this->statistiek('topRecords')));
        $this->assertSame(['Fleetwood Mac', 'Michael Jackson', 'the Beatles'], array_keys($this->statistiek('topArtists')));
    }

    // T-F2.5
    public function test_statistieken_tellen_alleen_eigen_luistermomenten(): void
    {
        $ander = User::factory()->create();
        $this->plaat('Thriller', 'Michael Jackson', 5, $ander);
        $this->plaat('Rumours', 'Fleetwood Mac', 3, $ander);
        $this->plaat('Thriller', 'Michael Jackson', 1);

        $this->assertSame(['Thriller' => 1], $this->statistiek('topRecords'));
        $this->assertSame(['Michael Jackson' => 1], $this->statistiek('topArtists'));
    }

    // T-F1.6
    public function test_zonder_inloggen_naar_het_inlogscherm(): void
    {
        $this->get('/statistieken')->assertRedirect('/login');
    }

    public function test_menu_heeft_een_link_naar_statistieken(): void
    {
        $this->actingAs($this->user)->get('/records')->assertSee(route('statistics.index'));
    }
}
