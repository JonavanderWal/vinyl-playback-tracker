<?php

namespace App\Services\Audd;

use Illuminate\Support\Facades\Http;
use InvalidArgumentException;

/**
 * Nep-versie van Audd.io. Vangt verzoeken naar Audd.io af en geeft een vast
 * placeholder-antwoord terug uit resources/fakes/audd. Zo kan ik de app en de
 * foutmeldingen testen zonder API-sleutel en zonder echte verzoeken.
 */
class FakeAudd
{
    public const SCENARIOS = ['match', 'no_match', 'error', 'unavailable'];

    /**
     * Zet de nep-versie aan voor het gekozen scenario.
     */
    public static function register(string $scenario, ?string $url = null): void
    {
        $url ??= config('services.audd.url');

        Http::fake([rtrim($url, '/').'*' => self::response($scenario)]);
    }

    /**
     * Het nep-antwoord dat bij een scenario hoort.
     */
    public static function response(string $scenario): mixed
    {
        return match ($scenario) {
            'match', 'no_match', 'error' => Http::response(self::fixture($scenario)),
            'unavailable' => Http::failedConnection(),
            default => throw new InvalidArgumentException(
                "Onbekend nep-scenario '{$scenario}'. Kies uit: ".implode(', ', self::SCENARIOS).'.'
            ),
        };
    }

    /**
     * Leest een placeholder-antwoord, bijvoorbeeld resources/fakes/audd/match.json.
     */
    public static function fixture(string $name): array
    {
        return json_decode(file_get_contents(resource_path("fakes/audd/{$name}.json")), true, flags: JSON_THROW_ON_ERROR);
    }
}
