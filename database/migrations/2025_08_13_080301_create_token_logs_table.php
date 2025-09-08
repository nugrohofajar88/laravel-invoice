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
        Schema::create('token_logs', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_token')->nullable();
            $table->unsignedInteger('id_machine')->nullable();
            $table->string('no_machine', 4)->nullable();
            $table->tinyInteger('token_order')->nullable();
            $table->integer('minutes')->nullable();
            $table->string('token')->nullable();
            $table->timestamp('created_on')->dateTime();
            $table->unsignedInteger('created_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('token_logs');
    }
};
