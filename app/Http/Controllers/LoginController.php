<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Buku;
use App\Models\Pesanan;

class LoginController extends Controller
{
    public function index()
    {
        return view('template.login');
    }

    public function proses(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email:dns',
            'password' => 'min:5|required'
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            return redirect()->intended('home');
        } else {
            return "<script>window.location.href = 'http://127.0.0.1:8000/login'; alert('username atau password salah'); </script>";
        }
    }

    public function home()
    {
        $Buku = Buku::limit(6)->get();
        $Cart = Pesanan::count();
        return view('template.home', compact('Buku', 'Cart'));
    }

    public function about()
    {
        return view('template.about');
    }

    public function contack()
    {
        return view('template.contact');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->intended('login');
    }
}
