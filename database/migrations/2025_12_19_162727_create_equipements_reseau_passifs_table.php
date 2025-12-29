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
        Schema::create('equipements_passifs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inventaire_id')
                  ->constrained('inventaires')
                  ->cascadeOnDelete();

            $table->string('type_equipement', 50);
            $table->string('localisation', 100);
            $table->unsignedInteger('nb_unites');
            $table->string('type_panneau', 30)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipements_passifs');
    }
};
