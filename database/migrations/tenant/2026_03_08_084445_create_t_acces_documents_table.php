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
        Schema::create('t_acces_documents', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('r_user')->nullable();
            $table->integer('r_document')->nullable();
            $table->timestampsTz();
            $table->integer('r_droit_acess')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_acces_documents');
    }
};
