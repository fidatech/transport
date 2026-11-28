<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContainerItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('container_items', function (Blueprint $table) {
            $table->id();
            $table->string('customer_id');
            $table->string('description')->nullable();
            $table->integer('cortons')->default(0);
            $table->integer('quantity')->default(0);
            $table->double('cbm')->default(0);
            $table->double('weight')->default(0);
            $table->double('price')->default(0);
            $table->double('total_rent')->default(0);
            $table->integer('currency_id');
            $table->integer('container_id');
            $table->enum('measure_type', ['cbm', 'kgs'])->default('kgs');
            $table->enum('in_out', ['IN', 'OUT'])->default('IN');
            $table->enum('status', ['Pending', 'Approved'])->default('Pending');
            $table->enum('unloaded', ['YES', 'NO'])->default('NO');
            $table->integer('warehouse_id');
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
        Schema::dropIfExists('container_items');
    }
}
