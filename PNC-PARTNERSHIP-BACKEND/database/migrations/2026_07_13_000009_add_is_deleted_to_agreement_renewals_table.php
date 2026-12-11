<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agreement_renewals', function (Blueprint $table) {
            $table->boolean('is_deleted')->default(false)->after('renewed_by');
        });
    }

    public function down(): void
    {
        Schema::table('agreement_renewals', function (Blueprint $table) {
            $table->dropColumn('is_deleted');
        });
    }
};
