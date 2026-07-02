<?php namespace App\Controllers;
use App\Models\KontakPesanModel;

class KontakPesan extends BaseController {
    protected $kontakModel;
    public function __construct() { $this->kontakModel = new KontakPesanModel(); }
    protected function checkLogin() { if (!session()->get('logged_in')) return redirect()->to('/login')->with('error','Silakan login'); }
    
    public function index() {
        $this->checkLogin();
        return view('kontak_pesan/index', ['title'=>'Pesan Kontak','pesan'=>$this->kontakModel->orderBy('created_at','DESC')->findAll()]);
    }
    
    public function delete($id) {
        $this->checkLogin();
        $this->kontakModel->delete($id);
        return redirect()->to('/kontak_pesan')->with('success','✅ Pesan berhasil dihapus!');
    }
}