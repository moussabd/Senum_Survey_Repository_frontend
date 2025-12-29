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
        Schema::create('historique_modification', function (Blueprint $table) {
            $table->id();

            $table->foreignId('enquete_id')
                  ->constrained('enquetes')
                  ->cascadeOnDelete();

            $table->dateTime('date_modification')->nullable();

            $table->foreignId('utilisateur_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->json('modifications');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historique_modification');
    }
};
