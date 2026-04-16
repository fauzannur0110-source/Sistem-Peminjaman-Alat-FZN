<?php

namespace App\Controllers\Peminjam;

use App\Controllers\BaseController;
use App\Models\Peminjam\Tools_model;

class Tools extends BaseController
{
    protected $toolsModel;
    protected $session;

    public function __construct()
    {
        $this->toolsModel = new Tools_model();
    $this->session = session();

     if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
        return redirect()->to(base_url('login'));
    }
    
    // Ambil data user dari session
    $this->user_id = session()->get('peminjam_id_user');
    $this->user_nama = session()->get('peminjam_nama');
    }

    public function index()
{
    if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
        return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
    }
    // Ambil parameter dari GET request
    $keyword = $this->request->getGet('keyword');
    $kategori = $this->request->getGet('kategori');
    $sort = $this->request->getGet('sort') ?? 'nama_asc';
    $limit = $this->request->getGet('limit') ?? 12;

    // Panggil data berdasarkan parameter
    $alat_list = $this->toolsModel->searchTools($keyword, $kategori, $sort, $limit);
    $total_alat = $this->toolsModel->countTools($keyword, $kategori);
    
    // PERBAIKAN: Ambil data user dari database seperti di Dashboard
    $userId = session()->get('peminjam_id_user');
    $userData = $this->toolsModel->getUserData($userId); // Perlu method ini di Tools_model

    $data = [
        'title' => 'Daftar Alat - Sistem Peminjaman',
        'breadcrumb' => 'Daftar Alat',
        'user' => $userData, // Langsung dari database
        'alat_list' => $alat_list,
        'total_alat' => $total_alat,
        'kategori_list' => $this->toolsModel->getAllCategories(),
        'search_params' => [
            'keyword' => $keyword,
            'kategori' => $kategori,
            'sort' => $sort,
            'limit' => $limit
        ],
        'sort_options' => [
            'nama_asc' => 'Nama A-Z',
            'nama_desc' => 'Nama Z-A',
            'kategori' => 'Kategori',
            'stok_desc' => 'Stok Tertinggi',
            'stok_asc' => 'Stok Terendah'
        ]
    ];

    return view('Peminjam/tools_view', $data);
}

    public function getToolDetail($id)
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        $tool = $this->toolsModel->getToolDetail($id);
        
        if (!$tool) {
            return $this->response->setJSON(['success' => false, 'message' => 'Alat tidak ditemukan']);
        }

        return $this->response->setJSON(['success' => true, 'data' => $tool]);
    }
}