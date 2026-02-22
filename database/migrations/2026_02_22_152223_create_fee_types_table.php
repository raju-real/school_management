<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('fee_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');                         // e.g. "Monthly Class Fee", "Sports Fee"
            $table->text('description')->nullable();
            $table->decimal('default_amount', 10, 2)->default(0); // Suggested/default fee amount
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('fee_types');
    }
};
