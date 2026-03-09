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
        Schema::create('t_dossiers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('r_nom', 45)->nullable();
            $table->text('r_description')->nullable();
            $table->timestampsTz();
            $table->integer('parent')->nullable();
            $table->integer('service_id')->nullable();
            $table->bigInteger('type_document_id')->nullable()->unique();

            $table->index(['id'], 'idx_dossiers');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_dossiers');
    }
};
