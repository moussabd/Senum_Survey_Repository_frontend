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
        Schema::create('equipements_reseau_actifs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inventaire_id')
                  ->constrained('inventaires')
                  ->cascadeOnDelete();

            $table->string('nom', 100);
            $table->string('localisation', 100);
            $table->string('type', 50);
            $table->string('marque', 50);
            $table->string('modele', 50);
            $table->string('obsolescence', 30);
            $table->boolean('PoE')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipements_reseau_actifs');
    }
};
