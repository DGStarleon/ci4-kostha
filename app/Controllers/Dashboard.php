<?php
namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        // 🔐 Proteksi: Pastikan user sudah login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 📊 HITUNG DATA DARI DATABASE
        // Kita panggil model langsung dan gunakan countAll() untuk menghitung total baris
        $data = [
            'title'        => 'Dashboard',
            'profil'       => model('ProfilPerusahaanModel')->first(),
            
            // Hitung total masing-masing tabel
            'total_kamar'  => model('LayananModel')->countAll(),
            'total_user'   => model('UserModel')->countAll(),
            'total_pesan'  => model('KontakPesanModel')->countAll(),
            'total_galeri' => model('GaleriModel')->countAll(),
        ];

        return view('dashboard/index', $data);
    }
}