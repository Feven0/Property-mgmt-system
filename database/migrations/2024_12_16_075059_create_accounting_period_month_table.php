<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountingPeriodMonthTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('accounting_period_month', function (Blueprint $table) {
            $table->id();
            $table->string('name'); 
            $table->integer('workable_days'); 
            $table->integer('accounting_period_id'); 
            $table->date('month_start_date');
            $table->date('month_end_date');
            $table->boolean('is_current_month');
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
        Schema::dropIfExists('accounting_period_month');
    }
}
