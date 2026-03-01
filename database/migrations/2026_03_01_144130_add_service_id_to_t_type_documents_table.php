<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('t_type_documents', function (Blueprint $table) {

            $table->foreignId('service_id')
                  ->after('id')
                   ->nullable() 
                  ->constrained('services') // nom exact de ta table service
                  ->onDelete('cascade'); // si service supprimé → types supprimés

        });
    }

    public function down()
    {
        Schema::table('t_type_documents', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropColumn('service_id');
        });
    }
};
