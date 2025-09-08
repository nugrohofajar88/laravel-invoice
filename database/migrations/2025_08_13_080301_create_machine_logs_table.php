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
        Schema::create('machine_logs', function (Blueprint $table) {
            $table->string('invoice', 30);
            $table->integer('id_office');
            $table->string('no_mesin', 8);
            $table->string('token');
            $table->dateTime('penggunaan_start');
            $table->dateTime('penggunaan_end');
            $table->integer('token_time');
            $table->integer('sisa_time');
            $table->char('is_sync', 2)->default('0');
            $table->char('is_finish', 1)->default('0');
            $table->char('is_active', 2)->default('1');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('machine_logs');
    }
};
