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
        Schema::table('accounting_payments', function (Blueprint $table) {
            $table->foreign(['id_transaction'], 'accounting_payments_ibfk_1')->references(['id'])->on('transactions')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['payment_method_id'], 'accounting_payments_ibfk_2')->references(['id'])->on('payment_methods')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounting_payments', function (Blueprint $table) {
            $table->dropForeign('accounting_payments_ibfk_1');
            $table->dropForeign('accounting_payments_ibfk_2');
        });
    }
};
