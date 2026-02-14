<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

Class CreateTenantsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('full_name_amharic')->nullable();
            $table->string('email')->unique();
            $table->string('phone_number');
            $table->string('phone_number_2')->nullable();
            $table->string('address');
            $table->string('id_passport_no');
            $table->string('gender');
            $table->integer('tin_number');
            $table->string('primary_account_number');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
