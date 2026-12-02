<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('description')->nullable();
            $table->string('version')->default('1.0.0');
            $table->boolean('is_core')->default(false);
            $table->timestamps();
        });

        Schema::create('school_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->string('status')->default('active'); // active|trial|expired|disabled
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->json('settings')->nullable();
            $table->timestamps();

            $table->unique(['school_id', 'module_id']);
            $table->index(['school_id', 'status']);
        });

        $now = now();
        $catalog = [
            ['slug' => 'accountant', 'name' => 'Fees & Finance', 'description' => 'Fees, cashbook, payroll and reports', 'is_core' => true],
            ['slug' => 'hr', 'name' => 'HR', 'description' => 'Staff records', 'is_core' => false],
        ];

        foreach ($catalog as $module) {
            DB::table('modules')->insert([
                'slug' => $module['slug'],
                'name' => $module['name'],
                'description' => $module['description'],
                'version' => '1.0.0',
                'is_core' => $module['is_core'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $moduleIds = DB::table('modules')->whereIn('slug', ['accountant', 'hr'])->pluck('id', 'slug');
        $schoolIds = DB::table('schools')->pluck('id');

        foreach ($schoolIds as $schoolId) {
            foreach ($moduleIds as $moduleId) {
                DB::table('school_modules')->insert([
                    'school_id' => $schoolId,
                    'module_id' => $moduleId,
                    'status' => 'active',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('school_modules');
        Schema::dropIfExists('modules');
    }
};
