<?php

namespace App\Controllers\Peminjam;

use App\Controllers\BaseController;

class Loans extends BaseController
{
    protected $session;
    protected $db;

    public function __construct()
    {
        $this->session = session();
        $this->db = \Config\Database::connect();
        
        // Cek login peminjam
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'));
        }
    }

    /**
     * Cek apakah peminjam memiliki denda yang belum dibayar
     */
    private function checkOutstandingDenda($userId)
    {
        // Query untuk mengecek denda yang belum dibayar
        $query = $this->db->table('pengembalian p')
            ->select('SUM(p.total_denda) as total_denda')
            ->join('peminjaman pj', 'p.id_peminjaman = pj.id_peminjaman')
            ->where('pj.id_user', $userId)
            ->where('p.status_pembayaran !=', 'lunas')
            ->where('p.total_denda >', 0)
            ->get();
        
        $result = $query->getRowArray();
        $totalDenda = $result['total_denda'] ?? 0;
        
        // Cek juga dari tabel pembayaran_denda untuk sisa denda
        $query2 = $this->db->table('pembayaran_denda pd')
            ->select('SUM(pd.sisa_denda) as sisa_denda')
            ->join('pengembalian p', 'pd.id_pengembalian = p.id_pengembalian')
            ->join('peminjaman pj', 'p.id_peminjaman = pj.id_peminjaman')
            ->where('pj.id_user', $userId)
            ->where('pd.status !=', 'lunas')
            ->get();
        
        $result2 = $query2->getRowArray();
        $sisaDenda = $result2['sisa_denda'] ?? 0;
        
        return [
            'has_outstanding' => ($totalDenda > 0 || $sisaDenda > 0),
            'total_denda' => $totalDenda + $sisaDenda
        ];
    }

    /**
     * Cek apakah peminjam memiliki peminjaman aktif yang belum dikembalikan
     */
    private function checkActiveLoans($userId)
    {
        $query = $this->db->table('peminjaman')
            ->where('id_user', $userId)
            ->whereIn('status', ['disetujui', 'dipinjam'])
            ->countAllResults();
        
        return $query;
    }

    public function create()
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        
        $cart = $this->session->get('cart') ?? [];
        
        if (empty($cart)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Keranjang kosong'
            ]);
        }
        
        // Validasi data dari form
        $validation = \Config\Services::validation();
        $validation->setRules([
            'tanggal_pinjam' => 'required|valid_date',
            'tanggal_kembali' => 'required|valid_date'
        ]);
        
        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data tidak valid',
                'errors' => $validation->getErrors()
            ]);
        }
        
        $id_user = $this->session->get('peminjam_id_user');
        if (!$id_user) {
            $id_user = $this->session->get('id_user');
        }
        if (!$id_user) {
            $id_user = $this->session->get('user_id');
        }

        if (!$id_user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Sesi pengguna tidak valid. Silakan login kembali.'
            ]);
        }
        
        if (!$id_user) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Sesi pengguna tidak valid. Silakan login kembali.'
            ]);
        }
        
        // ========== FITUR PEMBATASAN PEMINJAMAN ==========
        
        // 1. Cek denda yang belum dibayar
        $dendaStatus = $this->checkOutstandingDenda($id_user);
        if ($dendaStatus['has_outstanding']) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Anda masih memiliki denda sebesar Rp ' . number_format($dendaStatus['total_denda'], 0, ',', '.') . 
                           ' yang belum dibayar. Silakan lunasi denda terlebih dahulu untuk dapat melakukan peminjaman baru.',
                'denda' => $dendaStatus['total_denda'],
                'redirect' => base_url('peminjam/denda')
            ]);
        }
        
        // 2. Batasi maksimal peminjaman aktif
        $maxActiveLoans = 3;
        $activeLoans = $this->checkActiveLoans($id_user);
        if ($activeLoans >= $maxActiveLoans) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Anda sudah memiliki ' . $activeLoans . ' peminjaman aktif. Maksimal peminjaman aktif adalah ' . $maxActiveLoans . ' item.'
            ]);
        }
        
        // 3. Validasi tanggal (tidak boleh meminjam di masa lalu)
        $tanggalPinjam = $this->request->getPost('tanggal_pinjam');
        $tanggalKembali = $this->request->getPost('tanggal_kembali');
        
        if (strtotime($tanggalPinjam) < strtotime(date('Y-m-d'))) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Tanggal pinjam tidak boleh kurang dari hari ini.'
            ]);
        }
        
        // ========== VALIDASI DURASI BERDASARKAN HARGA ALAT ==========
        $toolsModel = new \App\Models\Peminjam\Tools_model();
        $durationValidation = $toolsModel->validateLoanDuration($tanggalPinjam, $tanggalKembali, $cart);
        
        if (!$durationValidation['valid']) {
            // Kirim informasi tentang batas maksimal yang diizinkan
            return $this->response->setJSON([
                'success' => false,
                'message' => $durationValidation['message'],
                'max_allowed_days' => $durationValidation['max_allowed'],
                'error_type' => 'duration_exceeded',
                'suggested_return_date' => date('Y-m-d', strtotime($tanggalPinjam . ' + ' . $durationValidation['max_allowed'] . ' days'))
            ]);
        }
        
        // ========== PROSES PEMINJAMAN ==========
        
        $db = \Config\Database::connect();
        $db->transBegin();
        
        try {
            // Insert peminjaman
            $peminjamanData = [
                'id_user' => $id_user,
                'tanggal_pinjam' => $tanggalPinjam,
                'tanggal_kembali' => $tanggalKembali,
                'keterangan' => $this->request->getPost('keterangan'),
                'status' => 'menunggu',
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $db->table('peminjaman')->insert($peminjamanData);
            $peminjamanId = $db->insertID();
            
            // Insert detail peminjaman dengan validasi stok
            foreach ($cart as $toolId => $quantity) {
                // Cek stok tersedia
                $tool = $db->table('alat')->where('id_alat', $toolId)->get()->getRowArray();
                
                // Hitung total yang sedang dipinjam
                $dipinjam = $db->table('detail_peminjaman dp')
                    ->select('SUM(dp.jumlah) as total')
                    ->join('peminjaman p', 'dp.id_peminjaman = p.id_peminjaman')
                    ->where('dp.id_alat', $toolId)
                    ->whereIn('p.status', ['disetujui', 'dipinjam'])
                    ->get()
                    ->getRowArray();
                
                $tersedia = ($tool['stok'] ?? 0) - ($dipinjam['total'] ?? 0);
                
                if ($tersedia < $quantity) {
                    throw new \Exception("Stok alat '{$tool['nama_alat']}' tidak mencukupi. Tersedia: {$tersedia}, Diminta: {$quantity}");
                }
                
                $detailData = [
                    'id_peminjaman' => $peminjamanId,
                    'id_alat' => $toolId,
                    'jumlah' => $quantity
                ];
                $db->table('detail_peminjaman')->insert($detailData);
            }
            
            // Clear cart
            $this->session->remove('cart');
            
            $db->transCommit();
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Peminjaman berhasil diajukan. Menunggu persetujuan petugas.',
                'data' => [
                    'id_peminjaman' => $peminjamanId,
                    'duration_info' => $durationValidation
                ]
            ]);
            
        } catch (\Exception $e) {
            $db->transRollback();
            
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Gagal mengajukan peminjaman: ' . $e->getMessage()
            ]);
        }
    }
    // Di dalam file Tools.php, tambahkan method:

public function getToolMaxDuration($id)
{
    if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
        return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
    }
    
    $durationInfo = $this->toolsModel->getToolMaxLoanDuration($id);
    
    return $this->response->setJSON([
        'success' => true,
        'data' => $durationInfo
    ]);
}
}