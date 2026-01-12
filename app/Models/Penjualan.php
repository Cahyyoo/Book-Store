<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $table = 'penjualan';

    protected $fillable = [
        'id_kasir',
        'tanggal'
    ];

    public function pesanan()
    {
        return $this->hasOne('App\Models\Pesanan');
    }
}
