<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('academic_years', function (Blueprint $table) {
            if (! Schema::hasColumn('academic_years', 'status')) {
                $table->string('status', 20)->default('planned')->after('is_current');
            }
            if (! Schema::hasColumn('academic_years', 'closed_at')) {
                $table->timestamp('closed_at')->nullable()->after('status');
            }
        });

        // Backfill from existing is_current flag
        DB::table('academic_years')->where('is_current', true)->update(['status' => 'active']);
        DB::table('academic_years')->where('is_current', false)->update(['status' => 'planned']);
    }

    public function down(): void
    {
        Schema::table('academic_years', function (Blueprint $table) {
            if (Schema::hasColumn('academic_years', 'closed_at')) {
                $table->dropColumn('closed_at');
            }
            if (Schema::hasColumn('academic_years', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
