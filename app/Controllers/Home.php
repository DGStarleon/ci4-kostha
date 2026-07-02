<?php 
namespace App\Controllers;

use App\Models\ProfilPerusahaanModel;
use App\Models\LayananModel;
use App\Models\GaleriModel;
use App\Models\KontakPesanModel;

class Home extends BaseController 
{
    /**
     * Homepage - Menampilkan semua section dalam satu page (single page style)
     */
    public function index() 
    {
        $data = [
            'title'     => 'Beranda',
            'profil'    => model(ProfilPerusahaanModel::class)->first(),
            'layanan'   => model(LayananModel::class)->orderBy('id', 'ASC')->findAll(),
            'galeri'    => model(GaleriModel::class)->orderBy('id', 'ASC')->findAll(),
        ];
        
        return view('frontend/home/index', $data);
    }
    
    /**
     * Halaman About (redirect ke section #about di homepage)
     */
    public function about() 
    {
        return redirect()->to('/#about');
    }
    
    /**
     * Halaman Services/Kamar (redirect ke section #kamar di homepage)
     */
    public function services() 
    {
        return redirect()->to('/#kamar');
    }
    
    /**
     * Halaman Gallery (redirect ke section #galeri di homepage)
     */
    public function gallery() 
    {
        return redirect()->to('/#galeri');
    }
    
    /**
     * Halaman Contact (redirect ke section #kontak di homepage)
     */
    public function contact() 
    {
        return redirect()->to('/#kontak');
    }
    
    /**
     * Proses submit form kontak
     */
    public function submitContact() 
    {
        // Validasi input
        if (!$this->validate([
            'nama'  => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|max_length[100]',
            'pesan' => 'required|min_length[10]|max_length[1000]'
        ])) {
            return redirect()->to('/#kontak')->withInput()->with('validation', $this->validator);
        }
        
        // Simpan ke database
        model(KontakPesanModel::class)->save([
            'nama'  => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'pesan' => $this->request->getPost('pesan'),
        ]);
        
        return redirect()->to('/#kontak')->with('success', '✅ Pesan Anda telah terkirim. Kami akan segera menghubungi Anda!');
    }
}