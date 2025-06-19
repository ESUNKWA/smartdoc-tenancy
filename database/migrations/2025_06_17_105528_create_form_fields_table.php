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
        Schema::create('form_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('type_documents_id')->constrained()->onDelete('cascade');
            $table->string('label');
            $table->string('name');
            $table->enum('type', ['text', 'textarea', 'date', 'number', 'select']);
            $table->text('options')->nullable(); // Pour les champs "select"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_fields');
    }
};
