<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManifestPengiriman extends Model
{
    protected $table = 'manifest_pengiriman';
    protected $primaryKey = 'id_manifest';
    public $incrementing = false; 
    protected $keyType = 'string'; // UUID
    protected $fillable = ['id_manifest', 'id_kendaraan', 'itinerary_jalur', 'status_jalan', 'waktu_berangkat', 'waktu_tiba'];
    protected $casts = ['itinerary_jalur' => 'array'];

    // TAMBAHKAN RELASI INI
    public function kendaraan()
    {
        return $this->belongsTo(ArmadaKendaraan::class, 'id_kendaraan', 'id_kendaraan');
    }
}