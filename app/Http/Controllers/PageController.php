<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login() {
        return view('login');
    }

    public function doLogin(Request $request) {
        $username = $request->input('username');
        $password = $request->input('password');

        if ($username === 'daffa' && $password === '123') {
            $request->session()->put('username', $username);
            return redirect('/dashboard');
        } else {
            return back()->with('error', 'Username atau password salah!');
        }
    }

    public function dashboard(Request $request) {
        $username = $request->session()->get('username');

        if (!$username) {
            return redirect('/');
        }

        return view('dashboard', compact('username'));
    }

    public function pengelolaan()
    {
        $obat = [
            ['nama' => 'Paracetamol', 'stok' => 30, 'harga' => 5000, 'gambar' => 'paracetamol.png'],
            ['nama' => 'Amoxicillin', 'stok' => 20, 'harga' => 8000, 'gambar' => 'amoxicillin.jpg'],
            ['nama' => 'Vitamin C', 'stok' => 50, 'harga' => 3000, 'gambar' => 'vitamin-c.jpg'],
            ['nama' => 'OBH Combi', 'stok' => 10, 'harga' => 12000, 'gambar' => 'obh-combi.jpeg'],
            ['nama' => 'Sanmol Sirup', 'stok' => 15, 'harga' => 7000, 'gambar' => 'sanmol.jpg'],
        ];

        return view('pengelolaan', compact('obat'));
    }


    public function profile(Request $request) {
        $username = $request->session()->get('username');
        if (!$username) return redirect('/');
        return view('profile', compact('username'));
    }

    public function logout(Request $request) {
        $request->session()->flush();
        return redirect('/');
    }
}
