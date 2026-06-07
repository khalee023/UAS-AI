<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterBantuan extends Model {
    protected $table = 'master_bantuan';
    protected $primaryKey = 'id_barang';
    protected $fillable = ['nama_barang', 'kategori', 'berat_kg', 'volume_m3'];
}