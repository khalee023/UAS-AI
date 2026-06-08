<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PusatDistribusi extends Model {
    protected $table = 'pusat_distribusi';
    protected $primaryKey = 'id_pusat';
    protected $fillable = ['id_kabupaten', 'nama_pusat', 'koordinat_lat', 'koordinat_long', 'kapasitas_maksimal_gudang'];
}