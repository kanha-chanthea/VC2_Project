<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            $table->string('partner_code')->nullable()->unique()->after('id');
            $table->string('partnership_type')->nullable()->after('industry');
            $table->string('logo')->nullable()->after('address');
            $table->timestamp('archived_at')->nullable()->after('updated_at');
        });
    }

    public function down(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            $table->dropColumn([
                'partner_code',
                'partnership_type',
                'organization_type',
                'logo',
                'archived_at',
            ]);
        });
    }
};
