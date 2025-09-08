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
        Schema::create('accounting_payments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_transaction')->index('id_transaction');
            $table->unsignedInteger('payment_method_id')->index('payment_method_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounting_payments');
    }
};
