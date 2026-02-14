<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


class CreateBlocksTable extends Migration
{

public function up()
{
    Schema::create('blocks', function (Blueprint $table) {
        $table->id('block_id');
        $table->integer('building_id');
        $table->integer('floor_id');
        $table->integer('block_number');
        $table->decimal('size_in_kare', 8, 2);
        $table->timestamps();
    });
    
}
 public function down(): void
    {
        Schema::dropIfExists('blocks');
    }
};
