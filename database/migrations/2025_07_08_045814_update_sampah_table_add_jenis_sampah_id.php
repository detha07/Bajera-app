<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateSampahTableAddJenisSampahId extends Migration
{
    public function up()
    {
        Schema::table('sampah', function (Blueprint $table) {
            // Hapus kolom lama jika ada
            if (Schema::hasColumn('sampah', 'jenis_sampah')) {
                $table->dropColumn('jenis_sampah');
            }

            // Tambahkan foreign key baru
            $table->unsignedBigInteger('jenis_sampah_id')->after('nama_sampah');
            $table->foreign('jenis_sampah_id')->references('id')->on('jenis_sampah')->onDelete('restrict');
        });
    }

    public function down()
    {
        Schema::table('sampah', function (Blueprint $table) {
            $table->dropForeign(['jenis_sampah_id']);
            $table->dropColumn('jenis_sampah_id');

            $table->string('jenis_sampah')->nullable();
        });
    }
}

