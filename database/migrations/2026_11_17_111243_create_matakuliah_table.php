<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('matakuliah')) {
            Schema::create('matakuliah', function (Blueprint $table) {
                $table->id();
                $table->string('kode_matakuliah', 20)->unique();
                $table->string('nama_matakuliah', 100);
                $table->integer('sks');
                $table->timestamps();
            });

            return;
        }

        if (! Schema::hasIndex('matakuliah', 'matakuliah_kode_matakuliah_unique')) {
            Schema::table('matakuliah', function (Blueprint $table) {
                $table->unique('kode_matakuliah');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('matakuliah');
    }
};
