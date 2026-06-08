<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class LogKejadian extends Model {
    protected $table = 'log_kejadian';
    protected $primaryKey = 'id_log';
    public $timestamps = false; // Hanya menggunakan waktu_kejadian
    protected $fillable = ['kategori_event', 'deskripsi_log', 'waktu_kejadian'];
}