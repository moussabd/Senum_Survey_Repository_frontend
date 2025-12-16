<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('informations_generales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enquete_id')->constrained('enquetes')->onDelete('cascade');
            $table->string('nom_directeur');
            $table->string('telephone_directeur');
            $table->string('email_directeur')->nullable();
            $table->boolean('interlocuteur_est_directeur')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('informations_generales');
    }
};