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
        Schema::table('accounting_invoice_items', function (Blueprint $table) {
            $table->foreign(['id_invoice'], 'accounting_invoice_items_ibfk_1')->references(['id'])->on('accounting_invoices')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounting_invoice_items', function (Blueprint $table) {
            $table->dropForeign('accounting_invoice_items_ibfk_1');
        });
    }
};
