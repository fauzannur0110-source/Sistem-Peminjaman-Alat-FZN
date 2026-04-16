<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Alat_model;
use App\Models\Kategori_model;

class Tools extends BaseController
{
    protected $alatModel;
    protected $kategoriModel;
    
    public function __construct()
    {
        $this->alatModel = new Alat_model();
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
        $categoryFilter = $this->request->getGet('category');
        
        $data = [
            'title' => 'Manajemen Data Alat',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'tools' => $categoryFilter ? 
                $this->alatModel->getAlatByKategori($categoryFilter) : 
                $this->alatModel->getAlatWithKategori(),
            'categories' => $this->kategoriModel->getCategoriesForSelect(),
            'categories' => $this->kategoriModel->getAllWithStats(),
            'selectedCategory' => $categoryFilter
        ];
        
        return view('admin/tools_view', $data);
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
            'title' => 'Tambah Alat Baru',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'categories' => $this->kategoriModel->getCategoriesForSelect(),
            'validation' => \Config\Services::validation()
        ];
        
        return view('admin/tools_create_view', $data);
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
            'nama_alat' => 'required|min_length[3]|max_length[100]',
            'id_kategori' => 'required|numeric',
            'harga_beli' => 'required|numeric|greater_than_equal_to[0]',
            'stok' => 'required|numeric|greater_than_equal_to[0]',
            'kondisi' => 'required|in_list[baik,rusak ringan,rusak berat]',
            // Tambahkan validasi foto (opsional, tapi jika diupload harus sesuai format)
            'foto_alat' => 'max_size[foto_alat,2048]|is_image[foto_alat]|mime_in[foto_alat,image/jpg,image/jpeg,image/png,image/webp]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // Handle upload foto
        $fileFoto = $this->request->getFile('foto_alat');
        $namaFoto = null; // Default null jika tidak ada foto
        
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            // Generate nama acak agar tidak ada duplikasi nama file
            $namaFoto = $fileFoto->getRandomName();
            // Pindahkan file ke public/uploads/foto_alat
            $fileFoto->move('uploads/foto_alat', $namaFoto);
        }
        
        // Simpan data alat
        $data = [
            'nama_alat' => $this->request->getPost('nama_alat'),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'harga_beli' => $this->request->getPost('harga_beli'),
            'stok' => $this->request->getPost('stok'),
            'kondisi' => $this->request->getPost('kondisi'),
            'foto_alat' => $namaFoto
        ];
        
        if ($this->alatModel->save($data)) {
            // Log aktivitas
            $this->logActivity('Menambah alat baru: ' . $data['nama_alat']);
            
            return redirect()->to(base_url('admin/tools'))->with('success', 'Alat berhasil ditambahkan!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan alat!');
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
        $alat = $this->alatModel->find($id);
        
        if (!$alat) {
            return redirect()->to(base_url('admin/tools'))->with('error', 'Alat tidak ditemukan!');
        }
        
        $data = [
            'title' => 'Edit Data Alat',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'tool' => $alat,
            'categories' => $this->kategoriModel->getCategoriesForSelect(),
            'validation' => \Config\Services::validation()
        ];
        
        return view('admin/tools_edit_view', $data);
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
        $alat = $this->alatModel->find($id);
        
        if (!$alat) {
            return redirect()->to(base_url('admin/tools'))->with('error', 'Alat tidak ditemukan!');
        }
        
        // Validasi input
        $rules = [
            'nama_alat' => 'required|min_length[3]|max_length[100]',
            'id_kategori' => 'required|numeric',
            'harga_beli' => 'required|numeric|greater_than_equal_to[0]',
            'stok' => 'required|numeric|greater_than_equal_to[0]',
            'kondisi' => 'required|in_list[baik,rusak ringan,rusak berat]',
            'foto_alat' => 'max_size[foto_alat,2048]|is_image[foto_alat]|mime_in[foto_alat,image/jpg,image/jpeg,image/png,image/webp]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // Data untuk update
        $data = [
            'nama_alat' => $this->request->getPost('nama_alat'),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'harga_beli' => $this->request->getPost('harga_beli'),
            'stok' => $this->request->getPost('stok'),
            'kondisi' => $this->request->getPost('kondisi')
        ];

        // Handle upload foto baru
        $fileFoto = $this->request->getFile('foto_alat');
        
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads/foto_alat', $namaFoto);
            $data['foto_alat'] = $namaFoto;
            
            // Hapus foto lama jika ada
            if (!empty($alat['foto_alat']) && file_exists('uploads/foto_alat/' . $alat['foto_alat'])) {
                unlink('uploads/foto_alat/' . $alat['foto_alat']);
            }
        }
        
        if ($this->alatModel->update($id, $data)) {
            // Log aktivitas
            $this->logActivity('Mengedit alat: ' . $data['nama_alat']);
            
            return redirect()->to(base_url('admin/tools'))->with('success', 'Data alat berhasil diupdate!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate data alat!');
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
        $alat = $this->alatModel->find($id);
        
        if (!$alat) {
            return redirect()->to(base_url('admin/tools'))->with('error', 'Alat tidak ditemukan!');
        }
        
        // Cek apakah alat sedang dipinjam melalui tabel detail_peminjaman
        $db = \Config\Database::connect();
        $activeLoans = $db->table('detail_peminjaman dp')
            ->join('peminjaman p', 'p.id_peminjaman = dp.id_peminjaman')
            ->where('dp.id_alat', $id)
            ->whereIn('p.status', ['menunggu', 'disetujui', 'dipinjam'])
            ->countAllResults();
        
        if ($activeLoans > 0) {
            return redirect()->to(base_url('admin/tools'))->with('error', 'Alat tidak dapat dihapus karena masih dalam proses peminjaman!');
        }
        
        // Hapus juga detail peminjaman yang sudah selesai (jika ada)
        $db->table('detail_peminjaman')
            ->where('id_alat', $id)
            ->delete();
        
        if ($this->alatModel->delete($id)) {
            // Hapus file foto dari direktori jika ada
            if (!empty($alat['foto_alat']) && file_exists('uploads/foto_alat/' . $alat['foto_alat'])) {
                unlink('uploads/foto_alat/' . $alat['foto_alat']);
            }

            // Log aktivitas
            $this->logActivity('Menghapus alat: ' . $alat['nama_alat']);
            
            return redirect()->to(base_url('admin/tools'))->with('success', 'Alat berhasil dihapus!');
        } else {
            return redirect()->to(base_url('admin/tools'))->with('error', 'Gagal menghapus alat!');
        }
    }
    
    public function updateStock($id)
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
        $alat = $this->alatModel->find($id);
        
        if (!$alat) {
            return redirect()->to(base_url('admin/tools'))->with('error', 'Alat tidak ditemukan!');
        }
        
        // Validasi input
        $rules = [
            'aksi' => 'required|in_list[tambah,kurang]',
            'jumlah' => 'required|numeric|greater_than[0]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $aksi = $this->request->getPost('aksi');
        $jumlah = $this->request->getPost('jumlah');
        $newStock = $alat['stok'];
        
        if ($aksi == 'tambah') {
            $newStock += $jumlah;
        } else {
            if ($jumlah > $alat['stok']) {
                return redirect()->back()->with('error', 'Jumlah pengurangan melebihi stok yang tersedia!');
            }
            $newStock -= $jumlah;
        }
        
        if ($this->alatModel->update($id, ['stok' => $newStock])) {
            $actionText = $aksi == 'tambah' ? 'ditambah' : 'dikurangi';
            // Log aktivitas
            $this->logActivity("Mengupdate stok alat {$alat['nama_alat']}: {$actionText} {$jumlah} unit");
            
            return redirect()->to(base_url('admin/tools'))->with('success', "Stok alat berhasil {$actionText} {$jumlah} unit!");
        } else {
            return redirect()->back()->with('error', 'Gagal mengupdate stok alat!');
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

    /**
 * Halaman untuk mengembalikan alat rusak ke stok
 */
public function repairIndex()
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
        'title' => 'Perbaikan Alat Rusak',
        'user' => [
            'name' => session()->get('admin_name'),
            'username' => session()->get('admin_username')
        ],
        'damagedTools' => $this->alatModel->getDamagedTools(),
        'damageStats' => $this->alatModel->getDamageStats(),
        'validation' => \Config\Services::validation()
    ];
    
    return view('admin/tools_repair_view', $data);
}

/**
 * Proses perbaikan alat
 */
public function processRepair($id_alat)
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
    if (!session()->get('admin_logged_in')) {
        // Belum login
        session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        return redirect()->to(base_url('login'));
    } elseif (session()->get('admin_role_id') != 1) {
        // Sudah login tapi bukan admin dengan role ID 1
        session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
        return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
    }
    $alat = $this->alatModel->find($id_alat);
    
    if (!$alat) {
        return redirect()->back()->with('error', 'Alat tidak ditemukan!');
    }
    
    // Validasi
    $rules = [
        'jenis_kerusakan' => 'required|in_list[rusak_ringan,rusak_berat,hilang]',
        'jumlah' => 'required|numeric|greater_than[0]',
        'keterangan' => 'permit_empty|max_length[255]'
    ];
    
    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }
    
    $jenis_kerusakan = $this->request->getPost('jenis_kerusakan');
    $jumlah = (int) $this->request->getPost('jumlah');
    $keterangan = $this->request->getPost('keterangan');
    
    // Cek stok rusak yang tersedia
    $field_rusak = '';
    $nama_rusak = '';
    switch ($jenis_kerusakan) {
        case 'rusak_ringan':
            $field_rusak = 'stok_rusak_ringan';
            $nama_rusak = 'Rusak Ringan';
            break;
        case 'rusak_berat':
            $field_rusak = 'stok_rusak_berat';
            $nama_rusak = 'Rusak Berat';
            break;
        case 'hilang':
            $field_rusak = 'stok_hilang';
            $nama_rusak = 'Hilang';
            break;
    }
    
    if ($alat[$field_rusak] < $jumlah) {
        return redirect()->back()->with('error', "Stok {$nama_rusak} tidak mencukupi! Tersedia: {$alat[$field_rusak]} unit");
    }
    
    // Proses perbaikan
    if ($this->alatModel->repairTool($id_alat, $jenis_kerusakan, $jumlah)) {
        // Log aktivitas
        $this->logActivity("Memperbaiki alat: {$alat['nama_alat']} - {$nama_rusak} sebanyak {$jumlah} unit" . 
                          ($keterangan ? " - Keterangan: {$keterangan}" : ""));
        
        return redirect()->to(base_url('admin/tools/repair'))->with('success', 
            "Berhasil memperbaiki {$jumlah} unit alat {$alat['nama_alat']} (Status: {$nama_rusak})");
    } else {
        return redirect()->back()->with('error', 'Gagal memproses perbaikan alat!');
    }
}

/**
 * Riwayat perbaikan alat
 */
public function repairHistory()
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
    $db = \Config\Database::connect();
    
    $history = $db->table('log_aktivitas')
                  ->select('log_aktivitas.*, users.nama')
                  ->join('users', 'users.id_user = log_aktivitas.id_user', 'left')
                  ->like('aktivitas', 'Memperbaiki alat')
                  ->orderBy('waktu', 'DESC')
                  ->limit(100)
                  ->get()
                  ->getResultArray();
    
    $data = [
        'title' => 'Riwayat Perbaikan Alat',
        'user' => [
            'name' => session()->get('admin_name'),
            'username' => session()->get('admin_username')
        ],
        'history' => $history
    ];
    
    return view('admin/tools_repair_history_view', $data);
}
}