<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('fee_collections', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');         // Which student
            $table->unsignedBigInteger('fee_type_id');        // Which type of fee
            $table->unsignedBigInteger('student_exam_id')->nullable(); // Linked to exam form fill up (optional)
            $table->string('transaction_id', 10)->unique();   // Unique max 10 char TX ID
            $table->decimal('amount', 10, 2);                 // Amount collected
            $table->decimal('extra_amount', 10, 2)->default(0); // Extra/fine/misc
            $table->string('payment_status')->default('paid'); // paid | due
            $table->date('collection_date');                  // Date of collection
            $table->string('academic_year', 20)->nullable();  // e.g. "2025-2026"
            $table->text('note')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('fee_type_id')->references('id')->on('fee_types')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('fee_collections');
    }
};
