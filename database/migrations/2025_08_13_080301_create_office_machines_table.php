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
        Schema::create('office_machines', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_office')->nullable()->index('id_office');
            $table->unsignedInteger('id_cutting_type')->nullable();
            $table->string('no_machine', 4)->nullable();
            $table->boolean('is_used')->default(false);
            $table->boolean('deleted')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('office_machines');
    }
};
