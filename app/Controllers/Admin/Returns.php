<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Pengembalian_model;
use App\Models\Peminjaman_model;
use App\Models\Alat_model;

class Returns extends BaseController
{
    protected $pengembalianModel;
    protected $peminjamanModel;
    protected $alatModel;
    
    public function __construct()
    {
        $this->pengembalianModel = new Pengembalian_model();
        $this->peminjamanModel = new Peminjaman_model();
        $this->alatModel = new Alat_model();
        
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
        $monthFilter = $this->request->getGet('month');
        
        $data = [
            'title' => 'Manajemen Pengembalian',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'returns' => $this->getReturnsData($monthFilter),
            'monthFilter' => $monthFilter,
            'months' => $this->getMonthsList()
        ];
        
        return view('admin/returns_view', $data);
    }
    
    private function getReturnsData($monthFilter = null)
{
    $db = \Config\Database::connect();
    
    $builder = $db->table('pengembalian pg')
        ->select('pg.*, p.id_peminjaman, p.id_user, p.tanggal_pinjam, p.tanggal_kembali, 
                 p.status as status_peminjaman, p.keterangan,
                 u.nama as nama_peminjam, u.username,
                 pg.total_denda as denda')
        ->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
        ->join('users u', 'u.id_user = p.id_user')
        ->orderBy('pg.tanggal_dikembalikan', 'DESC');
    
    if ($monthFilter) {
        $builder->where("DATE_FORMAT(pg.tanggal_dikembalikan, '%Y-%m') =", $monthFilter);
    }
    
    $returns = $builder->get()->getResultArray();
    
    foreach ($returns as &$return) {
        $return['details'] = $this->getAlatDetailsForPengembalian($return['id_peminjaman']);
        
        // Hitung total pembayaran yang sudah dilakukan
        $total_dibayar = $db->table('pembayaran_denda')
            ->select('COALESCE(SUM(jumlah_dibayar), 0) as total')
            ->where('id_pengembalian', $return['id_pengembalian'])
            ->get()
            ->getRow()
            ->total;
        
        $return['total_dibayar'] = (float)$total_dibayar;
        $return['sisa_denda'] = max(0, ($return['total_denda'] ?? 0) - $return['total_dibayar']);
        
        // Update status_pembayaran berdasarkan perhitungan
        if ($return['sisa_denda'] <= 0) {
            $return['status_pembayaran'] = 'lunas';
        } elseif ($return['total_dibayar'] > 0) {
            $return['status_pembayaran'] = 'sebagian';
        } else {
            $return['status_pembayaran'] = 'belum_dibayar';
        }
        
        // Ambil riwayat pembayaran
        $return['payment_history'] = $db->table('pembayaran_denda')
            ->select('*')
            ->where('id_pengembalian', $return['id_pengembalian'])
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResult();
        
        $return['detail_pengembalian'] = $db->table('detail_pengembalian dp')
            ->select('dp.*, a.nama_alat, a.harga_beli')
            ->join('alat a', 'a.id_alat = dp.id_alat')
            ->where('dp.id_pengembalian', $return['id_pengembalian'])
            ->get()
            ->getResultArray();
        
        if (!empty($return['details'])) {
            $firstAlat = $return['details'][0];
            $return['nama_alat'] = $firstAlat['nama_alat'];
            $return['nama_kategori'] = $firstAlat['nama_kategori'] ?? 'Tanpa Kategori';
            
            if (count($return['details']) > 1) {
                $totalAlat = count($return['details']);
                $totalJumlah = array_sum(array_column($return['details'], 'jumlah'));
                $return['nama_alat'] = $totalJumlah . ' item dari ' . $totalAlat . ' alat';
                $return['nama_kategori'] = 'Beragam';
            }
        } else {
            $return['nama_alat'] = 'Tidak ada alat';
            $return['nama_kategori'] = 'Tidak ada kategori';
        }
        
        if (!isset($return['denda']) && isset($return['total_denda'])) {
            $return['denda'] = $return['total_denda'];
        }
    }
    
    return $returns;
}

 // File: app/Controllers/Admin/Returns.php
// Tambahkan method berikut di dalam class Returns

/**
 * Halaman form tambah pengembalian
 */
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
    // Ambil data peminjaman yang statusnya 'dipinjam' atau 'proses_pengembalian'
    $db = \Config\Database::connect();
    
    $loans = $db->table('peminjaman p')
        ->select('p.*, u.nama as nama_peminjam, u.nisn, u.kelas')
        ->join('users u', 'u.id_user = p.id_user')
        ->whereIn('p.status', ['dipinjam', 'proses_pengembalian'])
        ->orderBy('p.tanggal_pinjam', 'DESC')
        ->get()
        ->getResultArray();
    
    $data = [
        'title' => 'Tambah Pengembalian',
        'user' => [
            'name' => session()->get('admin_name'),
            'username' => session()->get('admin_username')
        ],
        'loans' => $loans,
        'today' => date('Y-m-d')
    ];
    
    return view('admin/returns_create_view', $data);
}

/**
 * Proses tambah pengembalian
 */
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
    // Cek apakah request AJAX
    $isAjax = $this->request->is('ajax');
    
    if (!$this->request->is('post')) {
        if ($isAjax) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Metode request tidak valid'
            ]);
        }
        return redirect()->back()->with('error', 'Metode request tidak valid');
    }
    
    // Validasi input
    $validation = \Config\Services::validation();
    $validation->setRules([
        'id_peminjaman' => 'required|numeric',
        'tanggal_dikembalikan' => 'required|valid_date',
        'catatan' => 'permit_empty|max_length[500]'
    ]);
    
    if (!$validation->withRequest($this->request)->run()) {
        if ($isAjax) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validation->getErrors()
            ]);
        }
        return redirect()->back()->with('errors', $validation->getErrors());
    }
    
    $loan_id = $this->request->getPost('id_peminjaman');
    
    // Dapatkan data peminjaman
    $loan = $this->pengembalianModel->getPeminjamanById($loan_id);
    
    if (!$loan) {
        $errorMsg = 'Peminjaman tidak ditemukan';
        if ($isAjax) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $errorMsg
            ]);
        }
        return redirect()->back()->with('error', $errorMsg);
    }
    
    // Validasi status peminjaman
    if (!in_array($loan['status'], ['dipinjam', 'proses_pengembalian'])) {
        $errorMsg = 'Status peminjaman tidak valid untuk diproses pengembalian. Status harus "dipinjam" atau "proses_pengembalian"';
        if ($isAjax) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $errorMsg
            ]);
        }
        return redirect()->back()->with('error', $errorMsg);
    }
    
    // Ambil detail alat peminjaman
    $alat_details = $this->pengembalianModel->getDetailAlatForPeminjaman($loan_id);
    
    // Kumpulkan kondisi alat dari form (MULTI KONDISI per alat)
    $alat_conditions = [];
    
    if (!empty($alat_details)) {
        foreach ($alat_details as $alat) {
            $alat_id = $alat['id_alat'];
            $jumlah_total = $alat['jumlah'];
            
            // Ambil input untuk setiap kondisi
            $baik = (int)$this->request->getPost("kondisi_baik_{$alat_id}") ?: 0;
            $rusak_ringan = (int)$this->request->getPost("kondisi_rusak_ringan_{$alat_id}") ?: 0;
            $rusak_berat = (int)$this->request->getPost("kondisi_rusak_berat_{$alat_id}") ?: 0;
            $hilang = (int)$this->request->getPost("kondisi_hilang_{$alat_id}") ?: 0;
            
            // Validasi total jumlah tidak melebihi jumlah yang dipinjam
            $total_kondisi = $baik + $rusak_ringan + $rusak_berat + $hilang;
            
            if ($total_kondisi > $jumlah_total) {
                $errorMsg = "Total kondisi untuk alat {$alat['nama_alat']} melebihi jumlah yang dipinjam ({$jumlah_total})";
                if ($isAjax) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => $errorMsg
                    ]);
                }
                return redirect()->back()->with('error', $errorMsg);
            }
            
            if ($total_kondisi < $jumlah_total) {
                $errorMsg = "Total kondisi untuk alat {$alat['nama_alat']} kurang dari jumlah yang dipinjam ({$jumlah_total})";
                if ($isAjax) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => $errorMsg
                    ]);
                }
                return redirect()->back()->with('error', $errorMsg);
            }
            
            // Simpan dalam format array multi kondisi
            $alat_conditions[$alat_id] = [
                'baik' => $baik,
                'rusak_ringan' => $rusak_ringan,
                'rusak_berat' => $rusak_berat,
                'hilang' => $hilang
            ];
        }
    }
    
    // Hitung total denda menggunakan model
    $tanggal_dikembalikan = $this->request->getPost('tanggal_dikembalikan');
    $fine_result = $this->pengembalianModel->calculateTotalFine($loan_id, $tanggal_dikembalikan, $alat_conditions);
    
    // Data untuk disimpan
    $return_data = [
        'id_peminjaman' => $loan_id,
        'tanggal_dikembalikan' => $tanggal_dikembalikan,
        'keterangan' => $this->request->getPost('catatan')
    ];
    
    try {
        // Proses pengembalian dengan multi kondisi
        $return_id = $this->pengembalianModel->processReturn($return_data, $alat_conditions);
        
        // Log aktivitas
        $this->logActivity("Menambahkan pengembalian #{$return_id} untuk peminjaman #{$loan_id}");
        
        if ($isAjax) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Pengembalian berhasil ditambahkan',
                'data' => [
                    'return_id' => $return_id,
                    'denda_telat' => $fine_result['late_fine'],
                    'denda_kerusakan' => $fine_result['damage_total'],
                    'total_denda' => $fine_result['total_fine']
                ],
                'redirect' => base_url('admin/returns')
            ]);
        }
        
        $message = 'Pengembalian berhasil ditambahkan. ';
        $message .= 'ID Pengembalian: #' . str_pad($return_id, 4, '0', STR_PAD_LEFT);
        $message .= ' | Denda Telat: Rp ' . number_format($fine_result['late_fine'], 0, ',', '.');
        $message .= ' | Denda Kerusakan: Rp ' . number_format($fine_result['damage_total'], 0, ',', '.');
        $message .= ' | Total Denda: Rp ' . number_format($fine_result['total_fine'], 0, ',', '.');
        
        return redirect()->to(base_url('admin/returns'))
            ->with('success', $message);
            
    } catch (\Exception $e) {
        if ($isAjax) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menambahkan pengembalian: ' . $e->getMessage()
            ]);
        }
        return redirect()->back()->with('error', 'Gagal menambahkan pengembalian: ' . $e->getMessage());
    }
}

/**
 * Get loan details for AJAX (untuk dropdown peminjaman)
 */
public function getLoanDetails($loan_id)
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
    // Set header untuk JSON
    $this->response->setHeader('Content-Type', 'application/json');
    
    $loan = $this->pengembalianModel->getPeminjamanById($loan_id);
    
    if (!$loan) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Peminjaman tidak ditemukan'
        ]);
    }
    
    // Hitung denda keterlambatan jika ada
    $today = date('Y-m-d');
    $hari_terlambat = 0;
    $denda_telat = 0;
    
    if ($loan['tanggal_kembali'] < $today) {
        $due_date = new \DateTime($loan['tanggal_kembali']);
        $today_obj = new \DateTime($today);
        $interval = $today_obj->diff($due_date);
        $hari_terlambat = $interval->days;
        $denda_telat = $hari_terlambat * 5000;
    }
    
    // Hitung total items
    $total_items = count($loan['alat_details'] ?? []);
    $total_jumlah = 0;
    foreach ($loan['alat_details'] as $alat) {
        $total_jumlah += $alat['jumlah'];
    }
    
    return $this->response->setJSON([
        'success' => true,
        'loan' => [
            'id_peminjaman' => $loan['id_peminjaman'],
            'nama_peminjam' => $loan['nama_peminjam'],
            'nisn' => $loan['nisn'] ?? '-',
            'kelas' => $loan['kelas'] ?? '-',
            'tanggal_pinjam' => $loan['tanggal_pinjam'],
            'tanggal_kembali' => $loan['tanggal_kembali'],
            'status' => $loan['status'],
            'total_items' => $total_items,
            'total_jumlah' => $total_jumlah,
            'alat_details' => $loan['alat_details'],
            'hari_terlambat' => $hari_terlambat,
            'denda_telat' => $denda_telat
        ]
    ]);
}

/**
     * Menampilkan halaman form edit pengembalian
     */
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

        $db = \Config\Database::connect();
        
        // 1. Ambil data pengembalian berdasarkan ID
        $return = $this->pengembalianModel->find($id);
        
        if (!$return) {
            return redirect()->to(base_url('admin/returns'))->with('error', 'Data pengembalian tidak ditemukan!');
        }
        
        // Sesuaikan alias field untuk view
        $return['catatan'] = $return['keterangan'] ?? '';
        
        // 2. Ambil informasi peminjaman terkait
        $loan = $this->pengembalianModel->getPeminjamanById($return['id_peminjaman']);
        $loan['total_items'] = count($loan['alat_details'] ?? []);
        
        // 3. Ambil detail pengembalian alat (kondisi baik, rusak, dll yang sudah tersimpan)
        $detail_pengembalian = $db->table('detail_pengembalian dp')
            ->select('dp.*, a.nama_alat, a.harga_beli, k.nama_kategori, dt.jumlah as jumlah_pinjam')
            ->join('alat a', 'a.id_alat = dp.id_alat')
            ->join('kategori k', 'k.id_kategori = a.id_kategori', 'left')
            ->join('detail_peminjaman dt', 'dt.id_peminjaman = ' . $return['id_peminjaman'] . ' AND dt.id_alat = dp.id_alat', 'left')
            ->where('dp.id_pengembalian', $id)
            ->get()
            ->getResultArray();
            
        // Format array agar sesuai dengan yang diharapkan oleh View
        $return_details = [];
        foreach ($detail_pengembalian as $detail) {
            $return_details[] = [
                'id_alat' => $detail['id_alat'],
                'nama_alat' => $detail['nama_alat'],
                'nama_kategori' => $detail['nama_kategori'] ?? 'Tanpa Kategori',
                'jumlah' => $detail['jumlah_pinjam'] ?? $detail['jumlah'], // Total item yang dipinjam
                'harga_beli' => $detail['harga_beli'],
                'kondisi_baik' => $detail['kondisi_baik'],
                'kondisi_rusak_ringan' => $detail['kondisi_rusak_ringan'],
                'kondisi_rusak_berat' => $detail['kondisi_rusak_berat'],
                'kondisi_hilang' => $detail['kondisi_hilang'],
            ];
        }
        
        $data = [
            'title' => 'Edit Pengembalian',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'return' => $return,
            'loan' => $loan,
            'return_details' => $return_details
        ];
        
        return view('admin/returns_edit_view', $data);
    }

    /**
     * Memproses update data pengembalian ke database
     */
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
        // Pastikan request adalah POST/PUT
        if (!$this->request->is('post') && !$this->request->is('put')) {
            return redirect()->back()->with('error', 'Metode request tidak valid');
        }
        
        // 1. Cek keberadaan data pengembalian lama
        $return_old = $this->pengembalianModel->find($id);
        if (!$return_old) {
            return redirect()->to(base_url('admin/returns'))->with('error', 'Data pengembalian tidak ditemukan');
        }
        
        $loan_id = $return_old['id_peminjaman'];
        
        // 2. Validasi input dasar
        $validation = \Config\Services::validation();
        $validation->setRules([
            'tanggal_dikembalikan' => 'required|valid_date',
            'catatan' => 'permit_empty|max_length[500]'
        ]);
        
        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }
        
        $db = \Config\Database::connect();
        $db->transStart(); // Mulai transaksi database
        
        try {
            // 3. Ambil rincian jumlah alat asli yang dipinjam untuk proses validasi form
            $alat_details = $this->pengembalianModel->getDetailAlatForPeminjaman($loan_id);
            $alat_conditions = [];
            
            // Cek setiap input per item
            foreach ($alat_details as $alat) {
                $alat_id = $alat['id_alat'];
                $jumlah_total = $alat['jumlah'];
                
                $baik = (int)$this->request->getPost("kondisi_baik_{$alat_id}") ?: 0;
                $rusak_ringan = (int)$this->request->getPost("kondisi_rusak_ringan_{$alat_id}") ?: 0;
                $rusak_berat = (int)$this->request->getPost("kondisi_rusak_berat_{$alat_id}") ?: 0;
                $hilang = (int)$this->request->getPost("kondisi_hilang_{$alat_id}") ?: 0;
                
                $total_kondisi = $baik + $rusak_ringan + $rusak_berat + $hilang;
                
                // Pastikan total dari form sama dengan total yang dipinjam
                if ($total_kondisi != $jumlah_total) {
                    throw new \Exception("Total input kondisi untuk alat {$alat['nama_alat']} tidak sesuai dengan jumlah dipinjam ({$jumlah_total})");
                }
                
                $alat_conditions[$alat_id] = [
                    'baik' => $baik,
                    'rusak_ringan' => $rusak_ringan,
                    'rusak_berat' => $rusak_berat,
                    'hilang' => $hilang
                ];
            }
            
            // 4. ROLLBACK STOK LAMA
            // Kurangi stok yang sebelumnya sempat ditambahkan saat pengembalian lama dibuat
            $old_details = $db->table('detail_pengembalian')->where('id_pengembalian', $id)->get()->getResultArray();
            foreach ($old_details as $old) {
                $builder = $db->table('alat')->where('id_alat', $old['id_alat']);
                if ($old['kondisi_baik'] > 0) $builder->set('stok', 'stok - ' . $old['kondisi_baik'], false);
                if ($old['kondisi_rusak_ringan'] > 0) $builder->set('stok_rusak_ringan', 'stok_rusak_ringan - ' . $old['kondisi_rusak_ringan'], false);
                if ($old['kondisi_rusak_berat'] > 0) $builder->set('stok_rusak_berat', 'stok_rusak_berat - ' . $old['kondisi_rusak_berat'], false);
                if ($old['kondisi_hilang'] > 0) $builder->set('stok_hilang', 'stok_hilang - ' . $old['kondisi_hilang'], false);
                $builder->update();
            }
            
            // 5. Kalkulasi Ulang Denda
            $tanggal_dikembalikan = $this->request->getPost('tanggal_dikembalikan');
            $fine_result = $this->pengembalianModel->calculateTotalFine($loan_id, $tanggal_dikembalikan, $alat_conditions);
            
            // 6. Update tabel pengembalian utama
            $db->table('pengembalian')->where('id_pengembalian', $id)->update([
                'tanggal_dikembalikan' => $tanggal_dikembalikan,
                'denda_telat' => $fine_result['late_fine'],
                'total_denda' => $fine_result['total_fine'],
                'keterangan' => $this->request->getPost('catatan')
            ]);
            
            // 7. Update tabel detail pengembalian & TERAPKAN STOK BARU
            foreach ($alat_details as $alat) {
                $alat_id = $alat['id_alat'];
                $kondisi = $alat_conditions[$alat_id];
                
                // Update detail
                $db->table('detail_pengembalian')
                   ->where(['id_pengembalian' => $id, 'id_alat' => $alat_id])
                   ->update([
                       'kondisi_baik' => $kondisi['baik'],
                       'kondisi_rusak_ringan' => $kondisi['rusak_ringan'],
                       'kondisi_rusak_berat' => $kondisi['rusak_berat'],
                       'kondisi_hilang' => $kondisi['hilang'],
                       'denda_kerusakan' => $fine_result['damage_fines'][$alat_id] ?? 0,
                       'keterangan' => $this->request->getPost('catatan'),
                       'updated_at' => date('Y-m-d H:i:s')
                   ]);
                   
                // Tambahkan stok berdasarkan input yang baru
                $builder = $db->table('alat')->where('id_alat', $alat_id);
                if ($kondisi['baik'] > 0) $builder->set('stok', 'stok + ' . $kondisi['baik'], false);
                if ($kondisi['rusak_ringan'] > 0) $builder->set('stok_rusak_ringan', 'stok_rusak_ringan + ' . $kondisi['rusak_ringan'], false);
                if ($kondisi['rusak_berat'] > 0) $builder->set('stok_rusak_berat', 'stok_rusak_berat + ' . $kondisi['rusak_berat'], false);
                if ($kondisi['hilang'] > 0) $builder->set('stok_hilang', 'stok_hilang + ' . $kondisi['hilang'], false);
                $builder->update();
            }
            
            $db->transComplete(); // Selesaikan transaksi
            
            if ($db->transStatus() === false) {
                throw new \Exception('Gagal memproses transaksi database');
            }
            
            // (Opsional) Log aktivitas
            if (method_exists($this, 'logActivity')) {
                $this->logActivity("Mengubah data pengembalian #" . str_pad($id, 4, '0', STR_PAD_LEFT));
            }
            
            return redirect()->to(base_url('admin/returns'))->with('success', 'Data pengembalian berhasil diperbarui.');
            
        } catch (\Exception $e) {
            $db->transRollback(); // Batalkan semua kueri jika ada yang gagal
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui pengembalian: ' . $e->getMessage());
        }
    }

    private function getAlatDetailsForPengembalian($peminjaman_id)
    {
        $db = \Config\Database::connect();
        return $db->table('detail_peminjaman dp')
            ->select('dp.*, a.nama_alat, a.kondisi, k.nama_kategori')
            ->join('alat a', 'a.id_alat = dp.id_alat', 'left')
            ->join('kategori k', 'k.id_kategori = a.id_kategori', 'left')
            ->where('dp.id_peminjaman', $peminjaman_id)
            ->get()
            ->getResultArray();
    }
    
    private function getMonthsList()
    {
        $db = \Config\Database::connect();
        return $db->table('pengembalian')
            ->select("DATE_FORMAT(tanggal_dikembalikan, '%Y-%m') as bulan")
            ->groupBy("DATE_FORMAT(tanggal_dikembalikan, '%Y-%m')")
            ->orderBy('tanggal_dikembalikan', 'DESC')
            ->get()
            ->getResultArray();
    }
    
    private function calculatePenalty($dueDate, $returnDate, $kondisi_alat_values = [])
    {
        // Hitung denda keterlambatan
        $telat_hari = floor((strtotime($returnDate) - strtotime($dueDate)) / (60 * 60 * 24));
        $denda_keterlambatan = max(0, $telat_hari) * 5000; // 5000 per hari
        
        // Hitung denda kerusakan/kehilangan
        $denda_kerusakan = 0;
        foreach ($kondisi_alat_values as $kondisi) {
            switch ($kondisi) {
                case 'rusak_ringan':
                    $denda_kerusakan += 10000; // 10rb per alat rusak ringan
                    break;
                case 'rusak_berat':
                    $denda_kerusakan += 50000; // 50rb per alat rusak berat
                    break;
                case 'hilang':
                    $denda_kerusakan += 100000; // 100rb per alat hilang
                    break;
            }
        }
        
        $total_denda = $denda_keterlambatan + $denda_kerusakan;
        
        log_message('info', "Perhitungan denda:");
        log_message('info', "- Keterlambatan: {$telat_hari} hari × Rp 5.000 = Rp " . number_format($denda_keterlambatan, 0, ',', '.'));
        log_message('info', "- Kerusakan: Rp " . number_format($denda_kerusakan, 0, ',', '.'));
        log_message('info', "- Total: Rp " . number_format($total_denda, 0, ',', '.'));
        
        return $total_denda;
    }
    
    // Dalam method detail($id) di Returns.php
public function detail($id)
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
    $return = $this->pengembalianModel->getPengembalianWithAlatDetails($id);
    
    if (!$return) {
        return redirect()->to(base_url('admin/returns'))->with('error', 'Data pengembalian tidak ditemukan!');
    }
    
    // Ambil detail peminjaman untuk mendapatkan jumlah yang dipinjam
    $db = \Config\Database::connect();
    $alat_details = $db->table('detail_peminjaman dp')
        ->select('dp.*, a.nama_alat, a.kondisi as kondisi_alat, k.nama_kategori')
        ->join('alat a', 'a.id_alat = dp.id_alat', 'left')
        ->join('kategori k', 'k.id_kategori = a.id_kategori', 'left')
        ->where('dp.id_peminjaman', $return['id_peminjaman'])
        ->get()
        ->getResultArray();
    
    $data = [
        'title' => 'Detail Pengembalian',
        'user' => [
            'name' => session()->get('admin_name'),
            'username' => session()->get('admin_username')
        ],
        'return' => $return, // Sudah berisi detail_pengembalian dari model
        'alat_details' => $alat_details // Untuk mencocokkan jumlah yang dipinjam
    ];
    
    return view('admin/returns_detail_view', $data);
}
    
    private function getReturnDetails($id)
    {
        $db = \Config\Database::connect();
        return $db->table('pengembalian pg')
            ->select('pg.*, p.id_peminjaman, p.id_user, p.tanggal_pinjam, p.tanggal_kembali, 
                     p.status as status_peminjaman, p.keterangan,
                     u.nama as nama_peminjam, u.username')
            ->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
            ->join('users u', 'u.id_user = p.id_user')
            ->where('pg.id_pengembalian', $id)
            ->get()
            ->getRowArray();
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
        $return = $this->pengembalianModel->find($id);
        
        if (!$return) {
            return redirect()->to(base_url('admin/returns'))->with('error', 'Data pengembalian tidak ditemukan!');
        }
        
        $db = \Config\Database::connect();
        $db->transBegin();
        
        try {
            // Get loan details
            $loan = $this->peminjamanModel->find($return['id_peminjaman']);
            
            if ($loan) {
                // Update loan status back to borrowed
                $this->peminjamanModel->update($loan['id_peminjaman'], ['status' => 'dipinjam']);
                
                // Get alat details and revert stok
                $alatDetails = $this->peminjamanModel->getDetailAlatForPeminjaman($return['id_peminjaman']);
                foreach ($alatDetails as $detail) {
                    // Kurangi stok kembali karena status berubah ke dipinjam
                    $db->table('alat')
                        ->set('stok', 'stok - ' . $detail['jumlah'], false)
                        ->where('id_alat', $detail['id_alat'])
                        ->update();
                }
            }
            
            // Delete the return record
            $this->pengembalianModel->delete($id);
            
            // Log aktivitas
            $this->logActivity('Menghapus data pengembalian ID: ' . $id);
            
            $db->transCommit();
            
            return redirect()->to(base_url('admin/returns'))->with('success', 'Data pengembalian berhasil dihapus!');
            
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Delete return error: ' . $e->getMessage());
            return redirect()->to(base_url('admin/returns'))->with('error', 
                'Gagal menghapus data pengembalian: ' . $e->getMessage());
        }
    }
    
    public function monthlyReport($month = null)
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
        $reportMonth = $month ?: date('Y-m');
        
        $returns = $this->getReturnsData($reportMonth);
        $totalDenda = 0;
        $totalItems = 0;
        
        foreach ($returns as $return) {
            $totalDenda += $return['denda'];
            
            // Calculate total items for this return
            $details = $this->getAlatDetailsForPengembalian($return['id_peminjaman']);
            foreach ($details as $detail) {
                $totalItems += $detail['jumlah'];
            }
        }
        
        $data = [
            'title' => 'Laporan Pengembalian Bulanan',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'returns' => $returns,
            'reportMonth' => $reportMonth,
            'totalDenda' => $totalDenda,
            'totalReturns' => count($returns),
            'totalItems' => $totalItems
        ];
        
        return view('admin/returns_report_view', $data);
    }
    
    // Method untuk mendapatkan informasi peminjaman berdasarkan ID (AJAX)
    public function getLoanInfo($id)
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
        $loan = $this->peminjamanModel->getPeminjamanById($id);
        
        if (!$loan) {
            return $this->response->setJSON([
                'success' => false, 
                'message' => 'Peminjaman tidak ditemukan'
            ]);
        }
        
        // Get alat details
        $alatDetails = [];
        if (isset($loan['details'])) {
            foreach ($loan['details'] as $detail) {
                $alatDetails[] = [
                    'id_alat' => $detail['id_alat'],
                    'nama_alat' => $detail['nama_alat'],
                    'jumlah' => $detail['jumlah'],
                    'kondisi' => $detail['kondisi'] ?? 'baik'
                ];
            }
        }
        
        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'id_peminjaman' => $loan['id_peminjaman'],
                'nama_peminjam' => $loan['nama_peminjam'],
                'tanggal_pinjam' => $loan['tanggal_pinjam'],
                'tanggal_kembali' => $loan['tanggal_kembali'],
                'alat_details' => $alatDetails
            ]
        ]);
    }
    
    private function logActivity($activity)
    {
        $db = \Config\Database::connect();
        $db->table('log_aktivitas')
            ->insert([
                'id_user' => session()->get('admin_id'),
                'aktivitas' => $activity,
                'waktu' => date('Y-m-d H:i:s')
            ]);
    }

  // File: Returns.php (tambahkan fungsi ini di dalam class Returns)

/**
 * Export data pengembalian ke PDF
 */
public function exportPDF()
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
    try {
        // Get filter parameter
        $monthFilter = $this->request->getGet('month');
        
        // Get returns data based on filter
        $returns = $this->getReturnsData($monthFilter);
        
        // Get stats - gunakan total_denda, bukan denda
        $totalReturns = count($returns);
        $totalPenalty = array_sum(array_column($returns, 'total_denda')); // Ubah dari 'denda' ke 'total_denda'
        $ontimeReturns = count(array_filter($returns, function($return) {
            return ($return['total_denda'] ?? 0) == 0; // Ubah dari 'denda' ke 'total_denda'
        }));
        $lateReturns = $totalReturns - $ontimeReturns;
        
        // Data untuk view PDF
        $data = [
            'title' => 'Laporan Pengembalian Alat',
            'returns' => $returns,
            'total_returns' => $totalReturns,
            'total_penalty' => $totalPenalty,
            'ontime_returns' => $ontimeReturns,
            'late_returns' => $lateReturns,
            'month_filter' => $monthFilter ? date('F Y', strtotime($monthFilter . '-01')) : 'Semua Bulan',
            'tanggal_cetak' => date('d F Y H:i:s'),
            'admin_name' => session()->get('admin_name')
        ];
        
        // Load DOMPDF
        $options = new \Dompdf\Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Helvetica');
        
        $dompdf = new \Dompdf\Dompdf($options);
        
        // Set paper size to landscape
        $dompdf->setPaper('A4', 'landscape');
        
        // Load HTML content from view
        $html = view('admin/returns_pdf_view', $data);
        
        // Load HTML to DOMPDF
        $dompdf->loadHtml($html);
        
        // Render PDF
        $dompdf->render();
        
        // Log activity
        $this->logActivity('Export PDF laporan pengembalian - ' . $data['month_filter']);
        
        // Output PDF
        $dompdf->stream("laporan_pengembalian_" . date('Y-m-d_H-i-s') . ".pdf", [
            "Attachment" => true
        ]);
        
    } catch (\Exception $e) {
        log_message('error', 'Error exporting PDF: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Gagal mengekspor PDF: ' . $e->getMessage());
    }
}


/**
 * Cetak struk pengembalian
 */
public function printReceipt($id)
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
    // Ambil data pengembalian dengan detail
    $return = $this->pengembalianModel->getPengembalianWithAlatDetails($id);
    
    if (!$return) {
        return redirect()->back()->with('error', 'Data pengembalian tidak ditemukan');
    }
    
    // Data untuk view
    $data = [
        'title' => 'Cetak Struk Pengembalian',
        'return' => $return,
        'user' => [
            'name' => session()->get('admin_name'),
            'username' => session()->get('admin_username')
        ],
        'admin_name' => session()->get('admin_name'),
        'institution_name' => 'SISTEM PEMINJAMAN ALAT',
        'institution_address' => 'Jl. Pendidikan No. 123, Kota',
        'institution_phone' => '(021) 12345678'
    ];
    
    return view('admin/return_print_receipt', $data);
}
/**
 * Fungsi untuk mengubah angka menjadi terbilang
 */
private function terbilang($angka)
{
    $angka = abs($angka);
    $baca = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
    
    $terbilang = "";
    if ($angka < 12) {
        $terbilang = " " . $baca[$angka];
    } elseif ($angka < 20) {
        $terbilang = $this->terbilang($angka - 10) . " belas";
    } elseif ($angka < 100) {
        $terbilang = $this->terbilang($angka / 10) . " puluh" . $this->terbilang($angka % 10);
    } elseif ($angka < 200) {
        $terbilang = " seratus" . $this->terbilang($angka - 100);
    } elseif ($angka < 1000) {
        $terbilang = $this->terbilang($angka / 100) . " ratus" . $this->terbilang($angka % 100);
    } elseif ($angka < 2000) {
        $terbilang = " seribu" . $this->terbilang($angka - 1000);
    } elseif ($angka < 1000000) {
        $terbilang = $this->terbilang($angka / 1000) . " ribu" . $this->terbilang($angka % 1000);
    } elseif ($angka < 1000000000) {
        $terbilang = $this->terbilang($angka / 1000000) . " juta" . $this->terbilang($angka % 1000000);
    }
    
    return trim($terbilang);
}

/**
     * Halaman pembayaran denda
     */
    public function pay($return_id)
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
        $payment_info = $this->pengembalianModel->getFinePaymentInfo($return_id);
        
        if (!$payment_info) {
            return redirect()->back()->with('error', 'Data pengembalian tidak ditemukan');
        }
        
        if ($payment_info->total_denda <= 0) {
            return redirect()->back()->with('error', 'Tidak ada denda yang harus dibayar');
        }
        
        if ($payment_info->sisa_denda <= 0) {
            return redirect()->to(base_url('admin/returns'))->with('success', 'Denda sudah lunas');
        }
        
        $data = [
            'title' => 'Pembayaran Denda - Admin',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'payment' => $payment_info,
            'today' => date('Y-m-d')
        ];
        
        return view('admin/payment_view', $data);
    }
    
    /**
     * Proses pembayaran denda (AJAX)
     */
    public function processPayment($return_id)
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
        if (!$this->request->is('ajax')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request'
            ]);
        }
        
        // Validasi input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'jumlah_dibayar' => 'required|numeric|greater_than[0]',
            'metode_pembayaran' => 'required|in_list[tunai,transfer,online]'
        ]);
        
        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validation->getErrors()
            ]);
        }
        
        $jumlah_dibayar = (int)$this->request->getPost('jumlah_dibayar');
        
        // Ambil informasi pengembalian
        $payment_info = $this->pengembalianModel->getFinePaymentInfo($return_id);
        
        if (!$payment_info) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data pengembalian tidak ditemukan'
            ]);
        }
        
        // Validasi jumlah pembayaran
        if ($jumlah_dibayar > $payment_info->sisa_denda) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Jumlah pembayaran melebihi sisa denda (Rp ' . number_format($payment_info->sisa_denda, 0, ',', '.') . ')'
            ]);
        }
        
        // Data pembayaran
        $data = [
            'id_user' => $payment_info->id_user,
            'jumlah_dibayar' => $jumlah_dibayar,
            'metode_pembayaran' => $this->request->getPost('metode_pembayaran'),
            'keterangan' => $this->request->getPost('keterangan'),
            'dibayar_oleh' => session()->get('admin_name')
        ];
        
        try {
            $result = $this->pengembalianModel->processPayment($return_id, $data);
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Pembayaran berhasil diproses',
                'data' => $result,
                'redirect' => base_url('admin/returns')
            ]);
            
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal memproses pembayaran: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Cetak struk pembayaran denda
     */
    public function printPaymentReceipt($return_id)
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
        $payment_info = $this->pengembalianModel->getFinePaymentInfo($return_id);
        
        if (!$payment_info) {
            return redirect()->back()->with('error', 'Data pembayaran tidak ditemukan');
        }
        
        $data = [
            'title' => 'Struk Pembayaran Denda',
            'payment' => $payment_info,
            'admin_name' => session()->get('admin_name'),
            'institution_name' => 'UPT PERPUSTAKAAN',
            'institution_address' => 'Jl. Pendidikan No. 123, Kota',
            'institution_phone' => '(021) 12345678',
            'print_date' => date('d/m/Y H:i:s')
        ];
        
        return view('admin/payment_receipt', $data);
    }
    
    /**
     * Lihat riwayat pembayaran
     */
    public function paymentHistory($return_id)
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
        $payment_info = $this->pengembalianModel->getFinePaymentInfo($return_id);
        
        if (!$payment_info) {
            return redirect()->back()->with('error', 'Data pengembalian tidak ditemukan');
        }
        
        $data = [
            'title' => 'Riwayat Pembayaran Denda',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'payment' => $payment_info,
            'payment_history' => $payment_info->payment_history
        ];
        
        return view('admin/payment_history', $data);
    }
}