<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('grade')->nullable(); // e.g. Grade 10, Grade 11
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('batch_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('type', ['center', 'online'])->default('center');
            $table->date('birth_date')->nullable();
            $table->string('address')->nullable();
            $table->string('school')->nullable();
            $table->integer('points')->default(0);
            $table->integer('streak')->default(0);
            $table->date('last_activity')->nullable();
            $table->timestamps();

            $table->index('batch_id');
            $table->index('type');
        });

        Schema::create('parent_student', function (Blueprint $table) {
            $table->foreignId('parent_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->primary(['parent_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parent_student');
        Schema::dropIfExists('student_profiles');
        Schema::dropIfExists('batches');
    }
};
