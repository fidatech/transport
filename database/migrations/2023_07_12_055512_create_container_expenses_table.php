<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContainerExpensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('container_expenses', function (Blueprint $table) {
            $table->id();
            $table->integer('container_id');
            $table->integer('customer_id');
            $table->string('description')->nullable();
            $table->double('expense_amount');
            $table->integer('currency_id');
            $table->double('exchange_rate');
            $table->integer('exchange_currency');
            $table->double('exchange_amount');
            $table->enum('expense_type', ['transport', 'custom', 'muraqebat', 'other']);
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
        Schema::dropIfExists('container_expenses');
    }
}
