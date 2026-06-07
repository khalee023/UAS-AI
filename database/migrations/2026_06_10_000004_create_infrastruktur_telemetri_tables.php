<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('rute', function (Blueprint $table) {
            $table->id('id_rute');
            $table->unsignedBigInteger('id_asal'); // Cacat arsitektur: Tidak terikat FK secara spesifik.
            $table->unsignedBigInteger('id_tujuan'); // Cacat arsitektur: Tidak terikat FK secara spesifik.
            $table->enum('jenis_jalan', ['Aspal', 'Tanah', 'Udara']);
            $table->boolean('status_akses_terbuka')->default(true);
            $table->decimal('kapasitas_tonase_maksimal', 8, 2);
            $table->decimal('waktu_tempuh_jam', 5, 2);
            $table->decimal('biaya_tempuh', 15, 2);
            $table->timestamps();
        });

        Schema::create('manifest_pengiriman', function (Blueprint $table) {
            $table->uuid('id_manifest')->primary();
            $table->unsignedBigInteger('id_rute');
            $table->enum('status_jalan', ['Pending', 'In-Transit', 'Arrived']);
            $table->dateTime('waktu_berangkat')->nullable();
            $table->dateTime('waktu_tiba')->nullable();
            $table->timestamps();

            $table->foreign('id_rute')->references('id_rute')->on('rute')->onDelete('cascade');
        });

        Schema::create('detail_manifest_barang', function (Blueprint $table) {
            $table->id('id_detail');
            $table->uuid('id_manifest');
            $table->unsignedBigInteger('id_barang');
            $table->integer('kuantitas');
            $table->timestamps();

            $table->foreign('id_manifest')->references('id_manifest')->on('manifest_pengiriman')->onDelete('cascade');
            $table->foreign('id_barang')->references('id_barang')->on('master_bantuan')->onDelete('cascade');
        });

        Schema::create('log_kejadian', function (Blueprint $table) {
            $table->id('id_log');
            $table->dateTime('waktu_kejadian');
            $table->text('deskripsi_log');
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('log_kejadian');
        Schema::dropIfExists('detail_manifest_barang');
        Schema::dropIfExists('manifest_pengiriman');
        Schema::dropIfExists('rute');
    }
};