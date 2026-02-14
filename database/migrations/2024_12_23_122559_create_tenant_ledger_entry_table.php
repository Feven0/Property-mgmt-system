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
        Schema::create('tenant_ledger_entry', function (Blueprint $table) {
            $table->id();
            $table->integer('invoice_id');
            $table->integer('tenant_id');
            $table->double('amount'); 
            $table->enum('document_type', array_values(config('enums.document_type'))); 
            $table->string('path');    
            $table->string('document_no');    
            $table->date('payment_date');
            $table->integer('approver_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenant_ledger_entry');
    }
};
