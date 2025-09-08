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
        Schema::create('service_discounts', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_office')->nullable();
            $table->unsignedInteger('id_service_price')->nullable();
            $table->boolean('discount_type')->nullable();
            $table->integer('discount_amount')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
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
        Schema::dropIfExists('service_discounts');
    }
};
