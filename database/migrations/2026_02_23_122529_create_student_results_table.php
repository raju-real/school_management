<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('student_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_exam_id')->unique()->constrained()->cascadeOnDelete();
            $table->decimal('total_marks', 8, 2)->default(0);
            $table->string('grade_point', 10)->nullable(); // e.g., A+, A, A-, F
            $table->decimal('gpa', 4, 2)->nullable();
            $table->text('remarks')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('student_results');
    }
};
