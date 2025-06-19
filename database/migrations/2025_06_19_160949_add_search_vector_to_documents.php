<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('t_documents', function (Blueprint $table) {
            $table->tsVector('search_vector')->nullable();
        });
        DB::statement('CREATE INDEX documents_search_vector_idx ON documents USING GIN(search_vector)');

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            //
        });
    }

    
};
