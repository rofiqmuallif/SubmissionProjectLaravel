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
        Schema::table('jurusans', function (Blueprint $table) {
            $table->enum('jenjang', ['S1', 'S2', 'S3'])
                ->nullable()
                ->after('nama');
            $table->string('akreditasi', 30)
                ->nullable()
                ->change();
            $table->text('keterangan')
                ->nullable()
                ->after('akreditasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jurusans', function (Blueprint $table) {
            $table->dropColumn(['jenjang', 'keterangan']);
        });
    }
};
