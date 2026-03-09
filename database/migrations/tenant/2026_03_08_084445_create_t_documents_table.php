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
        Schema::create('t_documents', function (Blueprint $table) {
            $table->increments('id');
            $table->string('r_libelle')->nullable();
            $table->text('r_description')->nullable();
            $table->timestampsTz();
            $table->integer('r_dossier')->nullable()->index('fki_fk_dossier');
            $table->string('r_num_doc', 20)->nullable();
            $table->char('r_droit_acces', 10)->nullable();
            $table->integer('r_utilisateur')->nullable()->index('fki_fk_user');
            $table->string('r_accessibilite', 10)->nullable()->default('prive');
            $table->integer('r_sous_dossier')->nullable()->index('fki_fk_sous_dossier');
            $table->char('r_status', 15)->nullable()->default('in_service');
            $table->integer('r_emplacement')->nullable()->index('fki_fk_emplacement');
            $table->integer('r_conteneur')->nullable()->index('fki_r_conteneur');
            $table->softDeletesTz();
            $table->integer('document_type_id')->nullable();
            $table->date('date_conservation_fin')->nullable();
            $table->boolean('est_archive')->default(false);
            $table->text('search_vector')->nullable()->fulltext('documents_search_vector_idx');
            $table->bigInteger('service_id')->nullable();
            $table->enum('visibility', ['service', 'private', 'public'])->default('private');
            $table->enum('r_type_archivage', ['courante', 'definitive'])->nullable()->default('courante');

            $table->index(['id'], 'idx_document');
            $table->index(['r_dossier'], 'idx_dossier');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_documents');
    }
};
