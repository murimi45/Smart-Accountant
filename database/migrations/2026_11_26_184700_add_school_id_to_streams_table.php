<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('streams', function (Blueprint $table) {
            if (! Schema::hasColumn('streams', 'school_id')) {
                $table->foreignId('school_id')->nullable()->after('id')->constrained('schools')->cascadeOnDelete();
            }
        });

        // Backfill from parent class
        if (Schema::hasColumn('streams', 'school_id')) {
            DB::table('streams')
                ->join('classes', 'streams.class_id', '=', 'classes.id')
                ->update(['streams.school_id' => DB::raw('classes.school_id')]);
        }
    }

    public function down(): void
    {
        Schema::table('streams', function (Blueprint $table) {
            if (Schema::hasColumn('streams', 'school_id')) {
                $table->dropConstrainedForeignId('school_id');
            }
        });
    }
};
