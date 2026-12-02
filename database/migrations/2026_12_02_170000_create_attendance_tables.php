<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->json('sessions');
            $table->json('school_days');
            $table->unsignedSmallInteger('required_days')->nullable();
            // present | absent — whether a late mark counts as attended
            $table->string('late_counts_as', 20)->default('present');
            $table->timestamps();

            $table->unique('school_id');
        });

        Schema::create('attendance_registers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('term_id')->constrained('terms')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('stream_id')->nullable()->constrained('streams')->nullOnDelete();
            // 0 when the register is for the whole class, so the unique key can include it
            $table->unsignedBigInteger('stream_key')->default(0);
            $table->string('session', 40);
            $table->date('register_date');
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(
                ['school_id', 'class_id', 'stream_key', 'register_date', 'session'],
                'attendance_registers_day_unique'
            );
            $table->index(['school_id', 'term_id', 'class_id'], 'attendance_registers_term_class_idx');
        });

        Schema::create('attendance_marks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('attendance_register_id')->constrained('attendance_registers')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('enrollment_id')->nullable()->constrained('student_enrollments')->nullOnDelete();
            // present | absent | late | excused
            $table->string('status', 20);
            $table->timestamps();

            $table->unique(['attendance_register_id', 'student_id'], 'attendance_marks_learner_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_marks');
        Schema::dropIfExists('attendance_registers');
        Schema::dropIfExists('attendance_settings');
    }
};
