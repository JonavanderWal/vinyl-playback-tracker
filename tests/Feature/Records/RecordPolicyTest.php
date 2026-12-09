<?php

namespace Tests\Feature\Records;

use App\Models\Record;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

/**
 * T-F2: een gebruiker mag alleen zijn eigen platen bekijken, wijzigen en verwijderen.
 */
class RecordPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_eigenaar_mag_zijn_plaat_bekijken_wijzigen_en_verwijderen(): void
    {
        $record = Record::factory()->create();

        foreach (['view', 'update', 'delete'] as $ability) {
            $this->assertTrue(Gate::forUser($record->user)->allows($ability, $record), $ability);
        }
    }

    public function test_andere_gebruiker_mag_niets_met_de_plaat(): void
    {
        $record = Record::factory()->create();
        $ander = User::factory()->create();

        foreach (['view', 'update', 'delete'] as $ability) {
            $this->assertTrue(Gate::forUser($ander)->denies($ability, $record), $ability);
        }
    }
}
