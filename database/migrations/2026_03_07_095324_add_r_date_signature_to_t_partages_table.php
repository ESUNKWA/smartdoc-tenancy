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
            $table->timestamp('r_date_signature')->nullable()->after('r_signature');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('t_partages', function (Blueprint $table) {
             $table->dropColumn('r_date_signature');
        });
    }
};
