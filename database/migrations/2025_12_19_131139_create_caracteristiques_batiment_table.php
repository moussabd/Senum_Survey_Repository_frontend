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
        Schema::create('caracteristiques_batiment', function (Blueprint $table) {
            $table->id();

            // Relation avec enquetes
            $table->foreignId('enquete_id')
                  ->constrained('enquetes')
                  ->cascadeOnDelete()
                  ->unique(); // 1 enquête = 1 caractéristiques bâtiment

            // Champs métier
            $table->unsignedTinyInteger('nb_etages');
            $table->unsignedTinyInteger('nb_pieces_par_etage');

            $table->string('type_structure'); // Béton, Acier, Bois, Mixte

            $table->boolean('faux_plafonds')->default(false);

            $table->decimal('surface_totale', 10, 2)->nullable();

            $table->boolean('gaines_techniques')->default(false);

            $table->text('observations')->nullable();

            $table->timestamps();
            $table->softDeletes(); // cohérent avec le reste du projet
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('caracteristiques_batiment');
    }
};
