<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['etudiant_id', 'livre_id', 'date_reservation', 'statut'])]
class Reservation extends Model
{
    protected function casts(): array
    {
        return [
            'date_reservation' => 'date',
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

    public function isActive(): bool
    {
        return in_array($this->statut, ['en_attente', 'disponible']);
    }
}
