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
        Schema::create('service_prices', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_plat');
            $table->unsignedInteger('id_cutting_type')->nullable();
            $table->string('size', 30)->nullable();
            $table->double('easy')->nullable();
            $table->double('medium')->nullable();
            $table->double('difficult')->nullable();
            $table->double('per_minute')->nullable();
            $table->integer('discount')->nullable();
            $table->boolean('deleted')->default(false);
            $table->timestamp('created_on')->dateTime();
            $table->unsignedInteger('created_by')->nullable();
            $table->dateTime('deleted_on')->nullable();
            $table->unsignedInteger('deleted_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_prices');
    }
};
