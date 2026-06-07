<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandKebutuhanDesa extends Model {
    protected $table = 'demand_kebutuhan_desa';
    protected $primaryKey = 'id_demand';
    protected $fillable = ['id_desa', 'id_barang', 'total_kuantitas_dibutuhkan', 'tingkat_urgensi', 'batas_waktu_pemenuhan'];

    public function desa() { return $this->belongsTo(Desa::class, 'id_desa'); }
    public function barang() { return $this->belongsTo(MasterBantuan::class, 'id_barang'); }
}