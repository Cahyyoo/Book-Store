<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';

    protected $fillable = [
        'id_buku',
        'judul',
        'user_id',
        'noisbn',
        'penulis',
        'foto',
        'penerbit',
        'tahun',
        'stok',
        'harga_pokok',
        'harga_jual',
        'diskon',
        'jumlah'
    ];

    public function penjualan()
    {
        return $this->belongsTo('App\Models\Penjualan');
    }
}
