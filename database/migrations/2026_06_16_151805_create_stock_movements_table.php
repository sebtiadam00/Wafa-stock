<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->string('type_mouvement'); // ENTREE or SORTIE
            $table->string('numero_serie_debut');
            $table->string('numero_serie_fin');
            $table->integer('quantite');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('type_attestation_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
