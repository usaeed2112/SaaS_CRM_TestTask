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
        Schema::create('custom_field_schemas', function (Blueprint $table) {
            $table->id();
            $table->enum('entity_type', ['customer', 'project', 'appointment']);
            $table->string('field_key');           // e.g. "urgency", "address"
            $table->enum('field_type', ['text', 'select', 'date', 'number', 'boolean']);
            $table->string('label');               // human readable label
            $table->json('options')->nullable();   // only for select type
            $table->boolean('is_required')->default(false);
            $table->boolean('is_searchable')->default(false);
            $table->timestamps();

            $table->unique(['entity_type', 'field_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_field_schemas');
    }
};
