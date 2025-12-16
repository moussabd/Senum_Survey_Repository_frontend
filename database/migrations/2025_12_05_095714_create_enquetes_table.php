<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enquetes', function (Blueprint $table) {
            $table->id();
            $table->dateTime('date_creation');
            $table->dateTime('date_validation')->nullable();
            $table->enum('statut', ['brouillon', 'en_cours', 'valide', 'rejete'])->default('brouillon');
            $table->foreignId('agent_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('etablissement_id')->constrained('etablissements')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enquetes');
    }
};