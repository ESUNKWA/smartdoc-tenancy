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
        // Supprime la table si elle existe
        Schema::dropIfExists('t_droit_acess');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
