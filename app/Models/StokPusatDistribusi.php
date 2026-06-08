<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StokPusatDistribusi extends Model {
    protected $table = 'stok_pusat_distribusi';
    protected $primaryKey = 'id_stok';
    protected $fillable = ['id_pusat', 'id_barang', 'total_kuantitas_tersedia'];
}