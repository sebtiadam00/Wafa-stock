<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TypeAttestation;
use App\Models\StockMovement;
use App\Models\AuditLog;

class DashboardController extends Controller
{
    public function index()
    {
        $types = TypeAttestation::all();
        $totalStock = $types->sum('quantite_stock');
        $alerts = $types->filter(function($type) {
            return $type->quantite_stock <= $type->seuil_alerte;
        });

        $recentMovements = StockMovement::with(['user', 'typeAttestation'])
                            ->orderBy('created_at', 'desc')
                            ->take(5)
                            ->get();

        return view('dashboard.index', compact('types', 'totalStock', 'alerts', 'recentMovements'));
    }
}
