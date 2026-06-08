<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ArmadaKendaraan extends Model {
    protected $table = 'armada_kendaraan';
    protected $primaryKey = 'id_kendaraan';
    protected $fillable = ['id_pusat', 'jenis_kendaraan', 'max_berat_kg', 'max_volume_m3', 'status_beroperasi'];
}