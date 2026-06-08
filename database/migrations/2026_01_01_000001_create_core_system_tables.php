<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        // 1. Otorisasi & Wilayah
        Schema::create('kabupaten', function (Blueprint $table) {
            $table->id('id_kabupaten');
            $table->string('nama_kabupaten');
            $table->decimal('koordinat_pusat_lat', 10, 8);
            $table->decimal('koordinat_pusat_long', 11, 8);
            $table->timestamps();
        });

        Schema::create('akun_pemerintah', function (Blueprint $table) {
            $table->id('id_akun');
            $table->unsignedBigInteger('id_kabupaten');
            $table->string('username')->unique();
            $table->string('password');
            $table->enum('role_akses', ['Koordinator', 'Admin_Daerah', 'Admin_Pusat', 'Tim_SAR']);
            $table->rememberToken();
            $table->timestamps();
            $table->foreign('id_kabupaten')->references('id_kabupaten')->on('kabupaten')->onDelete('cascade');
        });

        // 2. Topologi Node (Gudang & Desa)
        Schema::create('pusat_distribusi', function (Blueprint $table) {
            $table->id('id_pusat');
            $table->unsignedBigInteger('id_kabupaten');
            $table->string('nama_pusat');
            $table->decimal('koordinat_lat', 10, 8);
            $table->decimal('koordinat_long', 11, 8);
            $table->integer('kapasitas_maksimal_gudang');
            $table->timestamps();
            $table->foreign('id_kabupaten')->references('id_kabupaten')->on('kabupaten')->onDelete('cascade');
        });

        Schema::create('desa', function (Blueprint $table) {
            $table->id('id_desa');
            $table->unsignedBigInteger('id_kabupaten');
            $table->string('nama_desa');
            $table->decimal('koordinat_lat', 10, 8);
            $table->decimal('koordinat_long', 11, 8);
            $table->integer('populasi_total');
            $table->integer('korban_selamat')->default(0);
            $table->integer('korban_hilang')->default(0);
            $table->integer('korban_meninggal')->default(0);
            $table->enum('status_bencana', ['Banjir', 'Longsor', 'Gempa', 'Aman']);
            $table->timestamps();
            $table->foreign('id_kabupaten')->references('id_kabupaten')->on('kabupaten')->onDelete('cascade');
        });

        // 3. Topologi Edge (Jalan)
        Schema::create('rute', function (Blueprint $table) {
            $table->id('id_rute');
            $table->unsignedBigInteger('id_asal');
            $table->unsignedBigInteger('id_tujuan');
            $table->string('jenis_jalan');
            $table->boolean('status_akses_terbuka')->default(true);
            $table->decimal('waktu_tempuh_jam', 5, 2);
            $table->decimal('biaya_tempuh', 15, 2);
            $table->decimal('kapasitas_tonase_maksimal', 8, 2);
            $table->timestamps();
        });

        // 4. Logistik & Armada
        Schema::create('master_bantuan', function (Blueprint $table) {
            $table->id('id_barang');
            $table->string('nama_barang');
            $table->string('kategori');
            $table->decimal('berat_kg', 8, 2);
            $table->decimal('volume_m3', 8, 2);
            $table->timestamps();
        });

        Schema::create('armada_kendaraan', function (Blueprint $table) {
            $table->id('id_kendaraan');
            $table->unsignedBigInteger('id_pusat');
            $table->string('jenis_kendaraan');
            $table->decimal('max_berat_kg', 10, 2);
            $table->decimal('max_volume_m3', 10, 2);
            $table->boolean('status_beroperasi')->default(true);
            $table->timestamps();
            $table->foreign('id_pusat')->references('id_pusat')->on('pusat_distribusi')->onDelete('cascade');
        });

        Schema::create('stok_pusat_distribusi', function (Blueprint $table) {
            $table->id('id_stok');
            $table->unsignedBigInteger('id_pusat');
            $table->unsignedBigInteger('id_barang');
            $table->integer('total_kuantitas_tersedia');
            $table->timestamps();
            $table->foreign('id_pusat')->references('id_pusat')->on('pusat_distribusi')->onDelete('cascade');
            $table->foreign('id_barang')->references('id_barang')->on('master_bantuan')->onDelete('cascade');
        });
    }

    public function down() { /* Drop logic diabaikan untuk efisiensi */ }
};