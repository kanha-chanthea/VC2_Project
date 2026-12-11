<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agreements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('agreement_categories')->cascadeOnDelete();
            $table->string('agreement_code')->unique()->index();
            $table->string('title');
            $table->date('start_date');
            $table->date('end_date');
            $table->foreignId('responsible_user_id')->constrained('users')->cascadeOnDelete();
            $table->text('reporting_requirement')->nullable();
            $table->string('status')->index();
            $table->string('file_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agreements');
    }
};
