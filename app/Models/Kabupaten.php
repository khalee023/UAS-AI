<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Kabupaten extends Model {
    protected $table = 'kabupaten';
    protected $primaryKey = 'id_kabupaten';
    protected $fillable = ['nama_kabupaten', 'koordinat_pusat_lat', 'koordinat_pusat_long'];
}