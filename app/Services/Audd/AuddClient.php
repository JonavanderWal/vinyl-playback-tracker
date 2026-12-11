<?php

namespace App\Services\Audd;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

/**
 * Stuurt een geluidsfragment naar Audd.io en zet het antwoord om in een RecognitionResult.
 *
 * Mogelijke uitkomsten:
 * - nummer herkend  -> RecognitionResult met matched = true
 * - geen match      -> RecognitionResult met matched = false
 * - fout van Audd   -> AuddException
 * - niet bereikbaar -> AuddUnavailableException
 */
class AuddClient
{
    public function __construct(
        private readonly ?string $token,
        private readonly string $url,
        private readonly int $timeout = 15,
        private readonly bool $stub = false,
    ) {}

    public static function fromConfig(): self
    {
        return new self(
            token: config('services.audd.token'),
            url: config('services.audd.url'),
            timeout: config('services.audd.timeout'),
            stub: config('services.audd.stub'),
        );
    }

    /**
     * @param  string  $path  pad naar het geluidsbestand
     * @param  string|null  $filename  bestandsnaam die naar Audd.io gaat
     */
    public function recognize(string $path, ?string $filename = null): RecognitionResult
    {
        // In de stub-modus is geen sleutel nodig, want er gaat geen echt verzoek naar Audd.io.
        if (blank($this->token) && ! $this->stub) {
            throw new AuddException('Er is geen API-sleutel voor Audd.io ingesteld (AUDD_API_TOKEN in .env).');
        }

        try {
            $response = Http::timeout($this->timeout)
                ->asMultipart()
                // De inhoud in één keer lezen, zodat het bestand daarna niet open blijft en verwijderd kan worden.
                ->attach('file', file_get_contents($path), $filename ?? basename($path))
                ->post($this->url, ['api_token' => (string) $this->token]);
        } catch (ConnectionException) {
            throw new AuddUnavailableException('Audd.io is op dit moment niet bereikbaar. Probeer het later opnieuw.');
        }

        if ($response->serverError()) {
            throw new AuddUnavailableException('Audd.io is op dit moment niet bereikbaar. Probeer het later opnieuw.');
        }

        if (! $response->successful()) {
            throw new AuddException('Audd.io gaf een onverwacht antwoord (HTTP '.$response->status().').');
        }

        return $this->parse($response->json());
    }

    /**
     * Zet de JSON van Audd.io om in een RecognitionResult.
     */
    public function parse(mixed $data): RecognitionResult
    {
        if (! is_array($data) || ! isset($data['status'])) {
            throw new AuddException('Het antwoord van Audd.io kon niet worden gelezen.');
        }

        if ($data['status'] === 'error') {
            $code = $data['error']['error_code'] ?? null;
            $message = $data['error']['error_message'] ?? 'onbekende fout';

            throw new AuddException("Audd.io gaf een foutmelding (code {$code}): {$message}", $code);
        }

        if ($data['status'] !== 'success') {
            throw new AuddException('Het antwoord van Audd.io kon niet worden gelezen.');
        }

        $result = $data['result'] ?? null;

        if ($result === null) {
            return RecognitionResult::noMatch();
        }

        if (empty($result['artist']) || empty($result['title'])) {
            throw new AuddException('Het antwoord van Audd.io mist de artiest of de titel.');
        }

        return RecognitionResult::match(
            artist: $result['artist'],
            title: $result['title'],
            album: $result['album'] ?? null,
            releaseDate: $result['release_date'] ?? null,
            label: $result['label'] ?? null,
        );
    }
}
