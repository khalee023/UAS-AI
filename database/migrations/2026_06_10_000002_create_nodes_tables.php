<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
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
    }

    public function down() {
        Schema::dropIfExists('pusat_distribusi');
        Schema::dropIfExists('desa');
    }
};