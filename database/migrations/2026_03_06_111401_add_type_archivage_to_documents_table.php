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
            $table->enum('r_type_archivage', ['courante', 'definitive'])
                  ->default('courante')
                  ->nullable(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('t_documents', function (Blueprint $table) {
            $table->dropColumn('r_type_archivage');
        });
    }
};
