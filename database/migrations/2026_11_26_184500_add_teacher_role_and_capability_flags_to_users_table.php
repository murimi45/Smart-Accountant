<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('superadmin','admin','accountant','teacher') NOT NULL DEFAULT 'admin'");
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check');
            DB::statement("ALTER TABLE users ADD CONSTRAINT users_role_check CHECK (role IN ('superadmin','admin','accountant','teacher'))");
        } else {
            // sqlite / others: role is typically stored as string already
        }

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'is_headteacher')) {
                $table->boolean('is_headteacher')->default(false)->after('role');
            }
            if (! Schema::hasColumn('users', 'can_moderate')) {
                $table->boolean('can_moderate')->default(false)->after('is_headteacher');
            }
            if (! Schema::hasColumn('users', 'can_publish_reports')) {
                $table->boolean('can_publish_reports')->default(false)->after('can_moderate');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'can_publish_reports')) {
                $table->dropColumn('can_publish_reports');
            }
            if (Schema::hasColumn('users', 'can_moderate')) {
                $table->dropColumn('can_moderate');
            }
            if (Schema::hasColumn('users', 'is_headteacher')) {
                $table->dropColumn('is_headteacher');
            }
        });

        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('superadmin','admin','accountant') NOT NULL DEFAULT 'admin'");
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check');
            DB::statement("ALTER TABLE users ADD CONSTRAINT users_role_check CHECK (role IN ('superadmin','admin','accountant'))");
        }
    }
};
