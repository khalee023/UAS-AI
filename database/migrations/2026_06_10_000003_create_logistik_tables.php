<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('master_bantuan', function (Blueprint $table) {
            $table->id('id_barang');
            $table->string('nama_barang');
            $table->enum('kategori', ['Medis', 'Sembako', 'Peralatan']);
            $table->decimal('berat_kg', 8, 2);
            $table->decimal('volume_m3', 8, 2);
            $table->timestamps();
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

        Schema::create('demand_kebutuhan_desa', function (Blueprint $table) {
            $table->id('id_demand');
            $table->unsignedBigInteger('id_desa');
            $table->unsignedBigInteger('id_barang');
            $table->integer('total_kuantitas_dibutuhkan');
            $table->enum('tingkat_urgensi', ['Rendah', 'Sedang', 'Tinggi']);
            $table->dateTime('batas_waktu_pemenuhan');
            $table->timestamps();

            $table->foreign('id_desa')->references('id_desa')->on('desa')->onDelete('cascade');
            $table->foreign('id_barang')->references('id_barang')->on('master_bantuan')->onDelete('cascade');
        });
    }

    public function down() {
        Schema::dropIfExists('demand_kebutuhan_desa');
        Schema::dropIfExists('stok_pusat_distribusi');
        Schema::dropIfExists('master_bantuan');
    }
};