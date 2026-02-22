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
        Schema::table('t_documents', function (Blueprint $table) {
            $table->dropColumn([
                'r_chemin',
                'r_nom_fichier',
                'r_version'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('t_documents', function (Blueprint $table) {
            $table->string('r_chemin')->nullable();
            $table->string('r_nom_fichier')->nullable();
            $table->string('r_version')->nullable();
        });
    }
};
