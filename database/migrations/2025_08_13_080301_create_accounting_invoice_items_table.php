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
        Schema::create('accounting_invoice_items', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_invoice')->index('id_invoice');
            $table->unsignedInteger('id_plat')->nullable()->index('id_plat');
            $table->unsignedInteger('id_service')->nullable()->index('id_service');
            $table->decimal('price', 10)->nullable()->comment('item price');
            $table->decimal('qty', 10)->unsigned()->comment('service_price qty using decimal');
            $table->integer('minutes')->default(0)->comment('for price using minutes');
            $table->decimal('amount', 10)->comment('subtotal item');
            $table->decimal('discount', 10)->nullable()->comment('discount per item');
            $table->decimal('discount_amount', 10)->nullable();
            $table->text('notes')->nullable();
            $table->boolean('fully_refunded')->default(false);
            $table->timestamp('cancelled_on')->nullable();
            $table->boolean('status')->default(false)->comment('0: confirmation, 1: request token, 2: waiting list, 3: processing, 4: done, 5 : Cancelled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounting_invoice_items');
    }
};
