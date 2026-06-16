<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'type_mouvement',
        'numero_serie_debut',
        'numero_serie_fin',
        'quantite',
        'user_id',
        'type_attestation_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function typeAttestation()
    {
        return $this->belongsTo(TypeAttestation::class);
    }
}
