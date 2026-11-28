<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContainersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('containers', function (Blueprint $table) {
            $table->id();
            $table->enum('container_type', ['full', 'shared']);
            $table->string('container_number');
            $table->string('agent')->nullable();
            $table->string('b_l')->nullable();
            $table->string('size')->nullable();
            $table->integer('port')->nullable();
            $table->string('ship_line')->nullable();
            $table->string('shipment_source')->nullable();
            $table->integer('free_time')->nullable();
            $table->date('shipping_date')->nullable();
            $table->string('document')->nullable();
            $table->text('description')->nullable();
            $table->string('status');
            $table->integer('currency_id')->unsigned();
            $table->integer('warehouse_id')->unsigned();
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
        Schema::dropIfExists('containers');
    }
}
