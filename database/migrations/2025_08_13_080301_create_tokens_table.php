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
        Schema::create('tokens', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_office')->nullable()->index('id_office');
            $table->unsignedInteger('id_invoice')->nullable();
            $table->unsignedInteger('id_machine')->nullable();
            $table->string('invoice_number', 20)->nullable();
            $table->string('no_machine', 4)->nullable();
            $table->tinyInteger('token_order')->nullable();
            $table->integer('minutes')->nullable();
            $table->string('token')->nullable();
            $table->timestamp('created_on')->dateTime();
            $table->unsignedInteger('created_by')->nullable();
            $table->dateTime('modified_on')->nullable();
            $table->unsignedInteger('modified_by')->nullable();
            $table->dateTime('generated_on')->nullable();
            $table->unsignedInteger('generated_by')->nullable();
            $table->string('plaintext', 21)->nullable();
            $table->string('key_token', 21)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tokens');
    }
};
