<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetPenjualan extends Model
{
    use HasFactory;

    protected $table = 'det_penjualan';

    protected $fillable = [
        'id_buku',
        'id_penjualan',
        'jumlah'
    ];
}
