<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Audit trail for every status transition and marks-window change.
        Schema::create('exam_status_changes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            // opened | closed | published | reopened | unpublished | window_changed
            $table->string('action', 30);
            $table->string('from_status', 20)->nullable();
            $table->string('to_status', 20)->nullable();
            $table->date('old_open_date')->nullable();
            $table->date('old_close_date')->nullable();
            $table->date('new_open_date')->nullable();
            $table->date('new_close_date')->nullable();
            $table->text('reason')->nullable();
            $table->timestamps();

            $table->index(['exam_id', 'created_at'], 'esc_exam_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_status_changes');
    }
};
