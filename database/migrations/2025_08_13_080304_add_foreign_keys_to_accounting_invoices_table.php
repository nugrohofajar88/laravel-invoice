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
        Schema::table('accounting_invoices', function (Blueprint $table) {
            $table->foreign(['id_transaction'], 'accounting_invoices_ibfk_1')->references(['id'])->on('transactions')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounting_invoices', function (Blueprint $table) {
            $table->dropForeign('accounting_invoices_ibfk_1');
        });
    }
};
