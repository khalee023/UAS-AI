<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class AkunPemerintah extends Authenticatable {
    protected $table = 'akun_pemerintah';
    protected $primaryKey = 'id_akun';
    protected $fillable = ['id_kabupaten', 'username', 'password', 'role_akses'];
    protected $hidden = ['password'];

    public function kabupaten() {
        return $this->belongsTo(Kabupaten::class, 'id_kabupaten');
    }
}