<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('fee_collections', function (Blueprint $table) {
            $table->decimal('waiver', 10, 2)->default(0)->after('extra_amount');
            $table->unsignedBigInteger('collected_by')->nullable()->after('note');
            
            $table->foreign('collected_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('fee_collections', function (Blueprint $table) {
            $table->dropForeign(['collected_by']);
            $table->dropColumn(['waiver', 'collected_by']);
        });
    }
};
