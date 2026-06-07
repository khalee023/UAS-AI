<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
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
            $table->enum('role_akses', ['Admin_Daerah', 'Admin_Pusat', 'Tim_SAR', 'Koordinator']);
            $table->timestamps();

            $table->foreign('id_kabupaten')->references('id_kabupaten')->on('kabupaten')->onDelete('cascade');
        });
    }

    public function down() {
        Schema::dropIfExists('akun_pemerintah');
        Schema::dropIfExists('kabupaten');
    }
};