<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use Symfony\Component\HttpFoundation\RequestStack;

class AdminController extends Controller
{
    public function index()
    {
        $buku = Buku::all();
        return view('admin.home', ['buku' => $buku]);
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'judul' => 'required',
            'noisbn' => 'required',
            'foto' => 'image|file|max:99999',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required',
            'stok' => 'required',
            'harga_pokok' => 'required',
            'harga_jual' => 'required',
            'diskon' => 'required',
        ]);

        $validatedData['foto'] = $request->file('foto')->store('book-images');
        $foto = $request->file('foto')->store('book-images');

        Buku::create($validatedData);


        return redirect('/admin-home');
    }

    public function edit($id)
    {
        $buku = Buku::where('id_buku', $id)->first();
        return view('admin.edit', ['buku' => $buku]);
    }

    public function update(Request $request)
    {
        $validatedData = $request->validate([
            'judul' => 'required',
            'noisbn' => 'required',
            'foto' => 'image|file|max:99999',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required',
            'stok' => 'required',
            'harga_pokok' => 'required',
            'harga_jual' => 'required',
            'diskon' => 'required',
        ]);

        $validatedData['foto'] = $request->file('foto')->store('book-images');
        $foto = $request->file('foto')->store('book-images');

        Buku::where('id_buku', $request->id)->update($validatedData);

        return redirect('/admin-home');
    }

    public function delete($id)
    {
        Buku::where('id_buku', $id)->delete();
        return redirect()->intended('/admin-home');
    }
}
