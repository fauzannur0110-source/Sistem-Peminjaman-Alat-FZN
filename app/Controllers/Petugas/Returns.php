<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\Petugas\Returns_model;

class Returns extends BaseController
{
    protected $model;
    protected $helpers = ['form'];
    
    public function __construct()
    {
        $this->model = new Returns_model();
        
        // Cek apakah user sudah login dan role petugas
        if (!session()->get('petugas_logged_in') || session()->get('petugas_role_id') != 2) {
            return redirect()->to(base_url('petugas/login'));
        }
    }
    
    /**
     * Halaman utama konfirmasi pengembalian
     */
    public function index()
{
    if (!session()->get('petugas_logged_in')) {
        return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
    } elseif (session()->get('petugas_role_id') != 2) {
        return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
    }
    
    // Get filter parameters for completed returns
    $search = $this->request->getGet('search');
    $date_from = $this->request->getGet('date_from');
    $date_to = $this->request->getGet('date_to');
    $show_fines_only = $this->request->getGet('fines_only');
    
    // Get filter parameters for pending confirmations
    $pending_search = $this->request->getGet('pending_search');
    $pending_date_from = $this->request->getGet('pending_date_from');
    $pending_date_to = $this->request->getGet('pending_date_to');
    $pending_late_only = $this->request->getGet('pending_late_only');
    
    // Ambil pengajuan yang menunggu konfirmasi dengan filter
    $pending_confirmations = $this->model->getPendingConfirmationsFiltered(
        $pending_search, 
        $pending_date_from, 
        $pending_date_to, 
        $pending_late_only
    );
    
    // Ambil pengembalian yang sudah selesai
    $completed_returns = $this->model->getCompletedReturns($search, $date_from, $date_to, $show_fines_only);
    
    // Hitung jumlah pengajuan untuk badge
    $pending_count = count($pending_confirmations);
    
    $data = [
        'title' => 'Konfirmasi Pengembalian - Petugas',
        'user' => [
            'name' => session()->get('petugas_name'),
            'username' => session()->get('petugas_username')
        ],
        'returns' => $completed_returns,
        'completed_returns' => $completed_returns,
        'pending_confirmations' => $pending_confirmations,
        'pending_count' => $pending_count,
        'stats' => $this->model->getReturnStats(),
        'total_fines' => $this->model->getTotalFines(),
        // Filter values for pending section
        'pending_search' => $pending_search,
        'pending_date_from' => $pending_date_from,
        'pending_date_to' => $pending_date_to,
        'pending_late_only' => $pending_late_only,
        // Filter values for completed section
        'search' => $search,
        'date_from' => $date_from,
        'date_to' => $date_to,
        'show_fines_only' => $show_fines_only
    ];
    
    return view('petugas/returns_view', $data);
}
    
    /**
     * Tampilkan form konfirmasi pengembalian
     */
    public function confirmForm($loan_id)
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $loan = $this->model->getLoanForReturn($loan_id);
        
        if (!$loan) {
            return redirect()->back()->with('error', 'Peminjaman tidak ditemukan atau sudah dikonfirmasi');
        }
        
        $data = [
            'title' => 'Konfirmasi Pengembalian - Petugas',
            'user' => [
                'name' => session()->get('petugas_name'),
                'username' => session()->get('petugas_username')
            ],
            'loan' => $loan,
            'today' => date('Y-m-d')
        ];
        
        return view('petugas/return_confirm_view', $data);
    }
    
    /**
     * Proses konfirmasi pengembalian dengan multi kondisi
     */
    public function confirm($loan_id)
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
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
        
        // Dapatkan data peminjaman - hanya status 'proses_pengembalian'
        $loan = $this->model->getLoanForReturn($loan_id);
        if (!$loan) {
            $errorMsg = 'Peminjaman tidak ditemukan atau belum diajukan pengembalian oleh peminjam';
            if ($isAjax) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => $errorMsg
                ]);
            }
            return redirect()->back()->with('error', $errorMsg);
        }
        
        // Validasi status peminjaman
        if ($loan->status_peminjaman !== 'proses_pengembalian') {
            $errorMsg = 'Status peminjaman tidak valid untuk dikonfirmasi. Status harus "proses_pengembalian"';
            if ($isAjax) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => $errorMsg
                ]);
            }
            return redirect()->back()->with('error', $errorMsg);
        }
        
        // Kumpulkan kondisi alat dari form (MULTI KONDISI per alat)
        $alat_conditions = [];
        
        if (!empty($loan->alat_details)) {
            foreach ($loan->alat_details as $alat) {
                $alat_id = $alat->id_alat;
                $jumlah_total = $alat->jumlah;
                
                // Ambil input untuk setiap kondisi
                $baik = (int)$this->request->getPost("kondisi_baik_{$alat_id}") ?: 0;
                $rusak_ringan = (int)$this->request->getPost("kondisi_rusak_ringan_{$alat_id}") ?: 0;
                $rusak_berat = (int)$this->request->getPost("kondisi_rusak_berat_{$alat_id}") ?: 0;
                $hilang = (int)$this->request->getPost("kondisi_hilang_{$alat_id}") ?: 0;
                
                // Validasi total jumlah tidak melebihi jumlah yang dipinjam
                $total_kondisi = $baik + $rusak_ringan + $rusak_berat + $hilang;
                
                if ($total_kondisi > $jumlah_total) {
                    $errorMsg = "Total kondisi untuk alat {$alat->nama_alat} melebihi jumlah yang dipinjam ({$jumlah_total})";
                    if ($isAjax) {
                        return $this->response->setJSON([
                            'success' => false,
                            'message' => $errorMsg
                        ]);
                    }
                    return redirect()->back()->with('error', $errorMsg);
                }
                
                if ($total_kondisi < $jumlah_total) {
                    $errorMsg = "Total kondisi untuk alat {$alat->nama_alat} kurang dari jumlah yang dipinjam ({$jumlah_total})";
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
        $fine_result = $this->model->calculateTotalFine($loan_id, $tanggal_dikembalikan, $alat_conditions);
        
        // Data untuk disimpan
        $return_data = [
            'id_peminjaman' => $loan_id,
            'tanggal_dikembalikan' => $tanggal_dikembalikan,
            'keterangan' => $this->request->getPost('catatan')
        ];
        
        try {
            // Proses pengembalian dengan multi kondisi
            $return_id = $this->model->processReturn($return_data, $alat_conditions);
            
            if ($isAjax) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Pengembalian berhasil dikonfirmasi',
                    'data' => [
                        'return_id' => $return_id,
                        'denda_telat' => $fine_result['late_fine'],
                        'denda_kerusakan' => $fine_result['damage_total'],
                        'total_denda' => $fine_result['total_fine'],
                        'rincian_denda' => $fine_result['damage_fines']
                    ],
                    'redirect' => base_url('petugas/returns')
                ]);
            }
            
            $message = 'Pengembalian berhasil dikonfirmasi. ';
            $message .= 'ID Pengembalian: #' . str_pad($return_id, 4, '0', STR_PAD_LEFT);
            $message .= ' | Denda Telat: Rp ' . number_format($fine_result['late_fine'], 0, ',', '.');
            $message .= ' | Denda Kerusakan: Rp ' . number_format($fine_result['damage_total'], 0, ',', '.');
            $message .= ' | Total Denda: Rp ' . number_format($fine_result['total_fine'], 0, ',', '.');
            
            return redirect()->to(base_url('petugas/returns'))
                ->with('success', $message);
                
        } catch (\Exception $e) {
            if ($isAjax) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal mengkonfirmasi pengembalian: ' . $e->getMessage()
                ]);
            }
            return redirect()->back()->with('error', 'Gagal mengkonfirmasi pengembalian: ' . $e->getMessage());
        }
    }
    
    /**
     * Proses konfirmasi pengembalian dengan denda kerusakan (kompatibilitas ke belakang)
     * @deprecated Gunakan confirm() dengan multi kondisi
     */
    public function confirmWithDamage($loan_id)
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        // Redirect ke method confirm dengan pesan
        return redirect()->to(base_url("petugas/returns/confirm-form/{$loan_id}"))
            ->with('info', 'Silakan gunakan form dengan input multi kondisi');
    }
    

    /**
 * Get returns data with complete fine calculation
 * 
 * @param string|null $monthFilter Filter by month (format: Y-m)
 * @return array Returns data with fine and payment information
 */
private function getReturnsData($monthFilter = null)
{
    $db = \Config\Database::connect();
    
    $builder = $db->table('pengembalian pg')
        ->select('pg.*, p.id_peminjaman, p.id_user, p.tanggal_pinjam, p.tanggal_kembali, 
                 p.status_peminjaman, p.keterangan as peminjaman_keterangan,
                 u.nama as nama_peminjam, u.username, u.email,
                 pg.total_denda as denda_total, pg.keterangan as pengembalian_keterangan')
        ->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
        ->join('users u', 'u.id_user = p.id_user')
        ->orderBy('pg.tanggal_dikembalikan', 'DESC');
    
    // Apply month filter if provided
    if ($monthFilter && preg_match('/^\d{4}-\d{2}$/', $monthFilter)) {
        $builder->where("DATE_FORMAT(pg.tanggal_dikembalikan, '%Y-%m') =", $monthFilter);
    }
    
    $returns = $builder->get()->getResultArray();
    
    foreach ($returns as &$return) {
        // Ensure total_denda exists
        $return['total_denda'] = $return['denda_total'] ?? 0;
        
        // Calculate total payments made for this return
        $total_dibayar = $db->table('pembayaran_denda')
            ->select('COALESCE(SUM(jumlah_dibayar), 0) as total')
            ->where('id_pengembalian', $return['id_pengembalian'])
            ->get()
            ->getRow()
            ->total;
        
        $return['total_dibayar'] = (float)$total_dibayar;
        
        // Calculate remaining fine (sisa denda)
        $return['sisa_denda'] = max(0, ($return['total_denda'] ?? 0) - $return['total_dibayar']);
        
        // Determine payment status based on remaining fine
        if ($return['sisa_denda'] <= 0) {
            $return['status_pembayaran'] = 'lunas';
        } elseif ($return['total_dibayar'] > 0) {
            $return['status_pembayaran'] = 'sebagian';
        } else {
            $return['status_pembayaran'] = 'belum_dibayar';
        }
        
        // Get payment history
        $return['payment_history'] = $db->table('pembayaran_denda')
            ->select('*')
            ->where('id_pengembalian', $return['id_pengembalian'])
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();
        
        // Get return details (alat conditions)
        $return['detail_pengembalian'] = $db->table('detail_pengembalian dp')
            ->select('dp.*, a.nama_alat, a.harga_beli, a.kode_alat')
            ->join('alat a', 'a.id_alat = dp.id_alat')
            ->where('dp.id_pengembalian', $return['id_pengembalian'])
            ->get()
            ->getResultArray();
        
        // Get alat details from peminjaman for display purposes
        $return['details'] = $this->getAlatDetailsForPengembalian($return['id_peminjaman']);
        
        // Set display name for alat and kategori
        if (!empty($return['details'])) {
            $firstAlat = $return['details'][0];
            $return['nama_alat'] = $firstAlat['nama_alat'] ?? 'Tidak ada alat';
            $return['nama_kategori'] = $firstAlat['nama_kategori'] ?? 'Tanpa Kategori';
            
            // If multiple items, show summary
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
        
        // Calculate fine breakdown if needed
        $return['fine_breakdown'] = [
            'late_fine' => $return['denda_telat'] ?? 0,
            'damage_fine' => $return['denda_kerusakan'] ?? ($return['total_denda'] ?? 0) - ($return['denda_telat'] ?? 0),
            'total_fine' => $return['total_denda'] ?? 0,
            'paid_amount' => $return['total_dibayar'],
            'remaining_amount' => $return['sisa_denda']
        ];
        
        // Add formatted values for display
        $return['formatted_total_denda'] = 'Rp ' . number_format($return['total_denda'] ?? 0, 0, ',', '.');
        $return['formatted_total_dibayar'] = 'Rp ' . number_format($return['total_dibayar'], 0, ',', '.');
        $return['formatted_sisa_denda'] = 'Rp ' . number_format($return['sisa_denda'], 0, ',', '.');
        
        // Add payment status label for display
        $return['status_pembayaran_label'] = $this->getPaymentStatusLabel($return['status_pembayaran']);
    }
    
    return $returns;
}

/**
 * Get payment status label for display
 * 
 * @param string $status Payment status (lunas/sebagian/belum_dibayar)
 * @return string HTML badge label
 */
private function getPaymentStatusLabel($status)
{
    switch ($status) {
        case 'lunas':
            return '<span class="badge bg-success">Lunas</span>';
        case 'sebagian':
            return '<span class="badge bg-warning">Sebagian</span>';
        case 'belum_dibayar':
            return '<span class="badge bg-danger">Belum Dibayar</span>';
        default:
            return '<span class="badge bg-secondary">Tidak diketahui</span>';
    }
}
    /**
     * Detail pengembalian
     */
    public function detail($id)
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $return = $this->model->getReturnDetail($id);
        
        if (!$return) {
            return redirect()->back()->with('error', 'Data pengembalian tidak ditemukan');
        }
        
        $data = [
            'title' => 'Detail Pengembalian - Petugas',
            'user' => [
                'name' => session()->get('petugas_name'),
                'username' => session()->get('petugas_username')
            ],
            'return' => $return,
            'model' => $this->model // Untuk menggunakan method getKondisiText di view
        ];
        
        return view('petugas/return_detail_view', $data);
    }
    
/**
 * Cetak struk pengembalian
 */
public function print($id)
{
    if (!session()->get('petugas_logged_in')) {
        // Belum login
        return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
    } elseif (session()->get('petugas_role_id') != 2) {
        // Sudah login tapi role-nya bukan petugas
        return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
    }
    $return = $this->model->getReturnDetail($id);
    
    if (!$return) {
        return redirect()->back()->with('error', 'Data pengembalian tidak ditemukan');
    }
    
    $data = [
        'title' => 'Cetak Struk Pengembalian',
        'return' => $return,
        'user' => [
            'name' => session()->get('petugas_name'),
            'username' => session()->get('petugas_username')
        ],
        'petugas_name' => session()->get('petugas_name'),
        'institution_name' => 'SISTEM PEMINJAMAN ALAT',
        'institution_address' => 'Jl. Pendidikan No. 123, Kota',
        'institution_phone' => '(021) 12345678'
    ];
    
    return view('petugas/return_print_receipt', $data);
}

    /**
     * Laporan bulanan
     */
    public function monthlyReport()
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $year = $this->request->getGet('year') ?? date('Y');
        
        $data = [
            'title' => 'Laporan Bulanan - Petugas',
            'user' => [
                'name' => session()->get('petugas_name'),
                'username' => session()->get('petugas_username')
            ],
            'monthly_data' => $this->model->getMonthlyReturns($year),
            'selected_year' => $year,
            'years' => range(date('Y') - 5, date('Y'))
        ];
        
        return view('petugas/returns_monthly_view', $data);
    }

    /**
     * Get loan info for AJAX request
     */
    public function getLoanInfo($loan_id)
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $loan = $this->model->getLoanForReturn($loan_id);
        
        if (!$loan) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Peminjaman tidak ditemukan'
            ]);
        }
        
        return $this->response->setJSON([
            'success' => true,
            'loan' => $loan
        ]);
    }

    /**
     * Hitung denda via AJAX (untuk preview)
     */
    public function calculatePenaltyAjax()
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        if (!$this->request->is('ajax')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request'
            ]);
        }
        
        $loan_id = $this->request->getPost('loan_id');
        $return_date = $this->request->getPost('return_date');
        $alat_conditions_json = $this->request->getPost('alat_conditions');
        
        if (!$loan_id || !$return_date) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data tidak lengkap'
            ]);
        }
        
        // Parse kondisi alat dari JSON jika ada
        $alat_conditions = [];
        if ($alat_conditions_json) {
            $alat_conditions = json_decode($alat_conditions_json, true);
        }
        
        // Hitung total denda
        $fine_result = $this->model->calculateTotalFine($loan_id, $return_date, $alat_conditions);
        
        return $this->response->setJSON([
            'success' => true,
            'late_fine' => $fine_result['late_fine'],
            'formatted_late_fine' => 'Rp ' . number_format($fine_result['late_fine'], 0, ',', '.'),
            'damage_total' => $fine_result['damage_total'],
            'formatted_damage_total' => 'Rp ' . number_format($fine_result['damage_total'], 0, ',', '.'),
            'total_fine' => $fine_result['total_fine'],
            'formatted_total_fine' => 'Rp ' . number_format($fine_result['total_fine'], 0, ',', '.'),
            'hari_terlambat' => $fine_result['hari_terlambat']
        ]);
    }

    /**
     * Hitung denda kerusakan berdasarkan kondisi via AJAX
     */
    public function calculateDamageFineAjax()
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        if (!$this->request->is('ajax')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request'
            ]);
        }
        
        $alat_id = $this->request->getPost('alat_id');
        $jumlah = (int)($this->request->getPost('jumlah') ?: 1);
        $baik = (int)($this->request->getPost('baik') ?: 0);
        $rusak_ringan = (int)($this->request->getPost('rusak_ringan') ?: 0);
        $rusak_berat = (int)($this->request->getPost('rusak_berat') ?: 0);
        $hilang = (int)($this->request->getPost('hilang') ?: 0);
        
        if (!$alat_id) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data tidak lengkap'
            ]);
        }
        
        // Ambil harga alat dari database
        $db = \Config\Database::connect();
        $builder = $db->table('alat');
        $builder->select('harga_beli, nama_alat');
        $builder->where('id_alat', $alat_id);
        $alat = $builder->get()->getRow();
        
        if (!$alat) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Alat tidak ditemukan'
            ]);
        }
        
        $harga = $alat->harga_beli;
        $denda_total = 0;
        $rincian = [];
        
        // Hitung denda untuk setiap kategori
        if ($rusak_ringan > 0) {
            $denda = ($harga * 0.25) * $rusak_ringan;
            $denda_total += $denda;
            $rincian[] = "Rusak Ringan ({$rusak_ringan} item): Rp " . number_format($denda, 0, ',', '.');
        }
        
        if ($rusak_berat > 0) {
            $denda = ($harga * 0.7) * $rusak_berat;
            $denda_total += $denda;
            $rincian[] = "Rusak Berat ({$rusak_berat} item): Rp " . number_format($denda, 0, ',', '.');
        }
        
        if ($hilang > 0) {
            $denda = $harga * $hilang;
            $denda_total += $denda;
            $rincian[] = "Hilang ({$hilang} item): Rp " . number_format($denda, 0, ',', '.');
        }
        
        return $this->response->setJSON([
            'success' => true,
            'denda_total' => $denda_total,
            'formatted_denda' => 'Rp ' . number_format($denda_total, 0, ',', '.'),
            'harga_alat' => $harga,
            'formatted_harga' => 'Rp ' . number_format($harga, 0, ',', '.'),
            'nama_alat' => $alat->nama_alat,
            'rincian' => $rincian,
            'detail' => [
                'baik' => $baik,
                'rusak_ringan' => $rusak_ringan,
                'rusak_berat' => $rusak_berat,
                'hilang' => $hilang
            ]
        ]);
    }

    /**
     * Detail pengajuan pengembalian untuk konfirmasi
     */
    public function detailConfirmation($id_peminjaman)
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $return = $this->model->getConfirmationDetail($id_peminjaman);
        
        if (!$return) {
            return redirect()->back()->with('error', 'Data pengajuan pengembalian tidak ditemukan atau sudah diproses');
        }
        
        $data = [
            'title' => 'Detail Konfirmasi Pengembalian - Petugas',
            'user' => [
                'name' => session()->get('petugas_name'),
                'username' => session()->get('petugas_username')
            ],
            'return' => $return,
            'today' => date('Y-m-d')
        ];
        
        return view('petugas/return_confirmation_detail_view', $data);
    }

    /**
     * Proses konfirmasi pengembalian (AJAX)
     */
    public function processConfirmation($id_peminjaman)
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        if (!$this->request->is('post')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Metode request tidak valid'
            ]);
        }
        
        // Validasi input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'tanggal_dikembalikan' => 'required|valid_date',
            'catatan' => 'permit_empty|max_length[500]'
        ]);
        
        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validation->getErrors()
            ]);
        }
        
        // Dapatkan data pengajuan
        $return = $this->model->getConfirmationDetail($id_peminjaman);
        if (!$return) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data pengajuan tidak ditemukan'
            ]);
        }
        
        // Kumpulkan kondisi alat (MULTI KONDISI)
        $alat_conditions = [];
        if (!empty($return->alat_details)) {
            foreach ($return->alat_details as $alat) {
                $alat_id = $alat->id_alat;
                $jumlah_total = $alat->jumlah;
                
                $baik = (int)$this->request->getPost("kondisi_baik_{$alat_id}") ?: 0;
                $rusak_ringan = (int)$this->request->getPost("kondisi_rusak_ringan_{$alat_id}") ?: 0;
                $rusak_berat = (int)$this->request->getPost("kondisi_rusak_berat_{$alat_id}") ?: 0;
                $hilang = (int)$this->request->getPost("kondisi_hilang_{$alat_id}") ?: 0;
                
                // Validasi total
                $total_kondisi = $baik + $rusak_ringan + $rusak_berat + $hilang;
                
                if ($total_kondisi > $jumlah_total) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => "Total kondisi untuk alat {$alat->nama_alat} melebihi jumlah yang dipinjam ({$jumlah_total})"
                    ]);
                }
                
                if ($total_kondisi < $jumlah_total) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => "Total kondisi untuk alat {$alat->nama_alat} kurang dari jumlah yang dipinjam ({$jumlah_total})"
                    ]);
                }
                
                $alat_conditions[$alat_id] = [
                    'baik' => $baik,
                    'rusak_ringan' => $rusak_ringan,
                    'rusak_berat' => $rusak_berat,
                    'hilang' => $hilang
                ];
            }
        }
        
        // Data untuk disimpan
        $return_data = [
            'tanggal_dikembalikan' => $this->request->getPost('tanggal_dikembalikan'),
            'keterangan' => $this->request->getPost('catatan') . ' | Dikonfirmasi oleh: ' . session()->get('petugas_name')
        ];
        
        try {
            // Proses konfirmasi pengembalian
            $this->model->confirmUserReturn($id_peminjaman, $return_data, $alat_conditions);
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Pengembalian berhasil dikonfirmasi',
                'redirect' => base_url('petugas/returns')
            ]);
            
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal mengkonfirmasi pengembalian: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Tolak pengajuan pengembalian (AJAX)
     */
    public function rejectConfirmation($id_peminjaman)
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        if (!$this->request->is('post')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Metode request tidak valid'
            ]);
        }
        
        $alasan = $this->request->getPost('alasan');
        
        if (empty($alasan)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Alasan penolakan harus diisi'
            ]);
        }
        
        try {
            // Proses penolakan
            $this->model->rejectReturn($id_peminjaman, $alasan);
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Pengajuan pengembalian berhasil ditolak',
                'redirect' => base_url('petugas/returns')
            ]);
            
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal menolak pengajuan: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Mendapatkan statistik pengembalian untuk dashboard (AJAX)
     */
    public function getStatsAjax()
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        if (!$this->request->is('ajax')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request'
            ]);
        }
        
        $stats = $this->model->getAccurateStats();
        
        return $this->response->setJSON([
            'success' => true,
            'stats' => $stats
        ]);
    }

    /**
     * Mendapatkan alat yang paling sering rusak (AJAX)
     */
    public function getMostDamagedToolsAjax()
    {
        if (!session()->get('petugas_logged_in')) {
        // Belum login
        return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
    } elseif (session()->get('petugas_role_id') != 2) {
        // Sudah login tapi role-nya bukan petugas
        return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
    }
        if (!$this->request->is('ajax')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request'
            ]);
        }
        
        $limit = $this->request->getGet('limit') ?? 10;
        $tools = $this->model->getMostDamagedTools($limit);
        
        return $this->response->setJSON([
            'success' => true,
            'tools' => $tools
        ]);
    }

    /**
     * Mendapatkan ringkasan pengembalian per periode (AJAX)
     */
    public function getSummaryAjax()
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        if (!$this->request->is('ajax')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request'
            ]);
        }
        
        $start_date = $this->request->getGet('start_date') ?? date('Y-m-01');
        $end_date = $this->request->getGet('end_date') ?? date('Y-m-t');
        
        $summary = $this->model->getReturnSummary($start_date, $end_date);
        
        return $this->response->setJSON([
            'success' => true,
            'summary' => $summary,
            'start_date' => $start_date,
            'end_date' => $end_date
        ]);
    }

    /**
     * Validasi total kondisi alat via AJAX
     */
    public function validateKondisiAjax()
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        if (!$this->request->is('ajax')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request'
            ]);
        }
        
        $alat_id = $this->request->getPost('alat_id');
        $jumlah_total = (int)$this->request->getPost('jumlah_total');
        $baik = (int)$this->request->getPost('baik') ?: 0;
        $rusak_ringan = (int)$this->request->getPost('rusak_ringan') ?: 0;
        $rusak_berat = (int)$this->request->getPost('rusak_berat') ?: 0;
        $hilang = (int)$this->request->getPost('hilang') ?: 0;
        
        $total = $baik + $rusak_ringan + $rusak_berat + $hilang;
        
        if ($total > $jumlah_total) {
            return $this->response->setJSON([
                'success' => false,
                'message' => "Total melebihi jumlah yang dipinjam ({$jumlah_total})",
                'total' => $total,
                'kelebihan' => $total - $jumlah_total
            ]);
        }
        
        if ($total < $jumlah_total) {
            return $this->response->setJSON([
                'success' => false,
                'message' => "Total kurang dari jumlah yang dipinjam ({$jumlah_total})",
                'total' => $total,
                'kekurangan' => $jumlah_total - $total
            ]);
        }
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Valid',
            'total' => $total
        ]);
    }

     /**
     * Halaman pembayaran denda
     */
    public function pay($return_id)
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $payment_info = $this->model->getFinePaymentInfo($return_id);
        
        if (!$payment_info) {
            return redirect()->back()->with('error', 'Data pengembalian tidak ditemukan');
        }
        
        if ($payment_info->total_denda <= 0) {
            return redirect()->back()->with('error', 'Tidak ada denda yang harus dibayar');
        }
        
        if ($payment_info->sisa_denda <= 0) {
            return redirect()->to(base_url('petugas/returns'))->with('success', 'Denda sudah lunas');
        }
        
        $data = [
            'title' => 'Pembayaran Denda - Petugas',
            'user' => [
                'name' => session()->get('petugas_name'),
                'username' => session()->get('petugas_username')
            ],
            'payment' => $payment_info,
            'today' => date('Y-m-d')
        ];
        
        return view('petugas/payment_view', $data);
    }
    
    /**
     * Proses pembayaran denda (AJAX)
     */
    public function processPayment($return_id)
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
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
        $payment_info = $this->model->getFinePaymentInfo($return_id);
        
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
            'dibayar_oleh' => session()->get('petugas_name')
        ];
        
        try {
            $result = $this->model->processPayment($return_id, $data);
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Pembayaran berhasil diproses',
                'data' => $result,
                'redirect' => base_url('petugas/returns')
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
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $payment_info = $this->model->getFinePaymentInfo($return_id);
        
        if (!$payment_info) {
            return redirect()->back()->with('error', 'Data pembayaran tidak ditemukan');
        }
        
        $data = [
            'title' => 'Struk Pembayaran Denda',
            'payment' => $payment_info,
            'petugas_name' => session()->get('petugas_name'),
            'institution_name' => 'UPT PERPUSTAKAAN',
            'institution_address' => 'Jl. Pendidikan No. 123, Kota',
            'institution_phone' => '(021) 12345678',
            'print_date' => date('d/m/Y H:i:s')
        ];
        
        return view('petugas/payment_receipt', $data);
    }
}