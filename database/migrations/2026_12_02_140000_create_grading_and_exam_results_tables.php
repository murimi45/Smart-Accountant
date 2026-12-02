<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grading_schemes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('name');
            // marks = letter / points. cbc = performance level. Rankings follow the tick for both.
            $table->string('kind', 20);
            $table->boolean('rankings_enabled')->default(false);
            $table->boolean('is_default')->default(false);
            $table->string('status', 20)->default('active');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['school_id', 'kind', 'status'], 'grading_schemes_school_kind_idx');
        });

        Schema::create('grading_bands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('grading_scheme_id')->constrained('grading_schemes')->cascadeOnDelete();
            $table->string('label', 30);
            $table->decimal('min_percent', 5, 2);
            $table->decimal('max_percent', 5, 2);
            $table->decimal('points', 6, 2)->nullable();
            $table->string('remark')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['grading_scheme_id', 'min_percent'], 'grading_bands_scheme_min_idx');
        });

        Schema::table('exams', function (Blueprint $table) {
            $table->foreignId('grading_scheme_id')
                ->nullable()
                ->after('assessment_type_id')
                ->constrained('grading_schemes')
                ->nullOnDelete();
        });

        Schema::create('exam_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('exam_mark_sheet_id')->constrained('exam_mark_sheets')->cascadeOnDelete();
            $table->foreignId('exam_mark_id')->nullable()->constrained('exam_marks')->nullOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('term_id')->constrained('terms')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('stream_id')->nullable()->constrained('streams')->nullOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            // Kept so a later enrollment move cannot rewrite who this result belonged to.
            $table->foreignId('enrollment_id')->nullable()->constrained('student_enrollments')->nullOnDelete();
            $table->foreignId('grading_scheme_id')->nullable()->constrained('grading_schemes')->nullOnDelete();
            $table->string('scheme_kind', 20)->nullable();
            $table->string('entry', 20);
            $table->decimal('score', 8, 2)->nullable();
            $table->decimal('max_marks', 8, 2)->nullable();
            $table->decimal('percentage', 5, 2)->nullable();
            $table->string('grade_label', 30)->nullable();
            $table->decimal('grade_points', 6, 2)->nullable();
            $table->string('grade_remark')->nullable();
            $table->decimal('exam_weight', 5, 2)->nullable();
            $table->decimal('weighted_score', 8, 2)->nullable();
            $table->unsignedInteger('position')->nullable();
            $table->timestamp('computed_at')->nullable();
            $table->timestamps();

            $table->unique(['exam_mark_sheet_id', 'student_id'], 'exam_results_sheet_student_unique');
            $table->index(['school_id', 'academic_year_id', 'term_id', 'class_id'], 'exam_results_class_term_idx');
            $table->index(['school_id', 'student_id', 'academic_year_id'], 'exam_results_learner_idx');
            $table->index(['exam_id', 'class_id', 'subject_id'], 'exam_results_exam_subject_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_results');

        Schema::table('exams', function (Blueprint $table) {
            $table->dropConstrainedForeignId('grading_scheme_id');
        });

        Schema::dropIfExists('grading_bands');
        Schema::dropIfExists('grading_schemes');
    }
};
