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
        Schema::table('t_dossiers', function (Blueprint $table) {
            $table->foreignId('type_document_id')
                ->nullable() 
              ->unique() // IMPORTANT pour one-to-one
              ->constrained('t_type_documents')
              ->onDelete('cascade')
              ->nullOnDelete();   // si le type est supprimé → devient NULL;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('t_dossiers', function (Blueprint $table) {
            //
        });
    }
};
