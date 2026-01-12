<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';
    // protected $primaryKey = ['id_buku'];
    protected $fillable = [
        'judul',
        'noisbn',
        'foto',
        'penulis',
        'penerbit',
        'tahun',
        'stok',
        'harga_pokok',
        'harga_jual',
        'diskon'
    ];

    public $timestamps = false;
}
