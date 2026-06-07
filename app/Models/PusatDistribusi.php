<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PusatDistribusi extends Model {
    protected $table = 'pusat_distribusi';
    protected $primaryKey = 'id_pusat';
    protected $fillable = ['id_kabupaten', 'nama_pusat', 'koordinat_lat', 'koordinat_long', 'kapasitas_maksimal_gudang'];

    public function kabupaten() {
        return $this->belongsTo(Kabupaten::class, 'id_kabupaten');
    }
    public function stok() {
        return $this->hasMany(StokPusatDistribusi::class, 'id_pusat');
    }
}