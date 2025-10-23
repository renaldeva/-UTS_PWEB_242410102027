<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PageController extends Controller
{
    public function loginForm()
    {
        return view('login');
    }

    public function loginSubmit(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = strtolower(trim($request->input('username')));
        $password = $request->input('password');

        if ($username === 'admin' && $password === 'admin') {
            $role = 'Admin';
        } else {
            $role = 'Tamu';
        }

        Session::put('username', ucfirst($username));
        Session::put('role', $role);

        return redirect()->route('dashboard');
    }

    public function dashboard()
    {
        $username = Session::get('username', 'Tamu');
        $role = Session::get('role', 'Tamu');
        $mochiList = [
            ['id' => 1, 'nama' => 'Mochi Matcha', 'harga' => 2000, 'stok' => 20, 'terjual' => 10],
            ['id' => 2, 'nama' => 'Mochi Cokelat', 'harga' => 2000, 'stok' => 15, 'terjual' => 7],
            ['id' => 3, 'nama' => 'Mochi Stroberi', 'harga' => 2000, 'stok' => 8,  'terjual' => 4],
            ['id' => 4, 'nama' => 'Mochi Kacang', 'harga' => 2000, 'stok' => 0,  'terjual' => 9],
            ['id' => 5, 'nama' => 'Mochi Keju', 'harga' => 2000, 'stok' => 12, 'terjual' => 6],
            ['id' => 6, 'nama' => 'Mochi Oreo', 'harga' => 2000, 'stok' => 12, 'terjual' => 5],
            ['id' => 7, 'nama' => 'Mochi Tiramisu', 'harga' => 2000, 'stok' => 4, 'terjual' => 2],
            ['id' => 8, 'nama' => 'Mochi bluberry', 'harga' => 2000, 'stok' => 2, 'terjual' => 6]
        ];

        $totalProduk = count($mochiList);
        $totalStok = array_sum(array_column($mochiList, 'stok'));
        $totalJual = array_sum(array_column($mochiList, 'terjual'));

        $penjualanBulanan = [
            'Januari' => 30,
            'Februari' => 45,
            'Maret' => 60,
            'April' => 40,
            'Mei' => 80,
            'Juni' => 55,
            'Juli' => 30,
            'Agustus' => 45,
            'September' => 60,
            'Oktober' => 41,
            'November' => 0,
            'Desember' => 0,
        ];

        return view('dashboard', compact(
            'username',
            'role',
            'mochiList',
            'totalProduk',
            'totalStok',
            'totalJual',
            'penjualanBulanan'
        ));
    }

    public function pengelolaan()
    {
        $username = session('username', 'Tamu');
        $role = session('role', 'Tamu');
        $mochiList = [
            ['id' => 1, 'nama' => 'Mochi Matcha', 'harga' => 2000, 'stok' => 20, 'terjual' => 10, 'gambar' => 'assets/mc1.webp'],
            ['id' => 2, 'nama' => 'Mochi Cokelat', 'harga' => 2000, 'stok' => 15, 'terjual' => 7, 'gambar' => 'assets/mc2.jpeg'],
            ['id' => 3, 'nama' => 'Mochi Stroberi', 'harga' => 2000, 'stok' => 8, 'terjual' => 4, 'gambar' => 'assets/mc3.jpeg'],
            ['id' => 4, 'nama' => 'Mochi Kacang', 'harga' => 2000, 'stok' => 0,  'terjual' => 9, 'gambar' => 'assets/mc4.jpeg'],
            ['id' => 5, 'nama' => 'Mochi Keju', 'harga' => 2000, 'stok' => 12, 'terjual' => 6, 'gambar' => 'assets/mc5.jpeg'],
            ['id' => 6, 'nama' => 'Mochi Oreo', 'harga' => 2000, 'stok' => 12, 'terjual' => 5, 'gambar' => 'assets/mc6.jpeg'],
            ['id' => 7, 'nama' => 'Mochi Tiramisu', 'harga' => 2000, 'stok' => 4, 'terjual' => 2, 'gambar' => 'assets/mc7.jpeg'],
            ['id' => 8, 'nama' => 'Mochi bluberry', 'harga' => 2000, 'stok' => 2, 'terjual' => 6, 'gambar' => 'assets/mc8.jpeg']
        ];
    
        $totalProduk = count($mochiList);
        $totalStok = array_sum(array_column($mochiList, 'stok'));
        $totalJual = array_sum(array_column($mochiList, 'terjual'));

        return view('pengelolaan', compact('username', 'role', 'mochiList', 'totalProduk', 'totalStok', 'totalJual'));
    }

    public function profile()
    {
        $username = Session::get('username', 'Tamu');
        $role = Session::get('role', 'Tamu');

        $profile = [
            'username' => $username,
            'email' => strtolower($username) . '@mochi.com',
            'role' => $role,
        ];

        return view('profile', compact('username', 'role', 'profile'));
    }

    public function about()
    {
        return view('about');
    }

    public function logout()
    {
        Session::flush();
        return redirect()->route('login.form');
    }
}
