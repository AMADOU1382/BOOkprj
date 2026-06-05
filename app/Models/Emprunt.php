<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['etudiant_id', 'livre_id', 'date_emprunt', 'date_retour_prevue'])]
class Emprunt extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'date_emprunt' => 'date',
            'date_retour_prevue' => 'date',
        ];
    }

    public function etudiant(): BelongsTo
    {
        return $this->belongsTo(Etudiant::class);
    }

    public function livre(): BelongsTo
    {
        return $this->belongsTo(Livre::class);
    }

    public function retour(): HasOne
    {
        return $this->hasOne(Retour::class);
    }

    public function amende(): HasOne
    {
        return $this->hasOne(Amende::class);
    }
}
