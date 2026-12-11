
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            // Drop title column
            $table->dropColumn('title');

            // Drop total_hour (added by 2026_07_14_000001 migration)
            $table->dropColumn('total_hour');

            // Rename activity_date (date type) to start_time, change to datetime
            $table->renameColumn('activity_date', 'start_time');
        });

        // Change start_time from date to datetime and re-add index
        Schema::table('activities', function (Blueprint $table) {
            $table->dateTime('start_time')->change();
            $table->index('start_time');
        });

        // Add end_time column
        Schema::table('activities', function (Blueprint $table) {
            $table->dateTime('end_time')->nullable()->after('start_time');
        });
    }

    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->dropColumn('end_time');
            $table->dropIndex(['start_time']);
            $table->date('start_time')->change();
            $table->renameColumn('start_time', 'activity_date');
            $table->string('title');
            $table->decimal('total_hour', 8, 2)->nullable()->after('description');
        });
    }
};
