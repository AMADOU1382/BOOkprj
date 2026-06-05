<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['emprunt_id', 'date_retour', 'retard'])]
class Retour extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'date_retour' => 'date',
            'retard' => 'boolean',
        ];
    }

    public function emprunt(): BelongsTo
    {
        return $this->belongsTo(Emprunt::class);
    }

    public function amende(): HasOne
    {
        return $this->hasOne(Amende::class);
    }
}
