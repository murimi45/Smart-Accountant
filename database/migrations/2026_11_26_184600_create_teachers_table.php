<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            $table->string('full_name');
            $table->string('tsc_number')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->boolean('is_headteacher')->default(false);
            $table->boolean('can_moderate')->default(false);
            $table->boolean('can_publish_reports')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['school_id', 'status']);
            $table->unique(['school_id', 'tsc_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
