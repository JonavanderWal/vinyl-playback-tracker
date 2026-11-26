<?php

namespace App\Console\Commands;

use App\Services\Audd\AuddClient;
use App\Services\Audd\AuddException;
use Illuminate\Console\Command;

/**
 * Testscript: stuurt één geluidsfragment naar Audd.io en laat zien wat er terugkomt.
 *
 * Gebruik: php artisan audd:test pad/naar/fragment.mp3
 */
class AuddTestCommand extends Command
{
    protected $signature = 'audd:test {file : Pad naar een geluidsfragment (bijvoorbeeld een .mp3)}';

    protected $description = 'Stuur één geluidsfragment naar Audd.io en toon het resultaat';

    public function handle(AuddClient $audd): int
    {
        $file = $this->argument('file');

        if (! is_file($file)) {
            $this->error("Bestand niet gevonden: {$file}");

            return self::FAILURE;
        }

        if (config('services.audd.stub')) {
            $this->warn('Stub-modus staat aan (AUDD_STUB=true), scenario: '.config('services.audd.stub_scenario'));
        }

        try {
            $result = $audd->recognize($file);
        } catch (AuddException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        if (! $result->matched) {
            $this->warn('Geen nummer herkend in dit fragment.');

            return self::SUCCESS;
        }

        $this->info('Nummer herkend:');
        $this->table(['Artiest', 'Titel', 'Album', 'Jaar', 'Label'], [[
            $result->artist,
            $result->title,
            $result->album ?? '-',
            $result->releaseYear() ?? '-',
            $result->label ?? '-',
        ]]);

        return self::SUCCESS;
    }
}
