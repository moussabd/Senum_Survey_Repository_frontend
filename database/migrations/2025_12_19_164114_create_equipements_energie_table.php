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
        Schema::create('equipements_energie', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inventaire_id')
                  ->constrained('inventaires')
                  ->cascadeOnDelete();

            $table->string('nom', 100);
            $table->string('localisation', 100);
            $table->boolean('source_secteur')->default(false);
            $table->boolean('onduleur')->default(false);
            $table->boolean('groupe_electrogene')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipements_energie');
    }
};
