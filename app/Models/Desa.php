<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Desa extends Model {
    protected $table = 'desa';
    protected $primaryKey = 'id_desa';
    protected $fillable = ['id_kabupaten', 'nama_desa', 'koordinat_lat', 'koordinat_long', 'populasi_total', 'korban_selamat', 'korban_hilang', 'korban_meninggal', 'status_bencana'];
}