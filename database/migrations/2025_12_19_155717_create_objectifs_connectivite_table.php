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
        Schema::create('objectifs_connectivite', function (Blueprint $table) {
            $table->id();

            $table->foreignId('enquete_id')
                  ->constrained('enquetes')
                  ->cascadeOnDelete();

            $table->integer('nb_prises_RJ45')->nullable();
            $table->integer('nb_points_acces_requis')->nullable();

            $table->boolean('controleur_central')->default(false);

            $table->string('pop_plus_proche')->nullable();

            $table->text('observations')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('objectifs_connectivite');
    }
};
