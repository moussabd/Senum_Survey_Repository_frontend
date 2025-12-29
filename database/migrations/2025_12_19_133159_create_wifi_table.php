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
        Schema::create('wifi', function (Blueprint $table) {
            $table->id();

            // Relation avec infrastructure_reseaux
            $table->foreignId('infrastructure_id')
                  ->constrained('infrastructure_reseau')
                  ->cascadeOnDelete()
                  ->unique(); // 1 infrastructure réseau = 1 config WIFI

            // Champs métier
            $table->unsignedTinyInteger('nb_points_acces');

            $table->string('marque_AP')->nullable();
            $table->string('position_AP')->nullable();

            $table->unsignedTinyInteger('nb_SSID');

            // JSON
            $table->json('noms_SSID')->nullable();
            $table->boolean('SSID_visibles')->default(true);

            $table->string('type_securite')->nullable();

            $table->boolean('tests_signal')->default(false);
            $table->string('outil_test')->nullable();

            $table->json('zones_faible_couverture')->nullable();

            $table->boolean('controleur_existant')->default(false);

            $table->text('observations')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wifi');
    }
};
