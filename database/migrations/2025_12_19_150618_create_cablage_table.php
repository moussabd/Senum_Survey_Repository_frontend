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
        Schema::create('cablages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('infrastructure_id')
                  ->constrained('infrastructure_reseau')
                  ->cascadeOnDelete();

            $table->string('type_cable')->nullable();
            $table->string('etat_cablage')->nullable();

            $table->date('date_installation')->nullable();

            $table->string('type_cable_requis')->nullable();
            $table->integer('nb_cables_requis')->nullable();

            $table->boolean('schema_disponible')->default(false);

            $table->text('observations')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cablages');
    }
};
