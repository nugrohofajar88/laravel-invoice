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
        Schema::create('transactions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_office')->index('id_office');
            $table->unsignedInteger('id_customer')->nullable()->index('id_customer');
            $table->boolean('transaction_type')->default(true)->comment('1:purchasing, 2:payment');
            $table->timestamp('transacted_on')->dateTime();
            $table->unsignedInteger('handle_by_id')->nullable();
            $table->dateTime('cancelled_on')->nullable();
            $table->boolean('posted')->default(true);
            $table->text('notes')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
