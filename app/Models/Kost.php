<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kost extends Model
{
    protected $fillable = [
        'user_id',
        'nama_kost',
        'alamat',
        'deskripsi',
        'harga',
        'total_kamar',
        'kamar_terisi',
        'jenis_kost',
        'thumbnail',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fasilitas()
    {
        return $this->belongsToMany(fasilitas::class, 'fasilitas_kost');
    }
}
