<?php namespace App\Controllers;
use App\Models\LayananModel;

class Layanan extends BaseController {
    protected $layananModel;

    public function __construct() {
        $this->layananModel = new LayananModel();
        if (!is_dir('uploads/layanan')) mkdir('uploads/layanan', 0777, true);
    }

    protected function checkLogin() {
        if (!session()->get('logged_in')) return redirect()->to('/login');
    }

    public function index() {
        $this->checkLogin();
        $data['layanan'] = $this->layananModel->orderBy('id', 'DESC')->findAll();
        return view('layanan/index', $data);
    }

    public function create() {
        $this->checkLogin();
        return view('layanan/create');
    }

    public function store() {
        $this->checkLogin();

        $data = [
            'nama_layanan' => $this->request->getPost('nama_layanan'),
            'harga'        => $this->request->getPost('harga'),
            'tipe'         => $this->request->getPost('tipe'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'gambar'       => ''
        ];

        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('uploads/layanan', $newName);
            $data['gambar'] = $newName;
        }

        $this->layananModel->insert($data);
        return redirect()->to('/layanan')->with('success', '✅ Kamar berhasil disimpan');
    }

    public function edit($id) {
        $this->checkLogin();
        $data['layanan'] = $this->layananModel->find($id);
        return view('layanan/edit', $data);
    }

    public function update($id) {
        $this->checkLogin();
        $old = $this->layananModel->find($id);

        $data = [
            'nama_layanan' => $this->request->getPost('nama_layanan'),
            'harga'        => $this->request->getPost('harga'),
            'tipe'         => $this->request->getPost('tipe'),
            'deskripsi'    => $this->request->getPost('deskripsi')
        ];

        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('uploads/layanan', $newName);
            $data['gambar'] = $newName;
            
            if (!empty($old['gambar']) && file_exists('uploads/layanan/'.$old['gambar'])) {
                unlink('uploads/layanan/'.$old['gambar']);
            }
        }

        $this->layananModel->update($id, $data);
        return redirect()->to('/layanan')->with('success', '✅ Kamar berhasil diupdate');
    }

    public function delete($id) {
        $this->checkLogin();
        $old = $this->layananModel->find($id);
        if (!empty($old['gambar']) && file_exists('uploads/layanan/'.$old['gambar'])) {
            unlink('uploads/layanan/'.$old['gambar']);
        }
        $this->layananModel->delete($id);
        return redirect()->to('/layanan')->with('success', '✅ Kamar berhasil dihapus');
    }
}