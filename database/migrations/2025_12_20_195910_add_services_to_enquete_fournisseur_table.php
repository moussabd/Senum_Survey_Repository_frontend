<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('enquete_fournisseur', function (Blueprint $table) {
            // Si vous voulez stocker les services comme JSON
            $table->json('services')->nullable()->after('fournisseur_id');
            
            // Ou si vous préférez stocker chaque service séparément
            // $table->string('type_service')->nullable();
            // $table->string('contrat')->nullable();
            // $table->date('date_expiration')->nullable();
        });
    }

    public function down()
    {
        Schema::table('enquete_fournisseur', function (Blueprint $table) {
            $table->dropColumn('services');
            // $table->dropColumn(['type_service', 'contrat', 'date_expiration']);
        });
    }
};