<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('class_id');
            $table->string('subject_code')->nullable();
            $table->string('subject_name');
            $table->integer('full_marks')->default(100);
            $table->integer('theory_marks')->default(0);
            $table->integer('incourse_marks')->default(0);
            $table->string('type')->default('compulsory'); // compulsory or optional
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('subjects');
    }
};
