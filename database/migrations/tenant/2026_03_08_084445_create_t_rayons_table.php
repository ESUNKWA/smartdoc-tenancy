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
        Schema::create('t_rayons', function (Blueprint $table) {
            $table->increments('id');
            $table->string('r_nom', 35)->nullable()->index('idx_nom');
            $table->text('r_localisation')->nullable();
            $table->timestampsTz();

            $table->unique(['r_nom'], 'unik_nom');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_rayons');
    }
};
