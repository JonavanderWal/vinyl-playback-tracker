<?php

namespace Tests\Feature\Audd;

use App\Services\Audd\AuddClient;
use App\Services\Audd\AuddException;
use App\Services\Audd\AuddStub;
use App\Services\Audd\AuddUnavailableException;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Test de koppeling met Audd.io. Http::fake() geeft vaste antwoorden terug (stub) en
 * Http::assertSent() controleert welk verzoek er verstuurd is (mock). Er gaat nooit een echt verzoek naar Audd.io.
 */
class AuddClientTest extends TestCase
{
    private const URL = 'https://api.audd.io/';

    protected function setUp(): void
    {
        parent::setUp();

        // Elk verzoek dat niet expliciet is nagebootst, laat de test falen.
        Http::preventStrayRequests();
    }

    private function client(?string $token = 'test-token'): AuddClient
    {
        return new AuddClient(token: $token, url: self::URL, timeout: 5);
    }

    /** Bewaar het nepbestand zolang de test loopt, anders ruimt PHP het tijdelijke bestand op. */
    private UploadedFile $upload;

    private function fragment(): string
    {
        $this->upload = UploadedFile::fake()->create('fragment.mp3', 100, 'audio/mpeg');

        return $this->upload->getRealPath();
    }

    public function test_een_herkend_nummer_wordt_goed_verwerkt(): void
    {
        AuddStub::register('match', self::URL);

        $result = $this->client()->recognize($this->fragment(), 'fragment.mp3');

        $this->assertTrue($result->matched);
        $this->assertSame('Michael Jackson', $result->artist);
        $this->assertSame('Billie Jean', $result->title);
        $this->assertSame('Thriller', $result->album);
        $this->assertSame(1982, $result->releaseYear());
        $this->assertSame('Epic', $result->label);
    }

    public function test_het_fragment_en_de_api_sleutel_worden_meegestuurd(): void
    {
        AuddStub::register('match', self::URL);

        $this->client()->recognize($this->fragment(), 'fragment.mp3');

        Http::assertSent(function (Request $request) {
            $token = collect($request->data())->firstWhere('name', 'api_token');

            return $request->method() === 'POST'
                && $request->url() === self::URL
                && $request->isMultipart()
                && $request->hasFile('file', null, 'fragment.mp3')
                && $token['contents'] === 'test-token';
        });
    }

    public function test_geen_match_geeft_een_leeg_resultaat(): void
    {
        AuddStub::register('no_match', self::URL);

        $result = $this->client()->recognize($this->fragment());

        $this->assertFalse($result->matched);
        $this->assertNull($result->artist);
        $this->assertNull($result->title);
    }

    public function test_een_foutmelding_van_audd_geeft_een_exception_met_de_foutcode(): void
    {
        AuddStub::register('error', self::URL);

        try {
            $this->client()->recognize($this->fragment());
            $this->fail('Er had een AuddException moeten komen.');
        } catch (AuddException $e) {
            $this->assertNotInstanceOf(AuddUnavailableException::class, $e);
            $this->assertSame(900, $e->errorCode);
            $this->assertStringContainsString('code 900', $e->getMessage());
        }
    }

    public function test_audd_niet_bereikbaar_geeft_een_duidelijke_melding(): void
    {
        AuddStub::register('unavailable', self::URL);

        $this->expectException(AuddUnavailableException::class);
        $this->expectExceptionMessage('niet bereikbaar');

        $this->client()->recognize($this->fragment());
    }

    public function test_een_serverfout_van_audd_telt_als_niet_bereikbaar(): void
    {
        Http::fake([self::URL.'*' => Http::response('Internal Server Error', 500)]);

        $this->expectException(AuddUnavailableException::class);

        $this->client()->recognize($this->fragment());
    }

    public function test_een_onleesbaar_antwoord_geeft_een_foutmelding(): void
    {
        Http::fake([self::URL.'*' => Http::response('<html>geen json</html>', 200)]);

        $this->expectException(AuddException::class);
        $this->expectExceptionMessage('kon niet worden gelezen');

        $this->client()->recognize($this->fragment());
    }

    public function test_een_antwoord_zonder_artiest_of_titel_wordt_afgewezen(): void
    {
        Http::fake([self::URL.'*' => Http::response(['status' => 'success', 'result' => ['album' => 'Thriller']])]);

        $this->expectException(AuddException::class);
        $this->expectExceptionMessage('mist de artiest of de titel');

        $this->client()->recognize($this->fragment());
    }

    public function test_zonder_api_sleutel_wordt_er_niets_verstuurd(): void
    {
        Http::fake();

        try {
            $this->client(token: null)->recognize($this->fragment());
            $this->fail('Er had een AuddException moeten komen.');
        } catch (AuddException $e) {
            $this->assertStringContainsString('AUDD_API_TOKEN', $e->getMessage());
        }

        Http::assertNothingSent();
    }
}
