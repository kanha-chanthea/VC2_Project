<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fundraising_opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('funder_id')->constrained()->cascadeOnDelete();
            $table->string('opportunity_name');
            $table->decimal('requested_amount', 15, 2)->nullable();
            $table->integer('probability')->nullable();
            $table->date('deadline')->nullable();
            $table->string('stage')->default('identification');
            $table->foreignId('assigned_user_id')->constrained('users')->cascadeOnDelete();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fundraising_opportunities');
    }
};
