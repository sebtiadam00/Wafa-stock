<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeAttestation extends Model
{
    protected $fillable = ['nom_type', 'quantite_stock', 'seuil_alerte'];

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }
}
