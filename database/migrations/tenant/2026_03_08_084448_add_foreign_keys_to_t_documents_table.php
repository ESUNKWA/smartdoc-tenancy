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
            $table->foreign(['document_type_id'], 'fk_document_type')->references(['id'])->on('t_type_documents')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['r_dossier'], 'fk_dossier')->references(['id'])->on('t_dossiers')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['r_emplacement'], 'fk_emplacement')->references(['id'])->on('t_rayons')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['r_utilisateur'], 'fk_user')->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['r_conteneur'], 'r_conteneur')->references(['id'])->on('t_conteneurs')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['service_id'])->references(['id'])->on('services')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('t_documents', function (Blueprint $table) {
            $table->dropForeign('fk_document_type');
            $table->dropForeign('fk_dossier');
            $table->dropForeign('fk_emplacement');
            $table->dropForeign('fk_user');
            $table->dropForeign('r_conteneur');
            $table->dropForeign('t_documents_service_id_foreign');
        });
    }
};
