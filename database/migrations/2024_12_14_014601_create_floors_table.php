<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


class CreateFloorsTable extends Migration
{

public function up()
{
    Schema::create('floors', function (Blueprint $table) {
        $table->id('floor_id');
        $table->integer('building_id');
        $table->integer('floor_number');
        $table->integer('total_blocks');
        $table->decimal('size_in_kare', 8, 2);
        $table->string('image_path')->nullable();
        $table->timestamps();
    });
    
}
 public function down(): void
    {
        Schema::dropIfExists('floors');
    }
};
