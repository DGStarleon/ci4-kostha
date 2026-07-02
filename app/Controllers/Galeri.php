<?php namespace App\Controllers;
use App\Models\GaleriModel;

class Galeri extends BaseController {
    protected $galeriModel;

    public function __construct() {
        $this->galeriModel = new GaleriModel();
        // Pastikan folder upload selalu ada
        if (!is_dir('uploads/galeri')) mkdir('uploads/galeri', 0777, true);
    }

    protected function checkLogin() {
        if (!session()->get('logged_in')) return redirect()->to('/login');
    }

    public function index() {
        $this->checkLogin();
        $data['galeri'] = $this->galeriModel->orderBy('id', 'DESC')->findAll();
        return view('galeri/index', $data);
    }

    public function create() {
        $this->checkLogin();
        return view('galeri/create');
    }

    public function store() {
        $this->checkLogin();

        $data = [
            'judul'     => $this->request->getPost('judul'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'gambar'    => ''
        ];

        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('uploads/galeri', $newName);
            $data['gambar'] = $newName;
        }

        // INSERT LANGSUNG (bypass save() yang error setBind)
        $this->galeriModel->insert($data);
        return redirect()->to('/galeri')->with('success', '✅ Foto berhasil disimpan');
    }

    public function edit($id) {
        $this->checkLogin();
        $data['galeri'] = $this->galeriModel->find($id);
        return view('galeri/edit', $data);
    }

    public function update($id) {
        $this->checkLogin();
        $old = $this->galeriModel->find($id);

        $data = [
            'judul'     => $this->request->getPost('judul'),
            'deskripsi' => $this->request->getPost('deskripsi')
        ];

        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('uploads/galeri', $newName);
            $data['gambar'] = $newName;
            
            // Hapus file lama
            if (!empty($old['gambar']) && file_exists('uploads/galeri/'.$old['gambar'])) {
                unlink('uploads/galeri/'.$old['gambar']);
            }
        }

        $this->galeriModel->update($id, $data);
        return redirect()->to('/galeri')->with('success', '✅ Foto berhasil diupdate');
    }

    public function delete($id) {
        $this->checkLogin();
        $old = $this->galeriModel->find($id);
        
        // Hapus file gambar
        if (!empty($old['gambar']) && file_exists('uploads/galeri/'.$old['gambar'])) {
            unlink('uploads/galeri/'.$old['gambar']);
        }
        
        $this->galeriModel->delete($id);
        return redirect()->to('/galeri')->with('success', '✅ Foto berhasil dihapus');
    }
}