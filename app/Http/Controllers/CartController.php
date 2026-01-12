<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\PDF;

class CartController extends Controller
{
    public function index()
    {
        $id = Auth::user()->id;
        $pesanan = Pesanan::where('user_id', $id)->get();
        $total = Pesanan::where('user_id', $id)->get();

        $nilai = [];
        foreach ($total as $tot) {
            $nilai[] = ($tot->harga_jual - $tot->harga_jual * $tot->diskon / 100) * $tot->jumlah;
        }
        $akhir = array_sum($nilai);


        return view('template.cart', [
            'pesan' => $pesanan,
            'total' => $akhir
        ]);
    }

    public function hapus($id)
    {
        Pesanan::where('id_buku', $id)->delete();

        return redirect()->intended('cart');
    }
}
