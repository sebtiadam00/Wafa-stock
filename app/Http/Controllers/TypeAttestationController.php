<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TypeAttestation;

class TypeAttestationController extends Controller
{
    public function index()
    {
        $types = TypeAttestation::all();
        return view('types.index', compact('types'));
    }

    public function create()
    {
        return view('types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_type' => 'required|string|max:255',
            'seuil_alerte' => 'required|integer|min:0',
            'quantite_stock' => 'nullable|integer|min:0'
        ]);

        $validated['quantite_stock'] = $validated['quantite_stock'] ?? 0;

        TypeAttestation::create($validated);

        return redirect()->route('types.index')->with('success', __('messages.types.created'));
    }

    public function edit(TypeAttestation $type)
    {
        return view('types.edit', compact('type'));
    }

    public function update(Request $request, TypeAttestation $type)
    {
        $validated = $request->validate([
            'nom_type' => 'required|string|max:255',
            'seuil_alerte' => 'required|integer|min:0',
        ]);

        $type->update($validated);

        return redirect()->route('types.index')->with('success', __('messages.types.updated'));
    }

    public function destroy(TypeAttestation $type)
    {
        if ($type->stockMovements()->exists()) {
            return back()->with('error', __('messages.types.delete_has_movements'));
        }

        $type->delete();
        return redirect()->route('types.index')->with('success', __('messages.types.deleted'));
    }
}
