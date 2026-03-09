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
        Schema::table('document_field_values', function (Blueprint $table) {
            $table->foreign(['form_field_id'])->references(['id'])->on('form_fields')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['document_id'], 'document_field_values_t_document_id_foreign')->references(['id'])->on('t_documents')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_field_values', function (Blueprint $table) {
            $table->dropForeign('document_field_values_form_field_id_foreign');
            $table->dropForeign('document_field_values_t_document_id_foreign');
        });
    }
};
