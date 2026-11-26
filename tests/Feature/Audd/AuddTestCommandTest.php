<?php

namespace Tests\Feature\Audd;

use App\Services\Audd\AuddClient;
use App\Services\Audd\AuddStub;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Test het testscript (php artisan audd:test) in de stub-modus, voor alle vier de scenario's.
 */
class AuddTestCommandTest extends TestCase
{
    private string $file;

    /** Bewaar het nepbestand zolang de test loopt, anders ruimt PHP het tijdelijke bestand op. */
    private UploadedFile $upload;

    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        $this->upload = UploadedFile::fake()->create('fragment.mp3', 100, 'audio/mpeg');
        $this->file = $this->upload->getRealPath();
    }

    private function useStubMode(string $scenario): void
    {
        config(['services.audd.stub' => true, 'services.audd.stub_scenario' => $scenario, 'services.audd.token' => null]);
        $this->app->forgetInstance(AuddClient::class);
        AuddStub::register($scenario);
    }

    public function test_toont_het_herkende_nummer(): void
    {
        $this->useStubMode('match');

        $this->artisan('audd:test', ['file' => $this->file])
            ->expectsOutputToContain('Stub-modus staat aan')
            ->expectsOutputToContain('Nummer herkend')
            ->expectsOutputToContain('Billie Jean')
            ->assertSuccessful();
    }

    public function test_meldt_als_er_geen_nummer_is_herkend(): void
    {
        $this->useStubMode('no_match');

        $this->artisan('audd:test', ['file' => $this->file])
            ->expectsOutputToContain('Geen nummer herkend')
            ->assertSuccessful();
    }

    public function test_toont_de_foutmelding_van_audd(): void
    {
        $this->useStubMode('error');

        $this->artisan('audd:test', ['file' => $this->file])
            ->expectsOutputToContain('code 900')
            ->assertFailed();
    }

    public function test_meldt_als_audd_niet_bereikbaar_is(): void
    {
        $this->useStubMode('unavailable');

        $this->artisan('audd:test', ['file' => $this->file])
            ->expectsOutputToContain('niet bereikbaar')
            ->assertFailed();
    }

    public function test_meldt_als_het_bestand_niet_bestaat(): void
    {
        $this->artisan('audd:test', ['file' => 'bestaat-niet.mp3'])
            ->expectsOutputToContain('Bestand niet gevonden')
            ->assertFailed();
    }
}
