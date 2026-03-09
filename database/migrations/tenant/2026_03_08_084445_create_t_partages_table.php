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
        Schema::create('t_partages', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('r_envoyer_par')->nullable();
            $table->integer('r_destinataire')->nullable();
            $table->integer('r_document')->nullable();
            $table->text('r_commentaire')->nullable();
            $table->timestampsTz();
            $table->text('r_commentaire_destinataire')->nullable();
            $table->string('r_status', 15)->nullable()->default('en attente');
            $table->string('r_signature')->nullable();
            $table->timestamp('r_date_signature')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_partages');
    }
};
