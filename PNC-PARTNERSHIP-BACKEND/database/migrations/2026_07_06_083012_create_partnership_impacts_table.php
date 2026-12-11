<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partnership_impacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained()->cascadeOnDelete();
            $table->integer('internship_count')->default(0);
            $table->integer('recruitment_count')->default(0);
            $table->integer('scholarship_count')->default(0);
            $table->decimal('donation_value', 15, 2)->default(0);
            $table->decimal('sponsorship_value', 15, 2)->default(0);
            $table->integer('volunteer_hours')->default(0);
            $table->decimal('software_license_value', 15, 2)->default(0);
            $table->decimal('in_kind_support', 15, 2)->default(0);
            $table->decimal('total_value', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partnership_impacts');
    }
};
