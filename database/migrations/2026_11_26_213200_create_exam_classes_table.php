<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Classes (and optionally streams) that sit an exam. stream_id NULL = all streams.
        Schema::create('exam_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('stream_id')->nullable()->constrained('streams')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['exam_id', 'class_id'], 'ec_exam_class_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_classes');
    }
};
