<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateItemLedgerEntryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('item_ledger_entry', function (Blueprint $table) {
            $table->id();
            $table->integer('item_id');
            $table->date('posting_date');
            $table->integer('document_no');
            $table->string('entry_type');
            $table->string('document_type');
            $table->double('quantity');
            $table->double('unit_cost');
            $table->double('unit_price');
            $table->double('amount_including_vat');
            $table->string('location');
            $table->string('external_document_number');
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
        Schema::dropIfExists('item_ledger_entry');
    }
}
