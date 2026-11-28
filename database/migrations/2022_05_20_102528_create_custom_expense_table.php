<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomExpenseTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('custom_expense', function (Blueprint $table) {
            $table->id();
            $table->integer('container_id');
            $table->integer('agent');
            $table->integer('custom');
            $table->double('frieght');
            $table->integer('currency_id');
            $table->double('exchange_rate');
            $table->double('amount');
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
        Schema::dropIfExists('custom_expense');
    }
}
