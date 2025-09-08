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
        Schema::create('accounting_payment_invoices', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_payment')->index('id_payment');
            $table->unsignedInteger('id_invoice')->index('id_invoice');
            $table->decimal('amount', 10)->default(0);
            $table->boolean('is_down_payment')->default(false);
            $table->dateTime('cancelled_on')->nullable();
            $table->boolean('fully_refunded')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounting_payment_invoices');
    }
};
