<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kabupaten;
use App\Models\Desa;
use App\Models\PusatDistribusi;
use App\Models\Rute;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Setup Kabupaten
        $kab = \App\Models\Kabupaten::create([
            'nama_kabupaten' => 'Kabupaten Alpha',
            'koordinat_pusat_lat' => -6.2000,
            'koordinat_pusat_long' => 106.8166
        ]);

        // 2. Setup Node (Gudang -> PAKSA ID = 1)
        \App\Models\PusatDistribusi::create([
            'id_pusat' => 1,
            'id_kabupaten' => $kab->id_kabupaten,
            'nama_pusat' => 'Gudang Utama Alpha',
            'koordinat_lat' => -6.2010,
            'koordinat_long' => 106.8170,
            'kapasitas_maksimal_gudang' => 10000
        ]);

        // 3. Setup Node (Desa -> PAKSA ID = 2 dan 3 agar tidak bentrok dengan Gudang)
        \App\Models\Desa::create([
            'id_desa' => 2,
            'id_kabupaten' => $kab->id_kabupaten, 'nama_desa' => 'Desa A', 'koordinat_lat' => -6.2050, 'koordinat_long' => 106.8200,
            'populasi_total' => 500, 'status_bencana' => 'Gempa'
        ]);

        \App\Models\Desa::create([
            'id_desa' => 3,
            'id_kabupaten' => $kab->id_kabupaten, 'nama_desa' => 'Desa B', 'koordinat_lat' => -6.2100, 'koordinat_long' => 106.8300,
            'populasi_total' => 800, 'status_bencana' => 'Gempa'
        ]);

        // 4. Setup Topologi Rute dengan ID yang sudah pasti unik
        \App\Models\Rute::create(['id_asal' => 1, 'id_tujuan' => 2, 'jenis_jalan' => 'Aspal', 'waktu_tempuh_jam' => 2, 'biaya_tempuh' => 50000, 'kapasitas_tonase_maksimal' => 5]);
        \App\Models\Rute::create(['id_asal' => 2, 'id_tujuan' => 3, 'jenis_jalan' => 'Tanah', 'waktu_tempuh_jam' => 1.5, 'biaya_tempuh' => 25000, 'kapasitas_tonase_maksimal' => 2]);
        \App\Models\Rute::create(['id_asal' => 1, 'id_tujuan' => 3, 'jenis_jalan' => 'Aspal', 'waktu_tempuh_jam' => 5, 'biaya_tempuh' => 100000, 'kapasitas_tonase_maksimal' => 8]);
        
        
        \App\Models\MasterBantuan::create([
            'id_barang' => 1, 'nama_barang' => 'Paket Obat & Perban', 'kategori' => 'Medis', 'berat_kg' => 2.5, 'volume_m3' => 0.1
        ]);
        \App\Models\MasterBantuan::create([
            'id_barang' => 2, 'nama_barang' => 'Beras & Makanan Instan', 'kategori' => 'Sembako', 'berat_kg' => 10.0, 'volume_m3' => 0.5
        ]);
        \App\Models\MasterBantuan::create([
            'id_barang' => 3, 'nama_barang' => 'Tenda & Selimut', 'kategori' => 'Peralatan', 'berat_kg' => 15.0, 'volume_m3' => 1.2
        ]);

        // 5. Injeksi Akun Pemerintah untuk Testing
        \App\Models\AkunPemerintah::create([
            'id_kabupaten' => $kab->id_kabupaten,
            'username' => 'koordinator_alpha',
            'password' => bcrypt('password123'), // Wajib di-hash
            'role_akses' => 'Koordinator'
        ]);

        \App\Models\AkunPemerintah::create([
            'id_kabupaten' => $kab->id_kabupaten,
            'username' => 'admin_daerah',
            'password' => bcrypt('password123'),
            'role_akses' => 'Admin_Daerah'
        ]);
    }
}