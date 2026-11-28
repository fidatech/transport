<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->integer('customer_id');
            $table->text('description')->nullable();
            $table->integer('currency_id');
            $table->double('credit')->default(0);
            $table->double('debit')->default(0);
            $table->enum('status', ['credit', 'debit']);
            $table->integer('operation_type');
            $table->string('table_name');
            $table->integer('table_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('accounts');
    }
}
