<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        // 1. Transaksi Demand (Multi-item Support)
        Schema::create('demand_kebutuhan_desa', function (Blueprint $table) {
            $table->id('id_demand');
            $table->string('kode_batch_demand')->comment('Untuk grouping multi-item dari 1 form');
            $table->unsignedBigInteger('id_desa');
            $table->unsignedBigInteger('id_barang');
            $table->integer('kuantitas_dibutuhkan');
            $table->string('label_urgensi_ai')->default('Pending');
            $table->timestamps();
            $table->foreign('id_desa')->references('id_desa')->on('desa')->onDelete('cascade');
            $table->foreign('id_barang')->references('id_barang')->on('master_bantuan')->onDelete('cascade');
        });

        // 2. Transaksi Manifest & Routing
        Schema::create('manifest_pengiriman', function (Blueprint $table) {
            $table->uuid('id_manifest')->primary();
            $table->unsignedBigInteger('id_kendaraan');
            $table->json('itinerary_jalur');
            $table->enum('status_jalan', ['Draft', 'In-Transit', 'Delivered', 'Failed'])->default('Draft');
            $table->dateTime('waktu_berangkat')->nullable();
            $table->dateTime('waktu_tiba')->nullable();
            $table->timestamps();
            $table->foreign('id_kendaraan')->references('id_kendaraan')->on('armada_kendaraan')->onDelete('cascade');
        });

        Schema::create('detail_manifest_barang', function (Blueprint $table) {
            $table->id();
            $table->uuid('id_manifest');
            $table->unsignedBigInteger('id_barang');
            $table->integer('kuantitas');
            $table->timestamps();
            $table->foreign('id_manifest')->references('id_manifest')->on('manifest_pengiriman')->onDelete('cascade');
            $table->foreign('id_barang')->references('id_barang')->on('master_bantuan')->onDelete('cascade');
        });

        // 3. Telemetri
        Schema::create('log_kejadian', function (Blueprint $table) {
            $table->id('id_log');
            $table->string('kategori_event');
            $table->text('deskripsi_log');
            $table->dateTime('waktu_kejadian');
        });
    }

    public function down() { /* Drop logic diabaikan untuk efisiensi */ }
};