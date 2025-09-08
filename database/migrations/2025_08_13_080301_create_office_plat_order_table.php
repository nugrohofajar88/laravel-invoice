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
        Schema::create('office_plat_order', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_office')->nullable()->index('id_office');
            $table->timestamp('transacted_on')->dateTime();
            $table->integer('id_plat')->nullable();
            $table->string('size', 20)->nullable();
            $table->decimal('price_purchase', 10, 0)->nullable();
            $table->decimal('price_sale', 10, 0)->nullable();
            $table->integer('qty')->nullable();
            $table->unsignedInteger('handle_by_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('office_plat_order');
    }
};
