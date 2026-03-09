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
        Schema::table('t_partages', function (Blueprint $table) {
            $table->foreign(['r_destinataire'], 'fk_destinataire')->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['r_document'], 'fk_document')->references(['id'])->on('t_documents')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['r_envoyer_par'], 'fk_user')->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('t_partages', function (Blueprint $table) {
            $table->dropForeign('fk_destinataire');
            $table->dropForeign('fk_document');
            $table->dropForeign('fk_user');
        });
    }
};
