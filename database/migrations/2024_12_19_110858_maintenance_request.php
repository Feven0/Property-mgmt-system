<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('maintenance_requests', function (Blueprint $table) {
            $table->id('request_id');
            $table->integer('tenant_id');
            $table->integer('building_id');
            $table->integer('floor_id');
            $table->integer('block_id');
            $table->integer('maintenance_request_types');
            $table->integer('maintainer_id')->nullable();   // use tenants to mimic employees unitil employee crud is done
            $table->text('description');
            $table->enum('status', array_values(config('enums.status')));
            $table->date('request_date');
            $table->date('completion_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_requests');
    }
};
