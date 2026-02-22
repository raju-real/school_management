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
        Schema::table('student_exams', function (Blueprint $table) {
            $table->decimal('extra_fee', 10, 2)->default(0)->after('total_fee');
            $table->decimal('paid_amount', 10, 2)->default(0)->after('payment_status');
            $table->string('transaction_id', 15)->nullable()->after('paid_amount');
            $table->date('payment_date')->nullable()->after('transaction_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('student_exams', function (Blueprint $table) {
            $table->dropColumn(['extra_fee', 'paid_amount', 'transaction_id', 'payment_date']);
        });
    }
};
