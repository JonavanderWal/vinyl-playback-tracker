<?php

namespace App\Services\Audd;

use Illuminate\Support\Facades\Http;
use InvalidArgumentException;

/**
 * Stub van Audd.io: een vervanger die verzoeken naar Audd.io afvangt en een vast
 * antwoord teruggeeft uit resources/audd-stub. Zo kan ik de app en de
 * foutmeldingen testen zonder API-sleutel en zonder echte verzoeken.
 */
class AuddStub
{
    public const SCENARIOS = ['match', 'no_album', 'no_match', 'error', 'unavailable'];

    /**
     * Zet de stub aan voor het gekozen scenario.
     */
    public static function register(string $scenario, ?string $url = null): void
    {
        $url ??= config('services.audd.url');

        Http::fake([rtrim($url, '/').'*' => self::response($scenario)]);
    }

    /**
     * Het vaste antwoord dat bij een scenario hoort.
     */
    public static function response(string $scenario): mixed
    {
        return match ($scenario) {
            'match', 'no_album', 'no_match', 'error' => Http::response(self::fixture($scenario)),
            'unavailable' => Http::failedConnection(),
            default => throw new InvalidArgumentException(
                "Onbekend stub-scenario '{$scenario}'. Kies uit: ".implode(', ', self::SCENARIOS).'.'
            ),
        };
    }

    /**
     * Leest een vast antwoord, bijvoorbeeld resources/audd-stub/match.json.
     */
    public static function fixture(string $name): array
    {
        return json_decode(file_get_contents(resource_path("audd-stub/{$name}.json")), true, flags: JSON_THROW_ON_ERROR);
    }
}
