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
        Schema::create('sales', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nik', 30)->nullable();
            $table->string('name', 100)->nullable();
            $table->string('address', 200)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('email', 100)->nullable();
            $table->unsignedInteger('id_office')->nullable()->index('id_office');
            $table->integer('sort')->default(1);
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
        Schema::dropIfExists('sales');
    }
};
