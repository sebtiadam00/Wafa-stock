<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TypeAttestation;
use App\Models\StockMovement;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index()
    {
        $types = TypeAttestation::all();
        // Pour la page index, on peut afficher un formulaire de consommation rapide et l'état des stocks.
        return view('stocks.index', compact('types'));
    }

    public function create()
    {
        $types = TypeAttestation::all();
        return view('stocks.create', compact('types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type_attestation_id' => 'required|exists:type_attestations,id',
            'numero_serie_debut' => 'required|numeric',
            'numero_serie_fin' => 'required|numeric|gte:numero_serie_debut',
        ]);

        $debut = (int) $request->numero_serie_debut;
        $fin = (int) $request->numero_serie_fin;
        $typeId = $request->type_attestation_id;

        // Check for overlaps (simplification: fetch all entries for this type and check in PHP to handle varchar correctly)
        $existingEntries = StockMovement::where('type_attestation_id', $typeId)
                                        ->where('type_mouvement', 'ENTREE')
                                        ->get();

        foreach ($existingEntries as $entry) {
            $eDebut = (int) $entry->numero_serie_debut;
            $eFin = (int) $entry->numero_serie_fin;

            if ($debut <= $eFin && $fin >= $eDebut) {
                return back()->with('error', __('messages.stocks.overlap_error'))->withInput();
            }
        }

        $quantite = $fin - $debut + 1;

        DB::transaction(function () use ($request, $debut, $fin, $quantite, $typeId) {
            StockMovement::create([
                'type_mouvement' => 'ENTREE',
                'numero_serie_debut' => $request->numero_serie_debut,
                'numero_serie_fin' => $request->numero_serie_fin,
                'quantite' => $quantite,
                'user_id' => auth()->id(),
                'type_attestation_id' => $typeId,
            ]);

            $type = TypeAttestation::find($typeId);
            $type->quantite_stock += $quantite;
            $type->save();

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => "Entrée de stock : {$quantite} attestations (Type: {$type->nom_type}, Plage: {$request->numero_serie_debut} - {$request->numero_serie_fin})"
            ]);
        });

        return redirect()->route('stocks.index')->with('success', __('messages.stocks.batch_saved'));
    }

    public function consume(Request $request)
    {
        $request->validate([
            'type_attestation_id' => 'required|exists:type_attestations,id',
            'numero_serie_debut' => 'required|string',
            'numero_serie_fin' => 'required|string',
            'quantite' => 'required|integer|min:1',
        ]);

        $typeId = $request->type_attestation_id;
        $type = TypeAttestation::find($typeId);

        if ($type->quantite_stock < $request->quantite) {
            return back()->with('error', __('messages.stocks.insufficient_stock'))->withInput();
        }

        DB::transaction(function () use ($request, $type) {
            StockMovement::create([
                'type_mouvement' => 'SORTIE',
                'numero_serie_debut' => $request->numero_serie_debut,
                'numero_serie_fin' => $request->numero_serie_fin,
                'quantite' => $request->quantite,
                'user_id' => auth()->id(),
                'type_attestation_id' => $type->id,
            ]);

            $type->quantite_stock -= $request->quantite;
            $type->save();

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => "Consommation : {$request->quantite} attestations (Type: {$type->nom_type}, Plage: {$request->numero_serie_debut} - {$request->numero_serie_fin})"
            ]);
        });

        return redirect()->route('stocks.index')->with('success', __('messages.stocks.consumption_saved'));
    }
}
