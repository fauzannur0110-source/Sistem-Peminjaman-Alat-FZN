<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\Petugas\Loans_model;

class Loans extends BaseController
{
    protected $model;
    
    public function __construct()
    {
        $this->model = new Loans_model();
        
        // Cek apakah user sudah login dan role petugas
        if (!session()->get('petugas_logged_in') || session()->get('petugas_role_id') != 2) {
            return redirect()->to(base_url('petugas/login'));
        }
    }
    
    public function index()
    {
        if (!session()->get('petugas_logged_in')) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        
        $status = $this->request->getGet('status');
        $search = $this->request->getGet('search');
        $date_from = $this->request->getGet('date_from');
        $date_to = $this->request->getGet('date_to');
        
        $data = [
            'title' => 'Konfirmasi Peminjaman - Petugas',
            'user' => [
                'name' => session()->get('petugas_name'),
                'username' => session()->get('petugas_username')
            ],
            'loans' => $this->model->getAllLoans($status, $search, $date_from, $date_to),
            'stats' => $this->model->getLoanStats(),
            'statuses' => [
                'all' => 'Semua Status',
                'menunggu' => 'Menunggu',
                'disetujui' => 'Disetujui',
                'dipinjam' => 'Dipinjam',
                'selesai' => 'Selesai'
            ],
            'selected_status' => $status ?? 'all',
            'search' => $search,
            'date_from' => $date_from,
            'date_to' => $date_to
        ];
        
        return view('petugas/loans_view', $data);
    }
    
    /**
     * Halaman konfirmasi peminjaman dengan form persetujuan jumlah
     */
    public function confirm($id)
    {
        if (!session()->get('petugas_logged_in')) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu!');
        } elseif (session()->get('petugas_role_id') != 2) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak!');
        }
        
        $loan = $this->model->getLoanDetail($id);
        
        if (!$loan) {
            return redirect()->to('petugas/loans')->with('error', 'Peminjaman tidak ditemukan');
        }
        
        // Validasi status harus 'menunggu'
        if ($loan->status != 'menunggu') {
            return redirect()->to('petugas/loans')->with('error', 'Peminjaman ini sudah diproses sebelumnya');
        }
        
        $data = [
            'title' => 'Konfirmasi Peminjaman - Petugas',
            'user' => [
                'name' => session()->get('petugas_name'),
                'username' => session()->get('petugas_username')
            ],
            'loan' => $loan
        ];
        
        return view('petugas/loan_confirm_view', $data);
    }
    
    /**
     * Proses persetujuan dengan jumlah yang dapat diubah
     */
    public function processApproval($id)
    {
        if (!session()->get('petugas_logged_in')) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu!');
        } elseif (session()->get('petugas_role_id') != 2) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak!');
        }
        
        $loan = $this->model->getLoanDetail($id);
        
        if (!$loan) {
            return redirect()->to('petugas/loans')->with('error', 'Peminjaman tidak ditemukan');
        }
        
        if ($loan->status != 'menunggu') {
            return redirect()->to('petugas/loans')->with('error', 'Peminjaman ini sudah diproses');
        }
        
        $approved_details = $this->request->getPost('approved_jumlah');
        $rejection_reason = $this->request->getPost('rejection_reason');
        $action = $this->request->getPost('action');
        
        $db = \Config\Database::connect();
        $db->transBegin();
        
        try {
            if ($action == 'reject_all') {
                // Tolak semua peminjaman
                $this->model->updateLoanStatus($id, 'ditolak');
                $this->model->updateLoan($id, ['keterangan' => $rejection_reason ?? 'Peminjaman ditolak oleh petugas']);
                
                $this->logActivity(session()->get('petugas_id'), 'REJECT_ALL', 'Menolak seluruh peminjaman ID: ' . $id, $id);
                
                $db->transCommit();
                return redirect()->to('petugas/loans')->with('success', 'Seluruh peminjaman telah ditolak');
            }
            
            // Proses persetujuan dengan jumlah yang disesuaikan
            $total_approved = 0;
            $has_approval = false;
            
            foreach ($loan->details as $detail) {
                $approved_qty = isset($approved_details[$detail->id_detail]) ? (int)$approved_details[$detail->id_detail] : 0;
                
                if ($approved_qty > $detail->jumlah) {
                    $db->transRollback();
                    return redirect()->back()->withInput()->with('error', 'Jumlah yang disetujui untuk ' . $detail->nama_alat . ' melebihi jumlah yang diajukan');
                }
                
                if ($approved_qty < 0) {
                    $db->transRollback();
                    return redirect()->back()->withInput()->with('error', 'Jumlah yang disetujui tidak boleh negatif');
                }
                
                if ($approved_qty > 0) {
                    $has_approval = true;
                    $total_approved += $approved_qty;
                    
                    // Cek stok alat yang tersedia
                    $stock_check = $this->checkStockAvailability($detail->id_alat, $approved_qty);
                    if (!$stock_check['available']) {
                        $db->transRollback();
                        return redirect()->back()->withInput()->with('error', 'Stok ' . $detail->nama_alat . ' tidak mencukupi. Stok tersedia: ' . $stock_check['stock'] . ', Diminta: ' . $approved_qty);
                    }
                    
                    // Update jumlah di detail_peminjaman
                    $db->table('detail_peminjaman')
                        ->where('id_detail', $detail->id_detail)
                        ->update(['jumlah' => $approved_qty]);
                    
                    // Catat log untuk alat yang disetujui
                    $this->logActivity(session()->get('petugas_id'), 'APPROVE_ITEM', 
                        'Menyetujui ' . $approved_qty . ' dari ' . $detail->jumlah . ' unit ' . $detail->nama_alat . ' (ID: ' . $id . ')', $id);
                } else {
                    // Jumlah 0 -> tidak disetujui, catat log
                    $this->logActivity(session()->get('petugas_id'), 'REJECT_ITEM', 
                        'Menolak ' . $detail->jumlah . ' unit ' . $detail->nama_alat . ' (ID: ' . $id . ')', $id);
                }
            }
            
            if (!$has_approval) {
                $db->transRollback();
                return redirect()->back()->withInput()->with('error', 'Tidak ada alat yang disetujui. Silakan pilih setidaknya satu alat atau pilih "Tolak Semua"');
            }
            
            // Hapus detail_peminjaman yang jumlahnya 0
            $db->table('detail_peminjaman')
                ->where('id_peminjaman', $id)
                ->where('jumlah', 0)
                ->delete();
            
            // Update status peminjaman menjadi 'disetujui'
            $this->model->updateLoanStatus($id, 'disetujui');
            
            // UPDATE: Generate QR Code Token untuk pengambilan barang
            // Cek apakah kolom qr_code_token ada sebelum generate
            $columns = $db->getFieldNames('peminjaman');
            if (in_array('qr_code_token', $columns)) {
                $this->generateQrToken($id);
                $this->logActivity(session()->get('petugas_id'), 'GENERATE_QR', 'Membuat QR Code untuk peminjaman ID: ' . $id, $id);
            }
            
            // Update keterangan jika ada
            if (!empty($rejection_reason)) {
                $current_loan = $this->model->getLoanDetail($id);
                $new_keterangan = ($current_loan->keterangan ?? '') . "\n" . $rejection_reason;
                $this->model->updateLoan($id, ['keterangan' => $new_keterangan]);
            }
            
            $db->transCommit();
            
            $message = 'Peminjaman berhasil disetujui dengan ' . $total_approved . ' unit alat';
            
            // Tambahkan info QR Code jika berhasil digenerate
            if (in_array('qr_code_token', $columns)) {
                $message .= ' QR Code pengambilan telah dibuat.';
            }
            
            return redirect()->to('petugas/loans')->with('success', $message);
            
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
   /**
     * Cek ketersediaan stok
     */
    private function checkStockAvailability($alat_id, $requested_qty)
    {
        $db = \Config\Database::connect();
        
        // Hitung stok yang sedang dipinjam (status disetujui/dipinjam)
        $builder = $db->table('detail_peminjaman dp');
        $builder->select('SUM(dp.jumlah) as borrowed');
        $builder->join('peminjaman p', 'p.id_peminjaman = dp.id_peminjaman');
        $builder->where('dp.id_alat', $alat_id);
        $builder->whereIn('p.status', ['disetujui', 'dipinjam']);
        $borrowed = $builder->get()->getRow()->borrowed ?? 0;
        
        // Ambil stok alat
        $alat = $db->table('alat')->where('id_alat', $alat_id)->get()->getRow();
        $available_stock = ($alat->stok ?? 0) - $borrowed;
        
        return [
            'available' => $available_stock >= $requested_qty,
            'stock' => $available_stock,
            'total_stok' => $alat->stok ?? 0,
            'borrowed' => $borrowed
        ];
    }
    
    /**
     * Fungsi untuk menyetujui peminjaman (dari menunggu ke disetujui) - LEGACY
     * Tetap dipertahankan untuk kompatibilitas
     */
    public function approve($id)
    {
        if (!session()->get('petugas_logged_in')) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        
        try {
            $loan = $this->model->getLoanDetail($id);
            
            if (!$loan) {
                return redirect()->back()->with('error', 'Peminjaman tidak ditemukan');
            }
            
            if ($loan->status != 'menunggu') {
                return redirect()->back()->with('error', 'Peminjaman tidak dalam status menunggu konfirmasi');
            }
            
            $result = $this->model->updateLoanStatus($id, 'disetujui');
            
            if ($result) {
                $this->logActivity(session()->get('petugas_id'), 'MENYETUJUI_PEMINJAMAN', 'Menyetujui peminjaman ID: ' . $id, $id);
                return redirect()->to('petugas/loans')->with('success', 'Peminjaman berhasil disetujui');
            } else {
                return redirect()->back()->with('error', 'Gagal menyetujui peminjaman');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * Fungsi untuk memproses peminjaman (dari disetujui ke dipinjam)
     */
    public function process($id)
    {
        if (!session()->get('petugas_logged_in')) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu!');
        } elseif (session()->get('petugas_role_id') != 2) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak!');
        }
        
        try {
            $loan = $this->model->getLoanDetail($id);
            
            if (!$loan) {
                return redirect()->back()->with('error', 'Peminjaman tidak ditemukan');
            }
            
            if (!in_array($loan->status, ['menunggu', 'disetujui'])) {
                return redirect()->back()->with('error', 'Peminjaman tidak dapat diproses. Status saat ini: ' . $loan->status);
            }
            
            // Cek stok sebelum memproses
            $db = \Config\Database::connect();
            foreach ($loan->details as $detail) {
                $stock_check = $this->checkStockAvailability($detail->id_alat, $detail->jumlah);
                if (!$stock_check['available']) {
                    return redirect()->back()->with('error', 'Stok ' . $detail->nama_alat . ' tidak mencukupi. Stok tersedia: ' . $stock_check['stock']);
                }
            }
            
            $result = $this->model->updateLoanStatus($id, 'dipinjam');
            
            if ($result) {
                $this->logActivity(session()->get('petugas_id'), 'PROCESS_LOAN', 'Memproses peminjaman ID: ' . $id, $id);
                return redirect()->back()->with('success', 'Peminjaman berhasil diproses. Alat sudah bisa diambil.');
            } else {
                return redirect()->back()->with('error', 'Gagal memproses peminjaman');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * Fungsi untuk membatalkan peminjaman
     */
    public function cancel($id)
    {
        if (!session()->get('petugas_logged_in')) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu!');
        } elseif (session()->get('petugas_role_id') != 2) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak!');
        }
        
        try {
            $loan = $this->model->getLoanDetail($id);
            
            if (!$loan) {
                return redirect()->back()->with('error', 'Peminjaman tidak ditemukan');
            }
            
            if (!in_array($loan->status, ['menunggu', 'disetujui'])) {
                return redirect()->back()->with('error', 'Peminjaman tidak dapat dibatalkan. Status saat ini: ' . $loan->status);
            }
            
            $result = $this->model->updateLoanStatus($id, 'dibatalkan');
            
            if ($result) {
                $this->logActivity(session()->get('petugas_id'), 'CANCEL_LOAN', 'Membatalkan peminjaman ID: ' . $id, $id);
                return redirect()->back()->with('success', 'Peminjaman berhasil dibatalkan');
            } else {
                return redirect()->back()->with('error', 'Gagal membatalkan peminjaman');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * Fungsi untuk menolak peminjaman
     */
    public function reject($id)
    {
        if (!session()->get('petugas_logged_in')) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu!');
        } elseif (session()->get('petugas_role_id') != 2) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak!');
        }
        
        try {
            $loan = $this->model->getLoanDetail($id);
            
            if (!$loan) {
                return redirect()->back()->with('error', 'Peminjaman tidak ditemukan');
            }
            
            if ($loan->status != 'menunggu') {
                return redirect()->back()->with('error', 'Peminjaman tidak dalam status menunggu');
            }
            
            $result = $this->model->updateLoanStatus($id, 'ditolak');
            
            if ($result) {
                $this->logActivity(session()->get('petugas_id'), 'REJECT_LOAN', 'Menolak peminjaman ID: ' . $id, $id);
                return redirect()->back()->with('success', 'Peminjaman berhasil ditolak');
            } else {
                return redirect()->back()->with('error', 'Gagal menolak peminjaman');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * Fungsi untuk melihat detail peminjaman
     */
    public function detail($id)
    {
        if (!session()->get('petugas_logged_in')) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu!');
        } elseif (session()->get('petugas_role_id') != 2) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak!');
        }
        
        $loan = $this->model->getLoanDetail($id);
        
        if (!$loan) {
            return redirect()->to('petugas/loans')->with('error', 'Peminjaman tidak ditemukan');
        }
        
        $data = [
            'title' => 'Detail Peminjaman - Petugas',
            'user' => [
                'name' => session()->get('petugas_name'),
                'username' => session()->get('petugas_username')
            ],
            'loan' => $loan
        ];
        
        return view('petugas/loan_detail_view', $data);
    }
    
     /**
     * Helper function: Log aktivitas
     */
    private function logActivity($user_id, $action, $description, $loan_id = null)
    {
        $db = \Config\Database::connect();
        
        if ($db->tableExists('log_aktivitas')) {
            $data = [
                'id_user' => $user_id,
                'aktivitas' => $action . ': ' . $description,
                'waktu' => date('Y-m-d H:i:s')
            ];
            
            try {
                return $db->table('log_aktivitas')->insert($data);
            } catch (\Exception $e) {
                log_message('error', 'Gagal insert log aktivitas: ' . $e->getMessage());
                return false;
            }
        }
        return true;
    }
    
    /**
     * Buat tabel log_aktivitas jika belum ada
     */
    private function createLogTable()
    {
        $db = \Config\Database::connect();
        
        $sql = "CREATE TABLE IF NOT EXISTS `log_aktivitas` (
            `id_log` int(11) NOT NULL AUTO_INCREMENT,
            `id_user` int(11) DEFAULT NULL,
            `aktivitas` text DEFAULT NULL,
            `waktu` timestamp NOT NULL DEFAULT current_timestamp(),
            PRIMARY KEY (`id_log`),
            KEY `id_user` (`id_user`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
        
        try {
            $db->query($sql);
            return true;
        } catch (\Exception $e) {
            log_message('error', 'Gagal membuat tabel log_aktivitas: ' . $e->getMessage());
            return false;
        }
    }


    private function generateQrToken($loan_id)
    {
        $db = \Config\Database::connect();
        
        // Cek apakah kolom sudah ada
        $columns = $db->getFieldNames('peminjaman');
        if (!in_array('qr_code_token', $columns)) {
            log_message('warning', 'Kolom qr_code_token belum ada di tabel peminjaman');
            return null;
        }
        
        // Generate token 8 karakter (mudah diketik)
        // Karakter yang mudah dibedakan (tanpa 0, O, I, l, 1)
        $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $token = '';
        
        for ($i = 0; $i < 8; $i++) {
            $token .= $characters[random_int(0, strlen($characters) - 1)];
        }
        
        // Pastikan token unik
        $exists = $db->table('peminjaman')
            ->where('qr_code_token', $token)
            ->where('id_peminjaman !=', $loan_id)
            ->countAllResults();
        
        if ($exists > 0) {
            // Regenerate dengan kombinasi berbeda
            $token = '';
            for ($i = 0; $i < 8; $i++) {
                $token .= $characters[random_int(0, strlen($characters) - 1)];
            }
        }
        
        $expiry = date('Y-m-d H:i:s', strtotime('+7 days'));
        
        try {
            $db->table('peminjaman')
                ->where('id_peminjaman', $loan_id)
                ->update([
                    'qr_code_token' => $token,
                    'qr_token_expiry' => $expiry
                ]);
            
            return $token;
        } catch (\Exception $e) {
            log_message('error', 'Gagal generate QR token: ' . $e->getMessage());
            return null;
        }
    }

}