<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


class CreateRentalsTable extends Migration
{

public function up()
{
    Schema::create('rentals', function (Blueprint $table) {
        $table->id('rental_id');
        $table->integer('tenant_id');
        $table->integer('building_id');
        $table->integer('block_id');                                                                                                                                                                                                                                                               $table->integer('floor_id');
        $table->date('contract_start_date');
        $table->date('contract_end_date');
        $table->timestamps();
    });
    
  }  
 public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};