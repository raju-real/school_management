<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // For 'form fill up' - the registration of a student for an exam
        Schema::create('student_exams', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('exam_id');
            $table->unsignedBigInteger('class_id');
            $table->unsignedBigInteger('section_id');
            $table->string('student_roll')->nullable(); // current roll
            $table->decimal('total_fee', 10, 2)->default(0);
            $table->string('payment_status')->default('unpaid'); // unpaid, paid
            $table->timestamps();
            
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('exam_id')->references('id')->on('exams')->onDelete('cascade');
        });
        
        // The papers/subjects a student is taking in this exam
        Schema::create('student_exam_subjects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_exam_id');
            $table->unsignedBigInteger('subject_id');
            
            // Marks for this paper
            $table->decimal('theory_obtained', 5, 2)->nullable();
            $table->decimal('incourse_obtained', 5, 2)->nullable();
            $table->decimal('total_obtained', 5, 2)->nullable();
            $table->timestamps();
            
            $table->foreign('student_exam_id')->references('id')->on('student_exams')->onDelete('cascade');
            $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('student_exam_subjects');
        Schema::dropIfExists('student_exams');
    }
};
