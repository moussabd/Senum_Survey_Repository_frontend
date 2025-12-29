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
        Schema::table('enquetes', function (Blueprint $table) {
            if(!Schema::hasColumn('enquetes', 'numero')) {
                $table->string('numero')->unique()->after('id');
            }

            if(!Schema::hasColumn('enquetes', 'validateur_id')) {
                $table->foreignId('validateur_id')->nullable()->constrained('users')->onDelete('set null')->after('etablissement_id');
            }

            if(!Schema::hasColumn('enquetes', 'version')) {
                $table->integer('version')->default(1)->after('validateur_id');
            }

            if(!Schema::hasColumn('enquetes', 'enquete_source_id')) {
                $table->foreignId('enquete_source_id')->nullable()->constrained('enquetes')->onDelete('set null')->after('version');
            }

            if(!Schema::hasColumn('enquetes', 'raison_duplication')) {
                $table->text('raison_duplication')->nullable()->after('enquete_source_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enquetes', function (Blueprint $table) {
            //
            if(Schema::hasColumn('enquetes', 'raison_duplication')) {
                $table->dropColumn('raison_duplication');
            }

            if(Schema::hasColumn('enquetes', 'enquete_source_id')) {
                $table->dropForeign(['enquete_source_id']);
                $table->dropColumn('enquete_source_id');
            }

             if (Schema::hasColumn('enquetes', 'version')) {
                $table->dropColumn('version');
            }
            if (Schema::hasColumn('enquetes', 'validateur_id')) {
                $table->dropForeign(['validateur_id']);
                $table->dropColumn('validateur_id');
            }
            if (Schema::hasColumn('enquetes', 'numero')) {
                $table->dropColumn('numero');
            }
        });
    }
};
