<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('historique_activites', function (Blueprint $table) {
            $table->id();

            $table->foreignId('utilisateur_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->string('action');
            $table->text('description')->nullable();
            $table->json('donnees')->nullable();

            $table->timestamps();

            // Index utiles
            $table->index('action');
            $table->index('utilisateur_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historique_activites');
    }
};
