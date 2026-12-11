<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prospects', function (Blueprint $table) {
            $table->id();
            $table->string('partner_name');
            $table->string('industry')->nullable();
            $table->string('contact_person')->nullable();
            $table->foreignId('assigned_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('stage')->default('lead');
            $table->text('next_action')->nullable();
            $table->date('follow_up_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prospects');
    }
};
