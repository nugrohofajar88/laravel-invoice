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
        Schema::create('office_format_files', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_office')->index('id_office');
            $table->string('prefix', 10)->nullable();
            $table->integer('no_file')->nullable();
            $table->integer('month_file')->nullable();
            $table->integer('year_file')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('office_format_files');
    }
};
