<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLabourerRentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('labourer_rents', function (Blueprint $table) {
            $table->id();
            $table->string('customer_code');
            $table->string('description')->nullable();
            $table->double('rent_amount');
            $table->integer('currency_id');
            $table->double('paid_amount');
            $table->integer('company_id');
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
        Schema::dropIfExists('labourer_rents');
    }
}
