<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['emprunt_id', 'retour_id', 'prix', 'date_amende', 'date_retour_prevue', 'payee', 'date_paiement'])]
class Amende extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'prix'           => 'decimal:2',
            'date_amende'    => 'date',
            'date_retour_prevue' => 'date',
            'date_paiement'  => 'date',
            'payee'          => 'boolean',
        ];
    }

    public function emprunt(): BelongsTo
    {
        return $this->belongsTo(Emprunt::class);
    }

    public function retour(): BelongsTo
    {
        return $this->belongsTo(Retour::class);
    }
}
