<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_card_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            // marks | cbc
            $table->string('presentation', 20)->default('cbc');
            $table->boolean('show_scores')->default(true);
            $table->boolean('show_grades')->default(true);
            $table->boolean('show_positions')->default(true);
            $table->boolean('show_comments')->default(true);
            $table->boolean('show_attendance')->default(true);
            $table->boolean('show_fees')->default(false);
            // off | warn | block_download | block_publish
            $table->string('fee_policy', 20)->default('off');
            $table->string('motto')->nullable();
            $table->string('headteacher_name')->nullable();
            $table->string('class_teacher_label')->default('Class teacher');
            $table->string('headteacher_label')->default('Headteacher');
            $table->timestamps();

            $table->unique('school_id');
        });

        Schema::create('report_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('term_id')->constrained('terms')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('enrollment_id')->nullable()->constrained('student_enrollments')->nullOnDelete();
            $table->foreignId('class_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->foreignId('stream_id')->nullable()->constrained('streams')->nullOnDelete();
            // draft | published
            $table->string('status', 20)->default('draft');
            $table->text('class_teacher_comment')->nullable();
            $table->text('headteacher_comment')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['school_id', 'term_id', 'student_id'], 'report_cards_learner_term_unique');
            $table->index(['school_id', 'term_id', 'class_id'], 'report_cards_class_term_idx');
        });

        Schema::create('report_card_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('report_card_id')->constrained('report_cards')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->text('comment')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['report_card_id', 'subject_id'], 'report_card_comments_subject_unique');
        });

        Schema::create('report_card_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('report_card_id')->constrained('report_cards')->cascadeOnDelete();
            $table->unsignedInteger('version');
            $table->json('snapshot');
            $table->timestamp('published_at');
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['report_card_id', 'version'], 'report_card_versions_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_card_versions');
        Schema::dropIfExists('report_card_comments');
        Schema::dropIfExists('report_cards');
        Schema::dropIfExists('report_card_settings');
    }
};
