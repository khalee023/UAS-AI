<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManifestPengiriman extends Model {
    protected $table = 'manifest_pengiriman';
    protected $primaryKey = 'id_manifest';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['id_manifest', 'id_rute', 'status_jalan', 'waktu_berangkat', 'waktu_tiba'];

    public function rute() { return $this->belongsTo(Rute::class, 'id_rute'); }
    public function detailBarang() { return $this->hasMany(DetailManifestBarang::class, 'id_manifest'); }
}