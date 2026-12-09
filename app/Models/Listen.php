<?php

namespace App\Models;

use Database\Factories\ListenFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Een luistermoment: de gebruiker heeft een plaat gedraaid en het nummer is herkend.
 */
#[Fillable(['record_id', 'recognized_title', 'recognized_artist', 'recognized_album', 'listened_at'])]
class Listen extends Model
{
    /** @use HasFactory<ListenFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'listened_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function record(): BelongsTo
    {
        return $this->belongsTo(Record::class);
    }
}
