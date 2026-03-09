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
            $table->foreign(['parent'], 'fk_dossier_parent')->references(['id'])->on('t_dossiers')->onUpdate('no action')->onDelete('set null');
            $table->foreign(['service_id'], 'fk_dossier_service')->references(['id'])->on('services')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['type_document_id'])->references(['id'])->on('t_type_documents')->onUpdate('no action')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('t_dossiers', function (Blueprint $table) {
            $table->dropForeign('fk_dossier_parent');
            $table->dropForeign('fk_dossier_service');
            $table->dropForeign('t_dossiers_type_document_id_foreign');
        });
    }
};
