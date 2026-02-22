<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('unique_id', 50)->unique();
            $table->unsignedBigInteger('class_id'); // Some might link to class directly
            $table->string('name'); // A, B, C, Science, Arts
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('class_id')->references('id')->on('classes')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('sections');
    }
};
