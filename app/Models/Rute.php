<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Rute extends Model {
    protected $table = 'rute';
    protected $primaryKey = 'id_rute';
    protected $fillable = ['id_asal', 'id_tujuan', 'jenis_jalan', 'status_akses_terbuka', 'waktu_tempuh_jam', 'biaya_tempuh', 'kapasitas_tonase_maksimal'];
}