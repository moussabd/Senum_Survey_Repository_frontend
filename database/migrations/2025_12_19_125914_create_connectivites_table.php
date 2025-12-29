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
        Schema::create('connectivites', function (Blueprint $table) {
            $table->id();

            // Relation avec enquetes
            $table->foreignId('enquete_id')
                  ->constrained('enquetes')
                  ->cascadeOnDelete();

            // Champs métier
            $table->string('responsable_site')->nullable();
            $table->string('correspondant_technique')->nullable();
            $table->enum('connexion_internet', ['Fibre', 'ADSL','4G','5G','Satellite','Aucune'])->nullable();

            $table->text('observations')->nullable();

            $table->timestamps();
            $table->softDeletes(); // optionnel mais recommandé
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('connectivites');
    }
};
