<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DetailManifestBarang extends Model {
    protected $table = 'detail_manifest_barang';
    protected $fillable = ['id_manifest', 'id_barang', 'kuantitas'];
}