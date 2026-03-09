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
        Schema::create('t_type_documents', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('r_libelle')->unique('type_documents_r_libelle_unique');
            $table->text('r_description')->nullable();
            $table->timestamps();
            $table->integer('r_duree_conservation')->nullable();
            $table->bigInteger('service_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_type_documents');
    }
};
