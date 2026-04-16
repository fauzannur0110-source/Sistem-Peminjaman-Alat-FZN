<?php

namespace App\Controllers\Peminjam;

use App\Controllers\BaseController;
use App\Models\Peminjam\History_model;

class History extends BaseController
{
    protected $historyModel;
    protected $session;

    public function __construct()
    {
        $this->historyModel = new History_model();
        $this->session = session();

        // Cek session peminjam
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'));
        }
    }

    public function index()
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        $userId = $this->session->get('peminjam_id_user');
        
        // Ambil parameter filter dari GET
        $status = $this->request->getGet('status');
        $bulan = $this->request->getGet('bulan');
        $tahun = $this->request->getGet('tahun');
        
        $data = [
            'title' => 'Riwayat Peminjaman',
            'user' => $this->historyModel->getUserData($userId),
            'riwayat' => $this->historyModel->getRiwayatPeminjaman($userId, $status, $bulan, $tahun),
            'total_riwayat' => $this->historyModel->countRiwayatPeminjaman($userId),
            'stats' => $this->historyModel->getHistoryStats($userId),
            'filter_status' => $status,
            'filter_bulan' => $bulan,
            'filter_tahun' => $tahun,
            'breadcrumb' => 'Riwayat Peminjaman'
        ];

        return view('Peminjam/history_view', $data);
    }

    public function cancel($id)
{
    if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
        return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
    }
    $userId = $this->session->get('peminjam_id_user');
    
    // Cek apakah bisa dibatalkan (hanya status menunggu)
    $canCancel = $this->historyModel->canCancelPeminjaman($id, $userId);
    
    if (!$canCancel) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Peminjaman tidak dapat dibatalkan'
        ]);
    }
    
    // Hapus peminjaman beserta detailnya
    $deleted = $this->historyModel->deletePeminjaman($id);
    
    if ($deleted) {
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Peminjaman berhasil dibatalkan dan dihapus'
        ]);
    } else {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Gagal membatalkan peminjaman'
        ]);
    }
}

// Tambahkan fungsi logActivity jika belum ada
private function logActivity($userId, $type, $description)
{
    $db = \Config\Database::connect();
    $db->table('activity_logs')->insert([
        'user_id' => $userId,
        'activity_type' => $type,
        'description' => $description,
        'ip_address' => $this->request->getIPAddress(),
        'user_agent' => $this->request->getUserAgent()->getAgentString(),
        'created_at' => date('Y-m-d H:i:s')
    ]);
}



public function detail($id)
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        $userId = $this->session->get('peminjam_id_user');
        
        // Cek apakah peminjaman milik user ini
        $peminjaman = $this->historyModel->getDetailPeminjaman($id, $userId);
        
        if (!$peminjaman) {
            session()->setFlashdata('error', 'Data peminjaman tidak ditemukan');
            return redirect()->to(base_url('peminjam/riwayat'));
        }
        
        // Dapatkan data pengembalian jika ada
        $pengembalian = $this->historyModel->getDataPengembalian($id);
        
        // Dapatkan detail pengembalian per alat jika sudah dikembalikan
        $detailPengembalian = [];
        if ($pengembalian) {
            $detailPengembalian = $this->historyModel->getDetailPengembalianAlat($id);
        }
        
        // Cek apakah bisa mengajukan pengembalian
        $canAjukan = $this->historyModel->canAjukanPengembalian($id, $userId);
        
        // Cek apakah bisa membatalkan
        $canCancel = $this->historyModel->canCancelPeminjaman($id, $userId);
        
        $data = [
            'title' => 'Detail Peminjaman',
            'user' => $this->historyModel->getUserData($userId),
            'peminjaman' => $peminjaman,
            'detail_alat' => $this->historyModel->getDetailAlatPeminjaman($id),
            'pengembalian' => $pengembalian,
            'detail_pengembalian' => $detailPengembalian,
            'can_ajukan' => $canAjukan,
            'can_cancel' => $canCancel,
            'breadcrumb' => 'Detail Peminjaman'
        ];

        return view('Peminjam/history_detail_view', $data);
    }

// Update fungsi ajukanPengembalian
public function ajukanPengembalian($id)
{
    if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
        return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
    }
    $userId = $this->session->get('peminjam_id_user');
    
    // Cek apakah bisa mengajukan pengembalian
    $canAjukan = $this->historyModel->canAjukanPengembalian($id, $userId);
    
    if (!$canAjukan) {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => 'Pengembalian tidak dapat diajukan. Pastikan status peminjaman adalah "Dipinjam"'
        ]);
    }
    
    // Proses pengajuan pengembalian
    $result = $this->historyModel->ajukanPengembalian($id, $userId);
    
    if ($result['success']) {
        return $this->response->setJSON([
            'status' => 'success',
            'message' => $result['message'],
            'id_pengembalian' => $result['id_pengembalian'] ?? null
        ]);
    } else {
        return $this->response->setJSON([
            'status' => 'error',
            'message' => $result['message']
        ]);
    }
}

// Di App/Controllers/Peminjam/History.php

/**
 * Menampilkan QR Code untuk pengambilan barang
 */
public function qrcode($id)
{
    if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
        return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
    }
    
    $userId = $this->session->get('peminjam_id_user');
    
    // Cek apakah peminjaman milik user ini
    $peminjaman = $this->historyModel->getDetailPeminjaman($id, $userId);
    
    if (!$peminjaman) {
        session()->setFlashdata('error', 'Data peminjaman tidak ditemukan');
        return redirect()->to(base_url('peminjam/riwayat'));
    }
    
    // Cek apakah peminjaman sudah disetujui dan belum diambil
    if (!in_array($peminjaman['status'], ['disetujui', 'dipinjam'])) {
        session()->setFlashdata('error', 'QR Code hanya tersedia untuk peminjaman yang sudah disetujui');
        return redirect()->to(base_url('peminjam/riwayat/detail/' . $id));
    }
    
    // Cek apakah token QR tersedia
    if (empty($peminjaman['qr_code_token'])) {
        session()->setFlashdata('error', 'QR Code belum tersedia. Silakan hubungi petugas.');
        return redirect()->to(base_url('peminjam/riwayat/detail/' . $id));
    }
    
    // Cek apakah token expired
    if (!empty($peminjaman['qr_token_expiry']) && strtotime($peminjaman['qr_token_expiry']) < time()) {
        session()->setFlashdata('error', 'QR Code sudah kadaluarsa. Silakan minta token baru ke petugas.');
        return redirect()->to(base_url('peminjam/riwayat/detail/' . $id));
    }
    
    // Generate QR Code image
    $qrCode = $this->generateQrCodeImage($peminjaman['qr_code_token']);
    
    // Ambil detail alat
    $detailAlat = $this->historyModel->getDetailAlatPeminjaman($id);
    
    $data = [
        'title' => 'QR Code Pengambilan Barang',
        'user' => $this->historyModel->getUserData($userId),
        'peminjaman' => $peminjaman,
        'detail_alat' => $detailAlat,
        'qrCode' => $qrCode,
        'breadcrumb' => 'QR Code'
    ];
    
    return view('Peminjam/qrcode_view', $data);
}

/**
 * Generate QR Code image sebagai base64 (Simple version)
 */
private function generateQrCodeImage($data)
{
    // Gunakan API Google Charts (gratis, tanpa install library)
    $qrData = urlencode($data);
    $qrUrl = "https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl={$qrData}&choe=UTF-8";
    
    // Download image dari URL
    $qrImage = @file_get_contents($qrUrl);
    
    if ($qrImage !== false) {
        return 'data:image/png;base64,' . base64_encode($qrImage);
    }
    
    // Fallback: Gunakan quickchart.io
    $fallbackUrl = "https://quickchart.io/qr?text=" . urlencode($data) . "&size=300";
    $fallbackImage = @file_get_contents($fallbackUrl);
    
    if ($fallbackImage !== false) {
        return 'data:image/png;base64,' . base64_encode($fallbackImage);
    }
    
    // Jika semua gagal, return placeholder
    return '';
}
}