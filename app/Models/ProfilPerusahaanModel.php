<?php 
namespace App\Models;

use CodeIgniter\Model;

class ProfilPerusahaanModel extends Model 
{
    protected $table = 'profil_perusahaan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama_perusahaan', 'logo', 'deskripsi', 'visi', 'misi', 
        'alamat', 'telepon', 'email'
    ];
    
    // Opsional: validasi otomatis
    protected $validationRules = [
        'nama_perusahaan' => 'required|min_length[3]',
        'telepon' => 'required',
        'alamat' => 'required',
    ];
}