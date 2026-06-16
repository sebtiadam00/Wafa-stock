<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\TypeAttestation;
use App\Models\StockMovement;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    public function run()
    {
        // 1. Create an Agent user
        $agent = User::firstOrCreate(
            ['email' => 'agent@wafa.ma'],
            [
                'name' => 'Agent Test',
                'password' => Hash::make('password123'),
                'role' => 'Agent d\'Assurance'
            ]
        );
        $admin = User::firstOrCreate(
            ['email' => 'admin@wafa.ma'],
            [
                'name' => 'Administrateur Principal',
                'password' => Hash::make('password123'),
                'role' => 'Administrateur'
            ]
        );
        // 2. Create Types
        $typeAuto = TypeAttestation::firstOrCreate(
            ['nom_type' => 'Attestation Auto'],
            ['seuil_alerte' => 100, 'quantite_stock' => 0]
        );

        $typeHabitation = TypeAttestation::firstOrCreate(
            ['nom_type' => 'Attestation Habitation'],
            ['seuil_alerte' => 50, 'quantite_stock' => 0]
        );
        
        $typeSante = TypeAttestation::firstOrCreate(
            ['nom_type' => 'Attestation Santé'],
            ['seuil_alerte' => 200, 'quantite_stock' => 0]
        );

        // 3. Create Stock Entries (ENTREE)
        if ($typeAuto->quantite_stock == 0) {
            StockMovement::create([
                'type_mouvement' => 'ENTREE',
                'numero_serie_debut' => '1000',
                'numero_serie_fin' => '1499',
                'quantite' => 500,
                'user_id' => $admin->id,
                'type_attestation_id' => $typeAuto->id,
                'created_at' => now()->subDays(5)
            ]);
            $typeAuto->increment('quantite_stock', 500);
            AuditLog::create(['user_id' => $admin->id, 'action' => 'Entrée de stock : 500 attestations (Type: Attestation Auto, Plage: 1000 - 1499)']);
        }

        if ($typeHabitation->quantite_stock == 0) {
            StockMovement::create([
                'type_mouvement' => 'ENTREE',
                'numero_serie_debut' => '5000',
                'numero_serie_fin' => '5149',
                'quantite' => 150,
                'user_id' => $admin->id,
                'type_attestation_id' => $typeHabitation->id,
                'created_at' => now()->subDays(4)
            ]);
            $typeHabitation->increment('quantite_stock', 150);
            AuditLog::create(['user_id' => $admin->id, 'action' => 'Entrée de stock : 150 attestations (Type: Attestation Habitation, Plage: 5000 - 5149)']);
        }

        if ($typeSante->quantite_stock == 0) {
            // Give it a critical stock to trigger the alert
            StockMovement::create([
                'type_mouvement' => 'ENTREE',
                'numero_serie_debut' => '9000',
                'numero_serie_fin' => '9150',
                'quantite' => 151,
                'user_id' => $admin->id,
                'type_attestation_id' => $typeSante->id,
                'created_at' => now()->subDays(2)
            ]);
            $typeSante->increment('quantite_stock', 151);
            AuditLog::create(['user_id' => $admin->id, 'action' => 'Entrée de stock : 151 attestations (Type: Attestation Santé, Plage: 9000 - 9150)']);
        }

        // 4. Create Stock Consumptions (SORTIE)
        StockMovement::create([
            'type_mouvement' => 'SORTIE',
            'numero_serie_debut' => '1000',
            'numero_serie_fin' => '1019',
            'quantite' => 20,
            'user_id' => $agent->id,
            'type_attestation_id' => $typeAuto->id,
            'created_at' => now()->subDays(1)
        ]);
        $typeAuto->decrement('quantite_stock', 20);
        AuditLog::create(['user_id' => $agent->id, 'action' => 'Consommation : 20 attestations (Type: Attestation Auto, Plage: 1000 - 1019)']);

        // Consume a lot of Sante to trigger alert
        StockMovement::create([
            'type_mouvement' => 'SORTIE',
            'numero_serie_debut' => '9000',
            'numero_serie_fin' => '9050',
            'quantite' => 51,
            'user_id' => $agent->id,
            'type_attestation_id' => $typeSante->id,
            'created_at' => now()
        ]);
        $typeSante->decrement('quantite_stock', 51);
        AuditLog::create(['user_id' => $agent->id, 'action' => 'Consommation : 51 attestations (Type: Attestation Santé, Plage: 9000 - 9050)']);
    }
}
