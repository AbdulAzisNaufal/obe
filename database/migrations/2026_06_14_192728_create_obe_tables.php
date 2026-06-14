<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. ACADEMIC BASE
        Schema::create('faculties', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained()->cascadeOnDelete();
            $table->string('code', 50)->unique();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50); // e.g., "2023/2024"
            $table->string('semester', 20); // Diubah dari enum ke string ('odd', 'even', 'short')
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        // 2. USERS & PROFILES
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role', 20)->index(); // Diubah dari enum ke string ('admin', 'lecturer', 'student')
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        // Tabel Bawaan Laravel 11 untuk Auth/Sessions
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('lecturers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('department_id')->constrained()->restrictOnDelete();
            $table->string('employee_number', 50)->unique(); // NIP
            $table->string('phone', 20)->nullable();
            $table->string('birth_place', 100)->nullable();
            $table->date('birth_date')->nullable();
            $table->text('address')->nullable();
            $table->string('photo_path')->nullable();
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('department_id')->constrained()->restrictOnDelete();
            $table->string('student_number', 50)->unique(); // NPM/NIM
            $table->string('phone', 20)->nullable();
            $table->string('photo_path')->nullable();
            $table->timestamps();
        });

        // 3. CURRICULUM & COURSES
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained()->restrictOnDelete();
            $table->string('code', 50)->index();
            $table->string('name');
            $table->integer('credit_theory')->default(0);
            $table->integer('credit_practice')->default(0);
            $table->integer('semester');
            $table->string('course_type', 50)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // 4. OBE CORE (CPL, CPMK, Sub-CPMK)
        Schema::create('plos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained()->cascadeOnDelete();
            $table->string('code', 20);
            $table->text('description');
            $table->string('aspect')->nullable();
            $table->timestamps();
        });

        Schema::create('clos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plo_id')->constrained()->cascadeOnDelete();
            $table->string('code', 20);
            $table->text('description');
            $table->timestamps();
        });

        Schema::create('sub_clos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clo_id')->constrained()->cascadeOnDelete();
            $table->string('code', 20);
            $table->text('description');
            $table->timestamps();
        });

        // 5. COURSE IMPLEMENTATION & RPS
        Schema::create('course_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained()->restrictOnDelete();
            $table->string('name', 50);
            $table->timestamps();
        });

        Schema::create('class_lecturer', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_class_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lecturer_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_coordinator')->default(false);
            $table->unique(['course_class_id', 'lecturer_id']);
        });

        Schema::create('class_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_class_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->unique(['course_class_id', 'student_id']);
        });

        Schema::create('lesson_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sub_clo_id')->nullable()->constrained()->nullOnDelete();
            $table->string('week_number', 20);
            $table->text('material');
            $table->text('indicators')->nullable();
            $table->text('criteria')->nullable();
            $table->text('offline_method')->nullable();
            $table->text('online_method')->nullable();
            $table->decimal('weight_percentage', 5, 2)->default(0);
            $table->timestamps();
        });

        // 6. EVALUATION & GRADING
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_class_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sub_clo_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->decimal('weight_percentage', 5, 2);
            $table->timestamps();
        });

        Schema::create('student_grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assessment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->decimal('score', 5, 2);
            $table->timestamps();
            
            $table->unique(['assessment_id', 'student_id']); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_grades');
        Schema::dropIfExists('assessments');
        Schema::dropIfExists('lesson_plans');
        Schema::dropIfExists('class_student');
        Schema::dropIfExists('class_lecturer');
        Schema::dropIfExists('course_classes');
        Schema::dropIfExists('sub_clos');
        Schema::dropIfExists('clos');
        Schema::dropIfExists('plos');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('students');
        Schema::dropIfExists('lecturers');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
        Schema::dropIfExists('academic_years');
        Schema::dropIfExists('departments');
        Schema::dropIfExists('faculties');
    }
};