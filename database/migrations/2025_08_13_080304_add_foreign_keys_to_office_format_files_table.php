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
        Schema::table('office_format_files', function (Blueprint $table) {
            $table->foreign(['id_office'], 'office_format_files_ibfk_1')->references(['id'])->on('offices')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('office_format_files', function (Blueprint $table) {
            $table->dropForeign('office_format_files_ibfk_1');
        });
    }
};
