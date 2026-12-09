<?php

namespace App\Models;

use Database\Factories\RecordFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Een vinylplaat in de collectie van een gebruiker.
 */
#[Fillable(['title', 'artist', 'release_year', 'genre', 'condition'])]
class Record extends Model
{
    /** @use HasFactory<RecordFactory> */
    use HasFactory;

    /**
     * De mogelijke condities van een plaat: waarde in de database => tekst op het scherm.
     */
    public const CONDITIONS = [
        'nieuw' => 'Nieuw',
        'zeer_goed' => 'Zeer goed',
        'goed' => 'Goed',
        'redelijk' => 'Redelijk',
        'slecht' => 'Slecht',
    ];

    protected function casts(): array
    {
        return [
            'release_year' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function listens(): HasMany
    {
        return $this->hasMany(Listen::class);
    }

    /**
     * De conditie als leesbare tekst, bijvoorbeeld "Zeer goed".
     */
    public function conditionLabel(): ?string
    {
        return $this->condition ? (self::CONDITIONS[$this->condition] ?? $this->condition) : null;
    }
}
