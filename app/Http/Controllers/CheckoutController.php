<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\DetPenjualan;
use App\Models\Buku;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\PDF;
use Illuminate\Support\Carbon;

class CheckoutController extends Controller
{
    public function index(Request $request, $id)
    {
        $date = date('Y-m-d');
        $buku = Buku::where('id_buku', $id)->first();
        $data = Penjualan::orderBy('id_penjualan', 'desc')->first();

        Penjualan::create([
            'id_kasir' => Auth::user()->id,
            'tanggal' => $date
        ]);

        DetPenjualan::create([
            'id_penjualan' => $data->id_penjualan,
            'id_buku' => $id,
            'jumlah' => $request->jumlah
        ]);

        if ($request->jumlah > $buku->stok) {
            return "<script>alert('Stok buku tidak tersedia'); window.location.href = 'http://127.0.0.1:8000/product-single/$id' </script>";
        } else {
            Buku::where('id_buku', $id)->update([
                'stok' => $buku->stok - $request->jumlah
            ]);
            return redirect('/checkout-single/' . $id);
        }
    }

    public function checkout_single($id)
    {
        $buku = Buku::where('id_buku', $id)->first();
        $detpenjualan = DetPenjualan::orderBy('id_detpenjualan', 'desc')->first();

        return view('template.checkout_single', ['buku' => $buku, 'detpenjualan' => $detpenjualan]);
    }

    public function checkout_single_dua()
    {
        $detpenjualan = DetPenjualan::orderBy('id_detpenjualan', 'desc')->first();
        $buku = Buku::where('id_buku', $detpenjualan->id_buku)->first();

        return view('template.confirmation-single', ['buku' => $buku, 'detpenjualan' => $detpenjualan]);
    }

    public function confirm_single()
    {
        $detpenjualan = DetPenjualan::orderBy('id_detpenjualan', 'desc')->first();
        $buku = Buku::where('id_buku', $detpenjualan->id_buku)->first();

        $cart = PDF::loadview('template.cart_single_pdf', [
            'buku' => $buku,
            'detpenjualan' => $detpenjualan
        ]);
        // return $cart->download('laporan-cart.pdf');
        return $cart->stream();
    }

    public function checkout()
    {
        $pesanan = Pesanan::all();
        $total = Pesanan::get();

        $nilai = [];
        foreach ($total as $tot) {
            $nilai[] = ($tot->harga_jual - $tot->harga_jual * $tot->diskon / 100) * $tot->jumlah;
        }

        $akhir = array_sum($nilai);

        return view('template.checkout', [
            'pesanan' => $pesanan,
            'harga' => $akhir
        ]);
    }

    public function checkout_dua()
    {
        date_default_timezone_set('Asia/Jakarta');
        $date = date('Y-m-d');
        $sekarang = date('Y-m-d H:i:s');
        $pesanan = Pesanan::get();
        $pes = [];
        $book = [];
        foreach ($pesanan as $key => $pesan) {
            $buku = Buku::where('id_buku', $pesan->id_buku)->get();
            $pes[] = $pesan;
            foreach ($buku as $buk) {
                $book[] = $buk;
            }
        }

        for ($i = 0; $i < count($pes); $i++) {
            $datas = new Penjualan();
            $datas->id_kasir = Auth::user()->id;
            $datas->tanggal = $date;
            $datas->save();
        }
        $data = Penjualan::where('created_at', $sekarang)->get();

        $pesanan = Pesanan::all();
        $total = Pesanan::get();

        $nilai = [];
        foreach ($total as $tot) {
            $nilai[] = ($tot->harga_jual - $tot->harga_jual * $tot->diskon / 100) * $tot->jumlah;
        }

        $akhir = array_sum($nilai);

        foreach ($data as $key => $data) {
            DetPenjualan::create([
                'id_penjualan' => $data->id_penjualan,
                'id_buku' => $pes[$key]['id_buku'],
                'jumlah' => $pes[$key]['jumlah']
            ]);

            Buku::where('id_buku', $book[$key]['id_buku'])->update([
                'stok' => $book[$key]['stok'] - $pes[$key]['jumlah']
            ]);
        }

        return view('template.confirmation', [
            'pesanan' => $pesanan,
            'harga' => $akhir
        ]);
    }

    public function confirm_all()
    {
        $pesanan = Pesanan::all();
        $total = Pesanan::get();

        $nilai = [];
        foreach ($total as $tot) {
            $nilai[] = ($tot->harga_jual - $tot->harga_jual * $tot->diskon / 100) * $tot->jumlah;;
        }

        $akhir = array_sum($nilai);

        $cart = PDF::loadview('template.cart_pdf', [
            'pesanan' => $pesanan,
            'harga' => $akhir
        ]);
        // return $cart->download('laporan-cart.pdf');
        return $cart->stream();
    }
}
