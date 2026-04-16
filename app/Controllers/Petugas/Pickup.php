<?php

namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\Petugas\Loans_model;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;

class Pickup extends BaseController
{
    protected $loanModel;
    
    public function __construct()
    {
        $this->loanModel = new Loans_model();
        
        // Cek login
        if (!session()->get('petugas_logged_in') || session()->get('petugas_role_id') != 2) {
            return redirect()->to(base_url('login'))->with('error', 'Akses ditolak!');
        }
    }
    
    /**
     * Halaman utama untuk scan QR Code
     */
    public function index()
    {
        $data = [
            'title' => 'Konfirmasi Pengambilan Barang',
            'user' => [
                'name' => session()->get('petugas_name'),
                'username' => session()->get('petugas_username')
            ],
        ];
        
        return view('petugas/pickup_scan', $data);
    }
    
    /**
 * Proses scan QR Code dan menampilkan detail peminjaman
 * Mendukung input token case-insensitive
 */
public function scanQr()
{
    $token = trim($this->request->getPost('qr_token'));
    
    if (empty($token)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'QR Code tidak valid'
        ]);
    }
    
    // Convert ke uppercase untuk case-insensitive matching
    $token = strtoupper($token);
    
    $db = \Config\Database::connect();
    
    // Cari peminjaman berdasarkan token (case-insensitive)
    $loan = $db->table('peminjaman p')
        ->select('p.*, u.nama as nama_peminjam, u.email, u.no_hp, u.kelas, u.nisn')
        ->join('users u', 'u.id_user = p.id_user')
        ->where('UPPER(p.qr_code_token)', $token)
        ->where('p.status_pengambilan', 'belum')
        ->whereIn('p.status', ['disetujui', 'dipinjam'])
        ->get()
        ->getRow();
    
    if (!$loan) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'QR Code tidak ditemukan atau sudah digunakan'
        ]);
    }
    
    // Cek expired token
    if (isset($loan->qr_token_expiry) && !empty($loan->qr_token_expiry) && strtotime($loan->qr_token_expiry) < time()) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'QR Code sudah kadaluarsa (token berlaku 7 hari)'
        ]);
    }
    
    // Ambil detail alat yang dipinjam
    $details = $db->table('detail_peminjaman dp')
        ->select('dp.*, a.nama_alat, a.kondisi, a.stok')
        ->join('alat a', 'a.id_alat = dp.id_alat')
        ->where('dp.id_peminjaman', $loan->id_peminjaman)
        ->get()
        ->getResult();
    
    return $this->response->setJSON([
        'success' => true,
        'loan' => $loan,
        'details' => $details
    ]);
}
    
    /**
     * Proses konfirmasi pengambilan barang
     */
    public function confirmPickup()
    {
        $loan_id = $this->request->getPost('loan_id');
        $ambil_details = $this->request->getPost('ambil_details');
        $kondisi_details = $this->request->getPost('kondisi_details');
        
        if (!$loan_id || empty($ambil_details)) {
            return redirect()->back()->with('error', 'Data tidak lengkap');
        }
        
        $db = \Config\Database::connect();
        $db->transBegin();
        
        try {
            // Update jumlah yang diambil per detail
            foreach ($ambil_details as $detail_id => $jumlah_ambil) {
                $jumlah_ambil = (int)$jumlah_ambil;
                $kondisi = $kondisi_details[$detail_id] ?? 'baik';
                
                if ($jumlah_ambil > 0) {
                    // Update detail_peminjaman
                    $db->table('detail_peminjaman')
                        ->where('id_detail', $detail_id)
                        ->update([
                            'jumlah_diambil' => $jumlah_ambil,
                            'kondisi_saat_diambil' => $kondisi
                        ]);
                }
            }
            
            // Update status peminjaman
            $db->table('peminjaman')
                ->where('id_peminjaman', $loan_id)
                ->update([
                    'status' => 'dipinjam',
                    'tanggal_diambil' => date('Y-m-d H:i:s'),
                    'id_petugas_ambil' => session()->get('petugas_id'),
                    'status_pengambilan' => 'sudah'
                ]);
            
            // Catat log aktivitas
            $db->table('log_aktivitas')->insert([
                'id_user' => session()->get('petugas_id'),
                'aktivitas' => 'KONFIRMASI_PENGAMBILAN: Pengambilan barang untuk peminjaman ID: ' . $loan_id,
                'waktu' => date('Y-m-d H:i:s')
            ]);
            
            $db->transCommit();
            
            return redirect()->to('petugas/pickup/receipt/' . $loan_id)
                ->with('success', 'Pengambilan barang berhasil dikonfirmasi');
                
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
   /**
 * Cetak resi pengambilan
 */
public function receipt($loan_id)
{
    $db = \Config\Database::connect();
    
    // Ambil data peminjaman
    $loan = $db->table('peminjaman p')
        ->select('p.*, u.nama as nama_peminjam, u.email, u.no_hp, u.kelas, u.nisn, 
                  petugas.nama as nama_petugas')
        ->join('users u', 'u.id_user = p.id_user')
        ->join('users petugas', 'petugas.id_user = p.id_petugas_ambil', 'left')
        ->where('p.id_peminjaman', $loan_id)
        ->get()
        ->getRow();
    
    if (!$loan) {
        return redirect()->to('petugas/pickup')->with('error', 'Data tidak ditemukan');
    }
    
    // Ambil detail alat yang diambil
    $details = $db->table('detail_peminjaman dp')
        ->select('dp.*, a.nama_alat, a.harga_beli')
        ->join('alat a', 'a.id_alat = dp.id_alat')
        ->where('dp.id_peminjaman', $loan_id)
        ->where('dp.jumlah_diambil >', 0)
        ->get()
        ->getResult();
    
    $data = [
        'title' => 'Resi Pengambilan Barang',
        'user' => [
                'name' => session()->get('petugas_name'),
                'username' => session()->get('petugas_username')
        ],
        'loan' => $loan,
        'details' => $details,
        'qrCode' => '', // Kosongkan QR code
        'tanggal_cetak' => date('d/m/Y H:i:s')
    ];
    
    return view('petugas/pickup_receipt', $data);
}
    
    /**
 * Generate QR Code image sebagai base64 (Simple version - tanpa library tambahan)
 */
private function generateQrCodeImage($data)
{
    // Gunakan API Google Charts (gratis, tanpa install library)
    $qrData = urlencode($data);
    $qrUrl = "https://chart.googleapis.com/chart?chs=200x200&cht=qr&chl={$qrData}&choe=UTF-8";
    
    // Download image dari URL
    $qrImage = @file_get_contents($qrUrl);
    
    if ($qrImage !== false) {
        return 'data:image/png;base64,' . base64_encode($qrImage);
    }
    
    // Fallback: Gunakan quickchart.io
    $fallbackUrl = "https://quickchart.io/qr?text=" . urlencode($data) . "&size=200";
    $fallbackImage = @file_get_contents($fallbackUrl);
    
    if ($fallbackImage !== false) {
        return 'data:image/png;base64,' . base64_encode($fallbackImage);
    }
    
    // Jika semua gagal, return placeholder
    return '';
}
    
    /**
     * Cari peminjaman berdasarkan ID atau nama peminjam (manual)
     */
    public function searchLoan()
    {
        $keyword = $this->request->getGet('keyword');
        
        if (empty($keyword)) {
            return redirect()->to('petugas/pickup');
        }
        
        $db = \Config\Database::connect();
        
        $loans = $db->table('peminjaman p')
            ->select('p.id_peminjaman, p.tanggal_pinjam, p.tanggal_kembali, p.status, 
                      u.nama as nama_peminjam, u.email, u.kelas')
            ->join('users u', 'u.id_user = p.id_user')
            ->where('p.status_pengambilan', 'belum')
            ->whereIn('p.status', ['disetujui', 'dipinjam'])
            ->groupStart()
                ->like('p.id_peminjaman', $keyword)
                ->orLike('u.nama', $keyword)
                ->orLike('u.nisn', $keyword)
            ->groupEnd()
            ->orderBy('p.tanggal_pinjam', 'DESC')
            ->get()
            ->getResult();
        
        $data = [
            'title' => 'Cari Peminjaman - Pengambilan Barang',
            'user' => [
                'name' => session()->get('petugas_name'),
                'username' => session()->get('petugas_username')
            ],
            'loans' => $loans,
            'keyword' => $keyword
        ];
        
        return view('petugas/pickup_search', $data);
    }
}