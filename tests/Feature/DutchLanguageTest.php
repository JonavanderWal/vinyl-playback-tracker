<?php

namespace Tests\Feature;

use App\Models\Record;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

/**
 * De hele app is in het Nederlands, ook de schermen en meldingen van Laravel Breeze (T-F1.1 t/m T-F1.5).
 */
class DutchLanguageTest extends TestCase
{
    use RefreshDatabase;

    public function test_schermen_voor_accounts_zijn_nederlands(): void
    {
        $this->get('/login')->assertSee('Inloggen')->assertSee('Wachtwoord vergeten?')->assertDontSee('Log in')
            ->assertSee('Nog geen account?')->assertSee(route('register'));
        $this->get('/register')->assertSee('Account aanmaken')->assertSee('Wachtwoord herhalen')->assertDontSee('Register');
        $this->get('/forgot-password')->assertSee('Stuur mij een link');

        $this->actingAs(User::factory()->create())->get('/profile')
            ->assertSee('Profielgegevens')
            ->assertSee('Wachtwoord wijzigen')
            ->assertSee('Account verwijderen');
    }

    public function test_elke_tekst_in_de_schermen_heeft_een_vertaling(): void
    {
        $vertalingen = json_decode(File::get(lang_path('nl.json')), true, flags: JSON_THROW_ON_ERROR);

        foreach (File::allFiles(resource_path('views')) as $bestand) {
            preg_match_all('/__\((?:\'((?:[^\'\\\\]|\\\\.)*)\'|"([^"]*)")\)/', $bestand->getContents(), $gevonden, PREG_SET_ORDER);

            foreach ($gevonden as $tekst) {
                $sleutel = stripslashes($tekst[1] !== '' ? $tekst[1] : $tekst[2]);
                $this->assertArrayHasKey($sleutel, $vertalingen, $bestand->getRelativePathname());
            }
        }
    }

    public function test_f1_2_en_f1_3_meldingen_bij_registreren(): void
    {
        User::factory()->create(['email' => 'jona@test.nl']);

        $this->post('/register', ['name' => '', 'email' => 'jona@test.nl', 'password' => 'wachtwoord1', 'password_confirmation' => 'anders'])
            ->assertSessionHasErrors([
                'name' => 'Vul dit veld in: naam.',
                'email' => 'Dit e-mailadres is al in gebruik.',
                'password' => 'De wachtwoorden zijn niet gelijk.',
            ]);

        $this->post('/register', ['name' => 'Jona', 'email' => 'geen-adres', 'password' => 'kort', 'password_confirmation' => 'kort'])
            ->assertSessionHasErrors([
                'email' => 'Vul een geldig e-mailadres in.',
                'password' => 'Gebruik minimaal 8 tekens voor wachtwoord.',
            ]);
    }

    public function test_f1_5_melding_bij_fout_wachtwoord(): void
    {
        $gebruiker = User::factory()->create();

        $this->post('/login', ['email' => $gebruiker->email, 'password' => 'fout'])
            ->assertSessionHasErrors(['email' => 'Deze gegevens kloppen niet.']);
    }

    public function test_foutpaginas_zijn_nederlands(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/bestaat-niet')->assertNotFound()->assertSee('Pagina niet gevonden');
        $this->get('/records/'.Record::factory()->create()->id.'/edit')->assertForbidden()->assertSee('Je hebt geen toegang tot deze pagina');
    }
}
