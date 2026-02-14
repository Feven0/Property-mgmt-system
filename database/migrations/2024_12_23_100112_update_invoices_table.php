<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    
    public function up()
{
    Schema::table('invoices', function (Blueprint $table) {
        $table->double('paid_amount')->nullable();
        $table->double('remaining_amount')->nullable();
        $table->string('status')->nullable();
        $table->string('document_no')->nullable();


       
    });
}

    public function down(): void
    {
        //
    }
};
