<?php namespace App\Controllers;
use App\Models\UserModel;

class User extends BaseController {
    protected $userModel;
    public function __construct() { $this->userModel = new UserModel(); }
    protected function checkLogin() { if (!session()->get('logged_in')) return redirect()->to('/login')->with('error','Silakan login'); }
    
    public function index() {
        $this->checkLogin();
        return view('user_admin/index', ['title'=>'User Admin','users'=>$this->userModel->orderBy('nama_lengkap','ASC')->findAll()]);
    }
    
    public function create() {
        $this->checkLogin();
        return view('user_admin/create', ['title'=>'Tambah User','validation'=>\Config\Services::validation()]);
    }
    
    public function store() {
        $this->checkLogin();
        $rules = ['nama_lengkap'=>'required|min_length[3]','username'=>'required|min_length[3]|is_unique[user.username]','password'=>'required|min_length[6]','role'=>'required|in_list[admin,kasir,pemilik]'];
        if (!$this->validate($rules)) return redirect()->back()->withInput()->with('validation',$this->validator);
        $this->userModel->save([
            'nama_lengkap'=>$this->request->getPost('nama_lengkap'),
            'username'=>$this->request->getPost('username'),
            'password'=>password_hash($this->request->getPost('password'),PASSWORD_BCRYPT),
            'role'=>$this->request->getPost('role')
        ]);
        return redirect()->to('/user_admin')->with('success','✅ User berhasil ditambahkan!');
    }
    
    public function edit($id) {
        $this->checkLogin(); $data = $this->userModel->find($id); if(!$data) return redirect()->to('/user_admin')->with('error','Data tidak ditemukan');
        return view('user_admin/edit',['title'=>'Edit User','user'=>$data,'validation'=>\Config\Services::validation()]);
    }
    
    public function update($id) {
        $this->checkLogin();
        $rules = ['nama_lengkap'=>'required|min_length[3]','username'=>'required|min_length[3]','role'=>'required|in_list[admin,kasir,pemilik]'];
        if ($this->request->getPost('password')) $rules['password'] = 'min_length[6]';
        if (!$this->validate($rules)) return redirect()->back()->withInput()->with('validation',$this->validator);
        $data = ['nama_lengkap'=>$this->request->getPost('nama_lengkap'),'username'=>$this->request->getPost('username'),'role'=>$this->request->getPost('role')];
        if ($this->request->getPost('password')) $data['password'] = password_hash($this->request->getPost('password'),PASSWORD_BCRYPT);
        $this->userModel->update($id,$data);
        return redirect()->to('/user_admin')->with('success','✅ User berhasil diupdate!');
    }
    
    public function delete($id) {
        $this->checkLogin();
        if ($id == session()->get('id_user')) return redirect()->to('/user_admin')->with('error','❌ Tidak bisa menghapus akun sendiri!');
        $this->userModel->delete($id);
        return redirect()->to('/user_admin')->with('success','✅ User berhasil dihapus!');
    }
}