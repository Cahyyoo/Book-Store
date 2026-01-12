<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $list = Buku::all();
        return view('template.product_list', [
            'list' => $list
        ]);
    }

    public function single($id)
    {
        $buku = Buku::where('id_buku', $id)->get();
        return view('template.single-product', [
            'Buku' => $buku
        ]);
    }

    public function pesan($id)
    {
        $buku = Buku::where('id_buku', $id)->first();
        $pesan = Pesanan::where('id_buku', $id)->first();

        $jumlah = 1;

        $cart = Pesanan::where('id_buku', $id)->first();

        if ($cart == null) {
            Pesanan::create([
                'user_id' => Auth::user()->id,
                'id_buku' => $buku->id_buku,
                'judul' => $buku->judul,
                'foto' => $buku->foto,
                'noisbn' => $buku->noisbn,
                'penulis' => $buku->penulis,
                'penerbit' => $buku->penerbit,
                'tahun' => $buku->tahun,
                'harga_pokok' => $buku->harga_pokok,
                'harga_jual' => $buku->harga_jual,
                'diskon' => $buku->diskon,
                'jumlah' => $jumlah
            ]);
            return "<script>alert('Buku telah ditambahkan'); window.location.href = 'http://127.0.0.1:8000/cart' </script>";
        } else if ($cart->id_buku === $buku->id_buku) {
            Pesanan::where('id_buku', $id)->update([
                'jumlah' =>  $pesan->jumlah + $jumlah
            ]);
            return "<script>alert('Buku telah ditambahkan'); window.location.href = 'http://127.0.0.1:8000/cart' </script>";
        } else {
            return redirect('home');
        }
    }

    public function search(Request $request)
    {
        $list = Buku::where('judul', 'like', "%" . $request->search . "%")->get();
        return view('template.product_list', [
            'list' => $list
        ]);
    }
}
