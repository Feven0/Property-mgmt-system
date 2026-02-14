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
        Schema::create('employees', function (Blueprint $table) {
            $table->id(); // Primary key with auto-increment
            $table->string('f_name'); // First name
            $table->string('l_name'); // Last name
            $table->integer('position_id')->nullable(); // Position ID
            $table->string('phone'); // Company phone
            $table->string('email'); // Email
            $table->integer('status')->default(1); // Status with default value
            $table->date('birth_date'); // Birth date
            $table->integer('years_of_experience'); // Years of experience
            $table->date('employment_date'); // Employment date
            $table->timestamps(); // Created at and updated at
            $table->string('martial_status')->nullable(); // Marital status
            $table->tinyInteger('is_male')->nullable(); // Gender
            $table->string('employeement_type')->nullable(); // Employment type
            $table->string('amharic_f_name')->nullable(); // Amharic first name
            $table->string('amharic_l_name')->nullable(); // Amharic last name

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
