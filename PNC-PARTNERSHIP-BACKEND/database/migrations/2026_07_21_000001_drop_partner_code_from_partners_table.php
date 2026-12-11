<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            $table->dropIndex(['partner_name', 'partner_code']);
            $table->dropColumn('partner_code');
        });
    }

    public function down(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            $table->string('partner_code')->nullable()->unique()->after('id');
            $table->index(['partner_name', 'partner_code']);
        });
    }
};
