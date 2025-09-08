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
        Schema::table('accounting_invoice_item_attachments', function (Blueprint $table) {
            $table->foreign(['id_invoice_item'], 'accounting_invoice_item_attachments_ibfk_1')->references(['id'])->on('accounting_invoice_items')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounting_invoice_item_attachments', function (Blueprint $table) {
            $table->dropForeign('accounting_invoice_item_attachments_ibfk_1');
        });
    }
};
