<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseLinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_lines', function (Blueprint $table) {
            $table->id();
            $table->string('purchase_type');
            $table->double('quantity');
            $table->double('quantity_to_receive');
            $table->double('quantity_received');
            $table->double('vat_percentage');
            $table->integer('purchase_id');
            $table->integer('item_id');
            $table->integer('unit_of_measure_id');
            $table->integer('location_id');
            $table->double('discount');
            $table->double('unit_cost');
            $table->double('amount_including_vat');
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
        Schema::table('purchase_lines', function (Blueprint $table) {
            //
        });
    }
}
