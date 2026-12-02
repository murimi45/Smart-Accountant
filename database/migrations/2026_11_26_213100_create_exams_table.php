<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // An "exam" is an assessment instance: e.g. End Term 2 Examination, 2026.
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('assessment_type_id')->constrained('assessment_types')->restrictOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('term_id')->constrained('terms')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();

            // draft | open | closed | published
            $table->string('status', 20)->default('draft');

            // Strict mark-entry window (inclusive dates)
            $table->date('marks_open_date')->nullable();
            $table->date('marks_close_date')->nullable();

            // Optional contribution to a combined term result. Never forced to total 100.
            $table->decimal('weight', 5, 2)->nullable();

            $table->timestamp('opened_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['school_id', 'academic_year_id', 'term_id'], 'exams_school_year_term_idx');
            $table->index(['school_id', 'status'], 'exams_school_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
