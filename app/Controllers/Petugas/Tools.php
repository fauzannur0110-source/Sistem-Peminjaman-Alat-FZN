<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\Petugas\Tools_model;

class Tools extends BaseController
{
    protected $model;
    
    public function __construct()
    {
        $this->model = new Tools_model();
        
        // Cek apakah user sudah login dan role petugas
        if (!session()->get('petugas_logged_in') || session()->get('petugas_role_id') != 2) {
            return redirect()->to(base_url('petugas/login'));
        }
    }
    
    public function index()
{
    if (!session()->get('petugas_logged_in')) {
        // Belum login
        return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
    } elseif (session()->get('petugas_role_id') != 2) {
        // Sudah login tapi role-nya bukan petugas
        return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
    }
    $search = $this->request->getGet('search');
    $kategori = $this->request->getGet('kategori');
    $kondisi = $this->request->getGet('kondisi');
    
    $data = [
        'title' => 'Monitoring Data Alat',
        'user' => [
            'name' => session()->get('petugas_name'),
            'username' => session()->get('petugas_username')
        ],
        'tools' => $this->model->getAllTools($search, $kategori, $kondisi), // Harus mengembalikan array
        'categories' => $this->model->getAllCategories(),
        'search' => $search,
        'selected_category' => $kategori,
        'selected_condition' => $kondisi
    ];
    
    return view('petugas/tools_view', $data);
}
    
    /**
     * AJAX endpoint untuk mendapatkan detail alat
     */
    public function getDetail($id)
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $tool = $this->model->getToolDetail($id);
        
        if ($tool) {
            return $this->response->setJSON([
                'success' => true,
                'data' => $tool
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Alat tidak ditemukan'
            ]);
        }
    }
    
    public function search()
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $search = $this->request->getGet('search');
        $tools = $this->model->searchTools($search);
        
        return $this->response->setJSON($tools);
    }
}