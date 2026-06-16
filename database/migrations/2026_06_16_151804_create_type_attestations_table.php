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
        Schema::create('type_attestations', function (Blueprint $table) {
            $table->id();
            $table->string('nom_type');
            $table->integer('quantite_stock')->default(0);
            $table->integer('seuil_alerte')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('type_attestations');
    }
};
