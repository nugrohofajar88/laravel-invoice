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
        Schema::create('customers', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_office')->default(0)->index('id_office');
            $table->unsignedInteger('id_sales')->default(0);
            $table->string('name', 100)->nullable();
            $table->string('name_contact', 100)->nullable();
            $table->string('address', 200)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('email', 100)->nullable();
            $table->boolean('deleted')->default(false);
            $table->timestamp('created_on')->useCurrentOnUpdate()->useCurrent();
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
        Schema::dropIfExists('customers');
    }
};
