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
        Schema::create('environnement_energie', function (Blueprint $table) {
            $table->id();

            $table->foreignId('infrastructure_id')
                  ->constrained('infrastructure_reseau')
                  ->cascadeOnDelete();

            $table->boolean('circuit_secteur')->default(false);
            $table->boolean('circuit_ondule')->default(false);

            $table->boolean('onduleur_central_fonctionnel')->default(false);
            $table->boolean('onduleur_monoposte_fonctionnel')->default(false);

            $table->boolean('securite_electronique')->default(false);
            $table->boolean('panneaux_solaires')->default(false);

            $table->integer('nb_prises_electriques')->nullable();

            $table->boolean('securite_physique')->default(false);

            $table->text('observations')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('environnement_energie');
    }
};
