<?php

namespace App\Policies;

use App\Models\Record;
use App\Models\User;

/**
 * Toegangsregels voor platen: een gebruiker mag alleen zijn eigen platen
 * bekijken, wijzigen en verwijderen. Anders krijgt hij een 403-foutpagina.
 */
class RecordPolicy
{
    public function view(User $user, Record $record): bool
    {
        return $this->owns($user, $record);
    }

    public function update(User $user, Record $record): bool
    {
        return $this->owns($user, $record);
    }

    public function delete(User $user, Record $record): bool
    {
        return $this->owns($user, $record);
    }

    private function owns(User $user, Record $record): bool
    {
        return $record->user_id === $user->id;
    }
}
