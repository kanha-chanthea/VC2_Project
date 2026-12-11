<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->json('activity_types')->nullable()->after('partner_id');
        });

        DB::table('activities')->orderBy('id')->each(function ($row) {
            $types = $row->activity_type ? [$row->activity_type] : [];
            DB::table('activities')
                ->where('id', $row->id)
                ->update(['activity_types' => json_encode($types)]);
        });

        Schema::table('activities', function (Blueprint $table) {
            $table->dropColumn('activity_type');
        });

        Schema::table('activities', function (Blueprint $table) {
            $table->renameColumn('activity_types', 'activity_type');
        });
    }

    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->string('activity_type_old')->nullable()->after('partner_id');
        });

        DB::table('activities')->orderBy('id')->each(function ($row) {
            $types = json_decode($row->activity_type ?? '[]', true);
            $first = is_array($types) ? ($types[0] ?? null) : null;
            DB::table('activities')
                ->where('id', $row->id)
                ->update(['activity_type_old' => $first]);
        });

        Schema::table('activities', function (Blueprint $table) {
            $table->dropColumn('activity_type');
        });

        Schema::table('activities', function (Blueprint $table) {
            $table->renameColumn('activity_type_old', 'activity_type');
        });
    }
};
