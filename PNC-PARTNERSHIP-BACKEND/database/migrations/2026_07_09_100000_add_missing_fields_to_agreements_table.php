<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agreements', function (Blueprint $table) {
            if (!Schema::hasColumn('agreements', 'agreement_type')) {
                $table->string('agreement_type', 255)->nullable()->after('title');
            }
            if (!Schema::hasColumn('agreements', 'duration')) {
                $table->integer('duration')->nullable()->after('end_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('agreements', function (Blueprint $table) {
            $table->dropColumn(['agreement_type', 'duration']);
        });
    }
};
