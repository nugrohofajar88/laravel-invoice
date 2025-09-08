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
        Schema::create('accounting_invoices', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_transaction')->index('id_transaction');
            $table->string('invoice_number', 30)->nullable();
            $table->decimal('amount', 10)->default(0);
            $table->decimal('discount', 10)->default(0);
            $table->decimal('discount_amount', 10)->nullable()->comment('discount on total invoice');
            $table->dateTime('processed_time')->nullable();
            $table->dateTime('done_time')->nullable();
            $table->tinyInteger('status')->nullable()->default(0)->comment('0: confirmation, 1: request token, 2: waiting list, 3: processing, 4: done, 5 : Cancelled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounting_invoices');
    }
};
