<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Kategori_model;

class Categories extends BaseController
{
    protected $kategoriModel;
    
    public function __construct()
    {
        $this->kategoriModel = new Kategori_model();
        
        // Cek apakah user sudah login dan role admin
        if (!session()->get('admin_logged_in') || session()->get('admin_role_id') != 1) {
            return redirect()->to(base_url('admin/login'));
        }
    }
    
    public function index()
    {
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        $data = [
            'title' => 'Manajemen Kategori Alat',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'categories' => $this->kategoriModel->getAllWithStats()
        ];
        
        return view('admin/categories_view', $data);
    }
    
    public function create()
    {
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        $data = [
            'title' => 'Tambah Kategori Baru',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'validation' => \Config\Services::validation()
        ];
        
        return view('admin/categories_create_view', $data);
    }
    
    public function store()
    {
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        // Validasi input
        $rules = [
            'nama_kategori' => 'required|min_length[3]|max_length[100]|is_unique[kategori.nama_kategori]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // Simpan data kategori
        $data = [
            'nama_kategori' => $this->request->getPost('nama_kategori')
        ];
        
        if ($this->kategoriModel->save($data)) {
            // Log aktivitas
            $this->logActivity('Menambah kategori baru: ' . $data['nama_kategori']);
            
            return redirect()->to(base_url('admin/tools'))->with('success', 'Kategori berhasil ditambahkan!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan kategori!');
        }
    }
    
    public function edit($id)
{
    if (!session()->get('admin_logged_in')) {
        // Belum login
        session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        return redirect()->to(base_url('login'));
    } elseif (session()->get('admin_role_id') != 1) {
        // Sudah login tapi bukan admin dengan role ID 1
        session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
        return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
    }
    $kategori = $this->kategoriModel->find($id);
    
    if (!$kategori) {
        return redirect()->to(base_url('admin/tools'))->with('error', 'Kategori tidak ditemukan!');
    }
    
    // Get alat count in this category
    $alatModel = new \App\Models\Alat_model();
    $alatCount = $alatModel->where('id_kategori', $id)->countAllResults();
    
    $data = [
        'title' => 'Edit Kategori',
        'user' => [
            'name' => session()->get('admin_name'),
            'username' => session()->get('admin_username')
        ],
        'category' => $kategori,
        'alat_count' => $alatCount, // Add this line
        'validation' => \Config\Services::validation()
    ];
    
    return view('admin/categories_edit_view', $data);
}
    
    public function update($id)
    {
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        $kategori = $this->kategoriModel->find($id);
        
        if (!$kategori) {
            return redirect()->to(base_url('admin/tools'))->with('error', 'Kategori tidak ditemukan!');
        }
        
        // Validasi input
        $rules = [
            'nama_kategori' => 'required|min_length[3]|max_length[100]|is_unique[kategori.nama_kategori,id_kategori,' . $id . ']'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // Data untuk update
        $data = [
            'nama_kategori' => $this->request->getPost('nama_kategori')
        ];
        
        if ($this->kategoriModel->update($id, $data)) {
            // Log aktivitas
            $this->logActivity('Mengedit kategori: ' . $data['nama_kategori']);
            
            return redirect()->to(base_url('admin/tools'))->with('success', 'Kategori berhasil diupdate!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate kategori!');
        }
    }
    
    public function delete($id)
    {
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        $kategori = $this->kategoriModel->find($id);
        
        if (!$kategori) {
            return redirect()->to(base_url('admin/tools'))->with('error', 'Kategori tidak ditemukan!');
        }
        
        // Cek apakah kategori digunakan oleh alat
        $alatModel = new \App\Models\Alat_model();
        $alatCount = $alatModel->where('id_kategori', $id)->countAllResults();
        
        if ($alatCount > 0) {
            return redirect()->to(base_url('admin/tools'))->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh ' . $alatCount . ' alat!');
        }
        
        if ($this->kategoriModel->delete($id)) {
            // Log aktivitas
            $this->logActivity('Menghapus kategori: ' . $kategori['nama_kategori']);
            
            return redirect()->to(base_url('admin/tools'))->with('success', 'Kategori berhasil dihapus!');
        } else {
            return redirect()->to(base_url('admin/tools'))->with('error', 'Gagal menghapus kategori!');
        }
    }
    
    private function logActivity($activity)
    {
        $logModel = new \App\Models\Log_model();
        $logModel->insert([
            'id_user' => session()->get('admin_id'),
            'aktivitas' => $activity
        ]);
    }
}