<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kabupaten extends Model {
    protected $table = 'kabupaten';
    protected $primaryKey = 'id_kabupaten';
    protected $fillable = ['nama_kabupaten', 'koordinat_pusat_lat', 'koordinat_pusat_long'];

    public function akun() {
        return $this->hasMany(AkunPemerintah::class, 'id_kabupaten');
    }
    public function desa() {
        return $this->hasMany(Desa::class, 'id_kabupaten');
    }
    public function pusatDistribusi() {
        return $this->hasMany(PusatDistribusi::class, 'id_kabupaten');
    }
}