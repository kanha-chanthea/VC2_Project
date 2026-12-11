<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            $table->index('industry');
            $table->index('partnership_type');
            $table->index('start_at');
            $table->index('end_at');
            $table->index(['status', 'archived_at']);
            $table->index(['partner_name', 'partner_code']);
        });

        Schema::table('agreements', function (Blueprint $table) {
            $table->index('agreement_type');
            $table->index('start_date');
            $table->index('end_date');
            $table->index('responsible_user_id');
            $table->index(['status', 'start_date', 'end_date']);
        });
    }

    public function down(): void
    {
        Schema::table('partners', function (Blueprint $table) {
            $table->dropIndex(['industry']);
            $table->dropIndex(['partnership_type']);
            $table->dropIndex(['start_at']);
            $table->dropIndex(['end_at']);
            $table->dropIndex(['status', 'archived_at']);
            $table->dropIndex(['partner_name', 'partner_code']);
        });

        Schema::table('agreements', function (Blueprint $table) {
            $table->dropIndex(['agreement_type']);
            $table->dropIndex(['start_date']);
            $table->dropIndex(['end_date']);
            $table->dropIndex(['responsible_user_id']);
            $table->dropIndex(['status', 'start_date', 'end_date']);
        });
    }
};
