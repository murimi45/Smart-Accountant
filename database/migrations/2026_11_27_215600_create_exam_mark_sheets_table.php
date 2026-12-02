<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_mark_sheets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('stream_id')->nullable()->constrained('streams')->nullOnDelete();
            // 0 means the whole class. Keeps one sheet per exam, class, stream and learning area.
            $table->unsignedBigInteger('stream_scope')->default(0);
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();

            // draft | submitted | under_review | returned | approved | locked | published
            $table->string('status', 20)->default('draft');

            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('return_reason')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('locked_at')->nullable();
            $table->foreignId('locked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(
                ['exam_id', 'class_id', 'subject_id', 'stream_scope'],
                'exam_mark_sheets_unique_register'
            );
            $table->index(['school_id', 'exam_id', 'status'], 'exam_mark_sheets_school_exam_status_idx');
        });

        Schema::create('exam_marks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('exam_mark_sheet_id')->constrained('exam_mark_sheets')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('enrollment_id')->constrained('student_enrollments')->cascadeOnDelete();
            // mark | absent | exempt | missing
            $table->string('entry', 20)->default('missing');
            $table->decimal('score', 8, 2)->nullable();
            $table->timestamps();

            $table->unique(['exam_mark_sheet_id', 'student_id'], 'exam_marks_sheet_student_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_marks');
        Schema::dropIfExists('exam_mark_sheets');
    }
};
