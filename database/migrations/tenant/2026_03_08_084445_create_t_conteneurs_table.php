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
        Schema::create('t_conteneurs', function (Blueprint $table) {
            $table->increments('id');
            $table->string('r_nom', 35)->nullable()->index('idx_nom_conteneur');
            $table->text('r_description')->nullable();
            $table->integer('r_emplacement')->nullable();
            $table->timestampsTz();

            $table->unique(['r_nom'], 'unik_nom_conteneur');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_conteneurs');
    }
};
