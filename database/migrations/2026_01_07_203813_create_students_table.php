<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_no', 191)->nullable()->unique();
            $table->string('student_id', 191)->nullable()->unique();
            $table->string('full_name', 191)->nullable();
            $table->string('nick_name', 191)->nullable();
            $table->string('father_name', 191)->nullable();
            $table->string('mother_name', 191)->nullable();
            $table->string('father_mobile', 191)->nullable();
            $table->string('mother_mobile', 191)->nullable();
            $table->string('photo', 255)->nullable();
            $table->string('nationality', 191)->nullable();
            $table->string('religion', 191)->nullable();
            $table->string('gender', 191)->nullable();
            
            // linking to classes and sections instead of arbitrary strings
            $table->unsignedBigInteger('class_id')->nullable();
            $table->unsignedBigInteger('section_id')->nullable();
            
            // Other useful info
            $table->string('roll', 191)->nullable(); // current roll
            $table->string('status', 191)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('students');
    }
};
