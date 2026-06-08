<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Kabupaten;
use App\Models\PusatDistribusi;
use App\Models\Desa;
use App\Models\Rute;
use App\Models\MasterBantuan;
use App\Models\AkunPemerintah;
use App\Models\ArmadaKendaraan;
use App\Models\DemandKebutuhanDesa;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        DB::statement('PRAGMA foreign_keys = OFF;'); 
        DB::table('akun_pemerintah')->truncate(); DB::table('rute')->truncate(); DB::table('demand_kebutuhan_desa')->truncate();
        DB::table('stok_pusat_distribusi')->truncate(); DB::table('detail_manifest_barang')->truncate(); DB::table('manifest_pengiriman')->truncate();
        DB::table('armada_kendaraan')->truncate(); DB::table('master_bantuan')->truncate(); DB::table('pusat_distribusi')->truncate();
        DB::table('desa')->truncate(); DB::table('kabupaten')->truncate(); DB::table('log_kejadian')->truncate();
        DB::statement('PRAGMA foreign_keys = ON;'); 

        // 1. OTORISASI
        $kab = Kabupaten::create([
            'nama_kabupaten' => 'Kabupaten Sumedang (Sektor Regional)',
            'koordinat_pusat_lat' => -6.9200, 'koordinat_pusat_long' => 107.7700
        ]);

        // 2. MULTI-DEPOT: 3 GUDANG DISTRIBUSI (ID 1, 2, 3)
        $gudangIds = [1, 2, 3];
        PusatDistribusi::create(['id_pusat' => 1, 'id_kabupaten' => $kab->id_kabupaten, 'nama_pusat' => 'Gudang Utama Jatinangor', 'koordinat_lat' => -6.9210, 'koordinat_long' => 107.7710, 'kapasitas_maksimal_gudang' => 500000]);
        PusatDistribusi::create(['id_pusat' => 2, 'id_kabupaten' => $kab->id_kabupaten, 'nama_pusat' => 'Depot Logistik Tanjungsari', 'koordinat_lat' => -6.9000, 'koordinat_long' => 107.8000, 'kapasitas_maksimal_gudang' => 300000]);
        PusatDistribusi::create(['id_pusat' => 3, 'id_kabupaten' => $kab->id_kabupaten, 'nama_pusat' => 'Gudang Cadangan Cileles', 'koordinat_lat' => -6.9350, 'koordinat_long' => 107.7600, 'kapasitas_maksimal_gudang' => 250000]);

        // 3. GENERASI 15 TITIK DESA TERDAMPAK (ID 10 - 24 untuk menghindari bentrok Edge ID)
        $namaDesaList = ['Cibeusi', 'Hegarmanah', 'Cilayung', 'Cikeruh', 'Cipacing', 'Sayang', 'Jatiroke', 'Cileles', 'Sindangsari', 'Melatiwangi', 'Sukaratu', 'Mekargalih', 'Cimanggung', 'Sindangpakuon', 'Sawahdadap'];
        $desaIds = [];

        foreach ($namaDesaList as $index => $nama) {
            $id = $index + 10; 
            $desaIds[] = $id;
            $status = ['Gempa', 'Banjir', 'Longsor', 'Gempa'][array_rand([0,1,2,3])];
            if ($index > 11) $status = 'Aman'; 

            Desa::create([
                'id_desa' => $id, 'id_kabupaten' => $kab->id_kabupaten, 'nama_desa' => 'Desa ' . $nama,
                'koordinat_lat' => -6.9200 + (rand(-60, 60) / 1000), 'koordinat_long' => 107.7700 + (rand(-60, 60) / 1000),
                'populasi_total' => rand(1000, 5000), 'korban_selamat' => rand(800, 4800), 'korban_hilang' => rand(0, 50), 'korban_meninggal' => rand(0, 20), 'status_bencana' => $status
            ]);
        }

        // 4. TOPOLOGI RUTE (Semua Gudang terhubung ke jaringan + Jaringan Inter-Desa)
        foreach ($gudangIds as $idGudang) {
            // Sambungkan setiap gudang ke 5 desa acak untuk jangkar graf
            $desaJangkar = (array) array_rand(array_flip($desaIds), 5);
            foreach ($desaJangkar as $idDesa) {
                Rute::create(['id_asal' => $idGudang, 'id_tujuan' => $idDesa, 'jenis_jalan' => 'Aspal Utama', 'waktu_tempuh_jam' => rand(5, 15) / 10, 'biaya_tempuh' => rand(2, 5) * 10000, 'kapasitas_tonase_maksimal' => 20]);
                Rute::create(['id_asal' => $idDesa, 'id_tujuan' => $idGudang, 'jenis_jalan' => 'Aspal Utama', 'waktu_tempuh_jam' => rand(5, 15) / 10, 'biaya_tempuh' => rand(2, 5) * 10000, 'kapasitas_tonase_maksimal' => 20]);
            }
        }
        
        for ($i = 0; $i < 30; $i++) {
            $asal = $desaIds[array_rand($desaIds)]; $tujuan = $desaIds[array_rand($desaIds)];
            if ($asal != $tujuan) {
                Rute::create(['id_asal' => $asal, 'id_tujuan' => $tujuan, 'jenis_jalan' => 'Tanah/Alternatif', 'waktu_tempuh_jam' => rand(10, 30) / 10, 'biaya_tempuh' => rand(1, 3) * 10000, 'kapasitas_tonase_maksimal' => 8]);
                Rute::create(['id_asal' => $tujuan, 'id_tujuan' => $asal, 'jenis_jalan' => 'Tanah/Alternatif', 'waktu_tempuh_jam' => rand(10, 30) / 10, 'biaya_tempuh' => rand(1, 3) * 10000, 'kapasitas_tonase_maksimal' => 8]);
            }
        }

        // 5. INJEKSI MASTER BARANG & DISTRIBUSI STOK MULTI-DEPOT
        $barangData = [
            ['Beras Premium (5Kg)', 'Sembako', 5.0, 0.01], ['Air Mineral (Galon)', 'Sembako', 19.0, 0.05], ['Mie Instan (Karton)', 'Sembako', 3.0, 0.05],
            ['Paracetamol 500mg', 'Medis', 0.05, 0.0001], ['Kotak P3K Lengkap', 'Medis', 1.5, 0.01], ['Tabung Oksigen', 'Medis', 5.0, 0.02],
            ['Tenda Pengungsi', 'Peralatan', 25.0, 0.1], ['Genset 2000W', 'Peralatan', 40.0, 0.2], ['Selimut Tebal', 'Peralatan', 1.5, 0.01]
        ];

        $barangIds = [];
        foreach ($barangData as $index => $b) {
            $barang = MasterBantuan::create(['id_barang' => $index + 1, 'nama_barang' => $b[0], 'kategori' => $b[1], 'berat_kg' => $b[2], 'volume_m3' => $b[3]]);
            $barangIds[] = $barang->id_barang;
            
            // Suntik stok ke KETIGA Gudang
            foreach ($gudangIds as $gId) {
                DB::table('stok_pusat_distribusi')->insert(['id_pusat' => $gId, 'id_barang' => $barang->id_barang, 'total_kuantitas_tersedia' => rand(5000, 15000)]);
            }
        }

        // 6. INJEKSI ARMADA KE SETIAP GUDANG
        foreach ($gudangIds as $gId) {
            for ($i = 1; $i <= 3; $i++) ArmadaKendaraan::create(['id_pusat' => $gId, 'jenis_kendaraan' => "Truk Berat (G$gId-$i)", 'max_berat_kg' => 15000, 'max_volume_m3' => 40.0, 'status_beroperasi' => true]);
            for ($i = 1; $i <= 4; $i++) ArmadaKendaraan::create(['id_pusat' => $gId, 'jenis_kendaraan' => "Truk Medium 4x4 (G$gId-$i)", 'max_berat_kg' => 5000, 'max_volume_m3' => 15.0, 'status_beroperasi' => true]);
        }

        // 7. PRE-LOADED DEMAND
        $desaTerdampak = array_slice($desaIds, 0, 6); 
        $timestamp = now();
        foreach ($desaTerdampak as $idDesa) {
            $batchId = (string) Str::uuid();
            $barangDiminta = (array) array_rand(array_flip($barangIds), 4);
            $dataDemand = [];
            foreach ($barangDiminta as $idBarang) {
                $dataDemand[] = [
                    'kode_batch_demand' => $batchId, 'id_desa' => $idDesa, 'id_barang' => $idBarang,
                    'kuantitas_dibutuhkan' => rand(20, 150), 'label_urgensi_ai' => 'Tinggi', 'created_at' => $timestamp, 'updated_at' => $timestamp
                ];
            }
            DemandKebutuhanDesa::insert($dataDemand);
        }

        // 8. AKUN OTORISASI
        $roles = ['Admin_Daerah', 'Admin_Pusat', 'Tim_SAR', 'Koordinator'];
        $usernames = ['admin_daerah', 'admin_gudang_01', 'agen_sar_01', 'koordinator_alpha'];
        foreach ($roles as $key => $role) {
            AkunPemerintah::create(['id_kabupaten' => $kab->id_kabupaten, 'username' => $usernames[$key], 'password' => bcrypt('password123'), 'role_akses' => $role]);
        }
    }
}