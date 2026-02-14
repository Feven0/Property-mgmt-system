<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseHeadersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_headers', function (Blueprint $table) {
            $table->id();
            $table->string('po_number');
            $table->date('order_date');
            $table->integer('supplier_id');
            $table->double('total_quantity');
            $table->string('reference_no');
            $table->double('total_cost');          
            $table->double('grand_total');
            $table->boolean('is_withhold');
            $table->text('remark')->nullable();
            $table->integer('user_id');
            $table->string('status')->default('submitted');
            $table->string('external_document_no')->nullable();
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
        Schema::dropIfExists('purchase_headers');
    }
}
