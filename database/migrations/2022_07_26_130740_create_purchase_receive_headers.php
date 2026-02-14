<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseReceiveHeaders extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_receive_headers', function (Blueprint $table) {
            $table->id();
            $table->integer('order_id');
            $table->string('grn_unmber');
            $table->date('received_date');
            $table->double('total_quantity');
            $table->string('reference_no');
            $table->double('shipping_cost');
            $table->double('grand_total');
            $table->string('external_document_no');
            $table->string('plate_no');
            $table->integer('user_id');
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
        Schema::dropIfExists('purchase_receive_headers');
    }
}
