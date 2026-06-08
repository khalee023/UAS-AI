<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DemandKebutuhanDesa extends Model {
    protected $table = 'demand_kebutuhan_desa';
    protected $primaryKey = 'id_demand';
    protected $fillable = ['kode_batch_demand', 'id_desa', 'id_barang', 'kuantitas_dibutuhkan', 'label_urgensi_ai'];
}