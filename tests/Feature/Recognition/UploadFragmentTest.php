<?php

namespace Tests\Feature\Recognition;

use App\Models\User;
use App\Services\Audd\AuddStub;
use Illuminate\Foundation\Console\ServeCommand;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Testscenario's F4, F5 en F7 uit het testplan: fragment uploaden en naar Audd.io sturen.
 * Audd.io wordt vervangen door de stub (vaste antwoorden); er gaan geen echte verzoeken uit.
 */
class UploadFragmentTest extends TestCase
{
    use RefreshDatabase;

    private User $gebruiker;

    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        $this->gebruiker = User::factory()->create();
    }

    private function upload(UploadedFile $bestand)
    {
        return $this->actingAs($this->gebruiker)->from('/upload')->post('/upload', ['fragment' => $bestand]);
    }

    private function mp3(): UploadedFile
    {
        return UploadedFile::fake()->create('fragment.mp3', 300, 'audio/mpeg');
    }

    public function test_uploadscherm_alleen_voor_ingelogde_gebruikers(): void
    {
        $this->get('/upload')->assertRedirect('/login');

        $this->actingAs($this->gebruiker)->get('/upload')
            ->assertOk()
            ->assertSee('Fragment uploaden')
            ->assertSee('mp3, wav of m4a');
    }

    public function test_f4_1_en_f5_1_geldig_fragment_wordt_herkend(): void
    {
        AuddStub::register('match');

        $this->upload($this->mp3())
            ->assertRedirect('/upload/resultaat');

        $this->get('/upload/resultaat')
            ->assertOk()
            ->assertSee('Billie Jean – Michael Jackson')
            ->assertSee('Album: Thriller, 1982');
    }

    public function test_f5_2_fragment_en_api_sleutel_gaan_naar_audd(): void
    {
        AuddStub::register('match');

        $this->upload($this->mp3());

        // Mock: controleer welk verzoek er naar Audd.io is gestuurd.
        Http::assertSent(fn (Request $request) => $request->url() === 'https://api.audd.io/'
            && $request->hasFile('file', null, 'fragment.mp3')
            && collect($request->data())->firstWhere('name', 'api_token')['contents'] === 'test-token');
    }

    public function test_f4_2_wav_en_m4a_worden_geaccepteerd(): void
    {
        AuddStub::register('match');

        $this->upload(UploadedFile::fake()->create('fragment.wav', 300, 'audio/wav'))->assertSessionHasNoErrors();
        $this->upload(UploadedFile::fake()->create('fragment.m4a', 300, 'audio/mp4'))->assertSessionHasNoErrors();
    }

    public function test_f4_3_zonder_bestand_komt_een_melding(): void
    {
        $this->actingAs($this->gebruiker)->from('/upload')->post('/upload', [])
            ->assertSessionHasErrors(['fragment' => 'Kies een fragment om te laten herkennen.']);

        Http::assertNothingSent();
    }

    public function test_f7_1_geen_match_geeft_een_melding(): void
    {
        AuddStub::register('no_match');

        $this->upload($this->mp3())
            ->assertSessionHas('error', 'Geen nummer herkend. Probeer een langer fragment of neem dichter bij de speaker op.');
    }

    public function test_f7_2_te_groot_bestand_wordt_niet_verstuurd(): void
    {
        $this->upload(UploadedFile::fake()->create('groot.mp3', 12 * 1024, 'audio/mpeg'))
            ->assertSessionHasErrors(['fragment' => 'Het bestand is te groot. Het mag maximaal 10 MB zijn.']);

        Http::assertNothingSent();
    }

    public function test_f7_3_verkeerd_bestandstype_wordt_niet_verstuurd(): void
    {
        $this->upload(UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'))
            ->assertSessionHasErrors('fragment');

        Http::assertNothingSent();
    }

    public function test_f7_4_tekstbestand_hernoemd_naar_mp3_wordt_geweigerd(): void
    {
        $this->upload(UploadedFile::fake()->create('nep.mp3', 10, 'text/plain'))
            ->assertSessionHasErrors('fragment');

        Http::assertNothingSent();
    }

    public function test_f7_5_audd_niet_bereikbaar_geeft_een_melding(): void
    {
        AuddStub::register('unavailable');

        $this->upload($this->mp3())
            ->assertSessionHas('error', 'De herkenning is nu niet beschikbaar. Probeer het later opnieuw.');
    }

    public function test_f7_6_foutmelding_van_audd_geeft_dezelfde_melding(): void
    {
        AuddStub::register('error');
        Log::spy();

        $this->upload($this->mp3())
            ->assertSessionHas('error', 'De herkenning is nu niet beschikbaar. Probeer het later opnieuw.');

        // De gebruiker ziet de foutcode niet; die staat alleen in het log.
        Log::shouldHaveReceived('warning')->once()->withArgs(fn (string $melding, array $context) => $context['code'] === 900);
    }

    public function test_f7_2_bestand_boven_de_limiet_van_php_geeft_een_melding(): void
    {
        $this->actingAs($this->gebruiker)
            ->call('POST', '/upload', server: ['CONTENT_LENGTH' => 5 * 1024 ** 3])
            ->assertRedirect('/upload?te_groot=1');

        $this->actingAs($this->gebruiker)->get('/upload?te_groot=1')
            ->assertSee('Het bestand is te groot. Het mag maximaal 10 MB zijn.');
    }

    /**
     * T-T5: het fragment wordt na de herkenning verwijderd, ook als de herkenning mislukt.
     */
    #[DataProvider('scenarios')]
    public function test_t5_fragment_wordt_altijd_verwijderd(string $scenario): void
    {
        Storage::fake('local');
        AuddStub::register($scenario);

        // Een echt bestand op de schijf, zoals PHP dat bij een upload ook neerzet.
        $pad = tempnam(sys_get_temp_dir(), 'fragment');
        file_put_contents($pad, 'geluid');
        $bestand = new class($pad, 'fragment.mp3', 'audio/mpeg', null, true) extends UploadedFile
        {
            public function getMimeType(): string
            {
                return 'audio/mpeg';
            }
        };

        $this->upload($bestand)->assertSessionHasNoErrors();

        Http::assertSentCount(1);
        $this->assertFileDoesNotExist($pad);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public static function scenarios(): array
    {
        return array_combine(AuddStub::SCENARIOS, array_map(fn ($s) => [$s], AuddStub::SCENARIOS));
    }

    public function test_lokale_server_krijgt_de_instellingen_voor_uploads_mee(): void
    {
        foreach (['PHP_INI_SCAN_DIR', 'TEMP', 'TMP'] as $variabele) {
            $this->assertContains($variabele, ServeCommand::$passthroughVariables);
        }

        $this->assertStringEndsWith(base_path('php'), $_ENV['PHP_INI_SCAN_DIR']);
        $this->assertSame('12M', parse_ini_file(base_path('php/uploads.ini'))['upload_max_filesize']);
    }
}
