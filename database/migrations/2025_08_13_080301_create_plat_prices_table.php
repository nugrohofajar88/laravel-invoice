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
        Schema::create('plat_prices', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_office');
            $table->unsignedInteger('id_plat');
            $table->string('size', 20)->nullable();
            $table->double('price');
            $table->integer('discount');
            $table->integer('qty')->default(0);
            $table->boolean('deleted')->default(false);
            $table->timestamp('created_on')->dateTime();
            $table->unsignedInteger('created_by')->nullable();
            $table->dateTime('deleted_on')->nullable();
            $table->unsignedInteger('deleted_by')->nullable();
            $table->dateTime('updated_on')->nullable();
            $table->unsignedInteger('updated_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plat_prices');
    }
};
