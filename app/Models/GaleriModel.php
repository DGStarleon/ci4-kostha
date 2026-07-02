<?php namespace App\Models;
use CodeIgniter\Model;

class GaleriModel extends Model {
    protected $table            = 'galeri';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    
    // HANYA field yang bisa di-insert/update (tanpa id & created_at)
    protected $allowedFields = ['judul', 'deskripsi', 'gambar'];
    
    // MATIKAN timestamps CI4, biarkan database handle created_at
    protected $useTimestamps = false;
}