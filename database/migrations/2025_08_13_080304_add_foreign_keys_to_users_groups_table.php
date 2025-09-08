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
        Schema::table('users_groups', function (Blueprint $table) {
            $table->foreign(['group_id'], 'fk_users_groups_groups1')->references(['id'])->on('groups')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['user_id'], 'fk_users_groups_users1')->references(['id'])->on('users')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users_groups', function (Blueprint $table) {
            $table->dropForeign('fk_users_groups_groups1');
            $table->dropForeign('fk_users_groups_users1');
        });
    }
};
