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
        Schema::create('images', function (Blueprint $table) {
            $table->id();

            $table->foreignId('enquete_id')
                  ->constrained('enquetes')
                  ->cascadeOnDelete();

            $table->string('nom_fichier', 255);
            $table->string('nom_original', 255)->nullable();
            $table->string('type_fichier', 50);
            $table->integer('taille')->default(0);
            $table->dateTime('date_upload')->nullable();
            $table->string('categorie', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('thumbnail_path', 255)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};
