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
        Schema::create('t_droit_acess', function (Blueprint $table) {
            $table->increments('id');
            $table->string('r_type_droit', 35)->nullable();
            $table->timestampsTz();
            $table->text('r_description')->nullable();
            $table->string('r_color', 10)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_droit_acess');
    }
};
