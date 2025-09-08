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
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('ip_address', 45);
            $table->string('username', 100)->nullable();
            $table->string('password');
            $table->string('salt')->nullable();
            $table->string('email', 254);
            $table->string('activation_selector')->nullable()->unique('uc_activation_selector');
            $table->string('activation_code')->nullable();
            $table->string('forgotten_password_selector')->nullable()->unique('uc_forgotten_password_selector');
            $table->string('forgotten_password_code')->nullable();
            $table->unsignedInteger('forgotten_password_time')->nullable();
            $table->string('remember_selector')->nullable()->unique('uc_remember_selector');
            $table->string('remember_code')->nullable();
            $table->unsignedInteger('created_on');
            $table->unsignedInteger('last_login')->nullable();
            $table->boolean('active')->unsigned()->nullable();
            $table->string('first_name', 50)->nullable();
            $table->string('last_name', 50)->nullable();
            $table->string('company', 100)->nullable();
            $table->string('phone', 20)->nullable();
            $table->unsignedInteger('id_office')->nullable()->index('id_office');
            $table->string('name')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreign('id_office')->references('id')->on('offices')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
