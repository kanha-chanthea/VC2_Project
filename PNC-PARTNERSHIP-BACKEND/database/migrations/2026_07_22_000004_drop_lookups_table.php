<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('lookups');
    }

    public function down(): void
    {
        // Re-create the lookups table if rolled back
        Schema::create('lookups', function ($table) {
            $table->id();
            $table->string('type');
            $table->string('label');
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }
};
