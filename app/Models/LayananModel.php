<?php namespace App\Models;
use CodeIgniter\Model;

class LayananModel extends Model {
    protected $table            = 'layanan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = ['nama_layanan', 'harga', 'tipe', 'deskripsi', 'gambar'];
    protected $useTimestamps    = false; // MATIKAN biar CI4 tidak bentrok dengan DEFAULT current_timestamp()
}