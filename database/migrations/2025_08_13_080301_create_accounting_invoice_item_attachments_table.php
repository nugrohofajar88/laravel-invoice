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
        Schema::create('accounting_invoice_item_attachments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_invoice_item')->index('id_invoice_item');
            $table->string('original_name')->nullable();
            $table->string('encrypted_name')->nullable();
            $table->string('ext', 20)->nullable();
            $table->double('size')->nullable();
            $table->string('location', 200)->nullable();
            $table->boolean('deleted')->default(false);
            $table->dateTime('created_on')->nullable();
            $table->dateTime('deleted_on')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounting_invoice_item_attachments');
    }
};
