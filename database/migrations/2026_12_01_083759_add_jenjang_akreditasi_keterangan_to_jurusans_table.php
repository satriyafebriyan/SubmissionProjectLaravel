<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Memperbesar ukuran kolom akreditasi
        DB::statement(
            "ALTER TABLE jurusans MODIFY akreditasi VARCHAR(20) NULL"
        );

        // Menambahkan kolom keterangan
        Schema::table('jurusans', function (Blueprint $table) {
            $table->text('keterangan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jurusans', function (Blueprint $table) {
            $table->dropColumn('keterangan');
        });
    }
};
