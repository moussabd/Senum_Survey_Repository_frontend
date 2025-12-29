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
        Schema::create('equipements_wan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('infrastructure_id')
                  ->constrained('infrastructure_reseau')
                  ->cascadeOnDelete();

            $table->boolean('baies_presentes')->default(false);
            $table->integer('quantite_baies')->nullable();
            $table->integer('nb_unites')->nullable();

            $table->string('emplacement_baies')->nullable();
            $table->boolean('securite_baies')->default(false);

            $table->boolean('equipements_PoE')->default(false);
            $table->boolean('internet_disponible')->default(false);

            $table->string('etat_connexion')->nullable();

            $table->integer('debit_upload')->nullable();     // Mbps
            $table->integer('debit_download')->nullable();   // Mbps

            $table->string('type_liaison')->nullable();
            $table->string('equipement_edge')->nullable();

            $table->text('observations')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipements_wan');
    }
};
