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
        Schema::table('t_type_documents', function (Blueprint $table) {
            $table->foreign(['service_id'])->references(['id'])->on('services')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('t_type_documents', function (Blueprint $table) {
            $table->dropForeign('t_type_documents_service_id_foreign');
        });
    }
};
