<?php 
namespace App\Controllers;

use App\Models\ProfilPerusahaanModel;

class ProfilPerusahaan extends BaseController 
{
    protected $profilModel;
    
    public function __construct() 
    {
        $this->profilModel = new ProfilPerusahaanModel();
    }
    
    /**
     * 🔐 Cek login - redirect jika belum login
     * PENTING: Method ini mengembalikan redirect response yang HARUS dicek
     */
    protected function checkLogin() 
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }
        return null; // Return null jika sudah login (tidak ada redirect)
    }
    
    /**
     * Halaman daftar profil perusahaan
     */
    public function index() 
    {
        // 🔐 Cek login
        $redirect = $this->checkLogin();
        if ($redirect) {
            return $redirect; // ⚠️ PENTING: Return redirect agar eksekusi berhenti
        }
        
        // Ambil data profil - handle jika kosong
        $profil = $this->profilModel->first();
        
        // Jika result berupa array of arrays, ambil elemen pertama
        if (is_array($profil) && !isset($profil['id']) && count($profil) > 0) {
            $profil = array_values($profil)[0] ?? null;
        }
        
        $data = [
            'title'  => 'Profil Perusahaan',
            'profil' => $profil,
            'page'   => 'profil-perusahaan'
        ];
        
        return view('profil_perusahaan/index', $data);
    }
    
    /**
     * Halaman edit profil
     * @param int|null $id
     */
   public function edit($id = null) 
{
    $redirect = $this->checkLogin();
    if ($redirect) return $redirect;
    
    // Default ke ID 1 jika null
    $id = $id ?? 1;
    
    // Validasi format ID
    if (!is_numeric($id) || $id < 1) {
        return redirect()->to('/profil_perusahaan')->with('error', 'ID tidak valid.');
    }
    
    // Cari data
    $profil = $this->profilModel->find($id);
    
    // Jika tidak ketemu, redirect dengan pesan
    if (!$profil) {
        return redirect()->to('/profil_perusahaan')->with('error', 'Data profil tidak ditemukan. Silakan buat data baru.');
    }
    
    return view('profil_perusahaan/edit', [
        'title'      => 'Edit Profil Perusahaan',
        'profil'     => $profil,
        'validation' => \Config\Services::validation()
    ]);
}
    /**
     * Proses update profil
     * @param int|null $id
     */
    public function update($id = null) 
    {
        $redirect = $this->checkLogin();
        if ($redirect) {
            return $redirect;
        }
        
        // Validasi ID - default ke 1
        $id = $id ?? 1;
        
        if (!is_numeric($id) || $id < 1) {
            return redirect()->back()->with('error', 'ID tidak valid');
        }
        
        // Cek apakah data ada sebelum update
        $existingData = $this->profilModel->find($id);
        if (!$existingData) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }
        
        // Validasi input
        $rules = [
            'nama_perusahaan' => 'required|min_length[3]|max_length[100]',
            'deskripsi'       => 'permit_empty|max_length[500]',
            'visi'            => 'permit_empty|max_length[1000]',
            'misi'            => 'permit_empty|max_length[1000]',
            'alamat'          => 'required|min_length[10]|max_length[255]',
            'telepon'         => 'required|regex_match[/^[0-9\+\-\s()]+$/]',
            'email'           => 'permit_empty|valid_email|max_length[100]',
            'logo'            => 'permit_empty|mime_in[logo,image/jpg,image/jpeg,image/png,image/webp]|max_size[logo,2048]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }
        
        // Siapkan data untuk update
        $updateData = [
            'nama_perusahaan' => $this->request->getPost('nama_perusahaan'),
            'deskripsi'       => $this->request->getPost('deskripsi'),
            'visi'            => $this->request->getPost('visi'),
            'misi'            => $this->request->getPost('misi'),
            'alamat'          => $this->request->getPost('alamat'),
            'telepon'         => preg_replace('/[^\d+]/', '', $this->request->getPost('telepon')),
            'email'           => strtolower(trim($this->request->getPost('email'))),
        ];
        
        // Handle upload logo jika ada file
        $logoFile = $this->request->getFile('logo');
        if ($logoFile && $logoFile->isValid() && !$logoFile->hasMoved()) {
            // Generate nama file unik
            $newName = $logoFile->getRandomName();
            
            // Pindahkan file ke folder uploads
            $uploadPath = 'uploads/profil';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            $logoFile->move($uploadPath, $newName);
            
            // Hapus logo lama jika ada
            $oldLogo = $existingData['logo'] ?? null;
            if ($oldLogo && file_exists($uploadPath . '/' . $oldLogo)) {
                unlink($uploadPath . '/' . $oldLogo);
            }
            
            $updateData['logo'] = $newName;
        }
        
        // Eksekusi update dengan error handling
        try {
            $result = $this->profilModel->update($id, $updateData);
            
            if ($result) {
                return redirect()->to('/profil_perusahaan')->with('success', '✅ Profil perusahaan berhasil diupdate!');
            } else {
                return redirect()->back()->withInput()->with('error', '❌ Gagal mengupdate profil. Silakan coba lagi.');
            }
        } catch (\Exception $e) {
            // Log error untuk debugging
            log_message('error', 'ProfilPerusahaan update error: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            return redirect()->back()->withInput()->with('error', '❌ Terjadi kesalahan sistem. Silakan hubungi administrator.');
        }
    }
}