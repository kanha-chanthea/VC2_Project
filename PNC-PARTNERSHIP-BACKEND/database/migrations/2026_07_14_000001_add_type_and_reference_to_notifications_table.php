<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->string('type')->nullable()->after('user_id');
            $table->string('reference_type')->nullable()->after('is_read');
            $table->unsignedBigInteger('reference_id')->nullable()->after('reference_type');
            $table->timestamp('read_at')->nullable()->after('is_read');

            $table->index(['reference_type', 'reference_id']);
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex(['reference_type', 'reference_id']);
            $table->dropIndex(['type']);

            $table->dropColumn(['type', 'reference_type', 'reference_id', 'read_at']);
        });
    }
};
