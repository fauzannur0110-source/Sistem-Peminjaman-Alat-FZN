<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Peminjaman_model;
use App\Models\Pengembalian_model;
use App\Models\Alat_model;
use App\Models\User_model;
use App\Models\Kategori_model;
use Dompdf\Dompdf;
use Dompdf\Options;

class Laporan extends BaseController
{
    protected $peminjamanModel;
    protected $pengembalianModel;
    protected $alatModel;
    protected $userModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->peminjamanModel = new Peminjaman_model();
        $this->pengembalianModel = new Pengembalian_model();
        $this->alatModel = new Alat_model();
        $this->userModel = new User_model();
        $this->kategoriModel = new Kategori_model();
        
        // Cek login
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('login'));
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
        $data['title'] = 'Laporan';
        $data['user'] = [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
        ];
        
        // Statistik umum untuk ditampilkan di halaman laporan
        $data['stats'] = [
            'total_peminjaman' => $this->peminjamanModel->countAll(),
            'total_pengembalian' => $this->pengembalianModel->countAll(),
            'total_alat' => $this->alatModel->countAll(),
            'total_user' => $this->userModel->where('status', 'aktif')->countAllResults(),
            'total_denda' => $this->pengembalianModel->selectSum('total_denda')->get()->getRow()->total_denda ?? 0
        ];
        
        // Data untuk filter periode
        $data['months'] = $this->getMonthsList();
        $data['years'] = $this->getYearsList();
        $data['kategori'] = $this->kategoriModel->findAll();
        $data['roles'] = [
            ['id_role' => 1, 'nama_role' => 'Admin'],
            ['id_role' => 2, 'nama_role' => 'Petugas'],
            ['id_role' => 3, 'nama_role' => 'Peminjam']
        ];
        
        // Set periode default (bulan ini)
        $data['selected_periode'] = date('Y-m');
        $data['selected_tgl_mulai'] = date('Y-m-01');
        $data['selected_tgl_akhir'] = date('Y-m-t');
        $data['selected_month'] = date('m');
        $data['selected_year'] = date('Y');
        
        return view('admin/laporan_view', $data);
    }
    
    /**
     * API untuk mendapatkan data laporan peminjaman
     */
    public function getLaporanPeminjaman()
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
        $tgl_mulai = $this->request->getGet('tgl_mulai') ?? date('Y-m-01');
        $tgl_akhir = $this->request->getGet('tgl_akhir') ?? date('Y-m-t');
        $status = $this->request->getGet('status') ?? '';
        
        $db = \Config\Database::connect();
        
        $builder = $db->table('peminjaman p')
            ->select('p.*, u.nama as nama_peminjam, u.username, u.kelas,
                     (SELECT COUNT(*) FROM detail_peminjaman dp WHERE dp.id_peminjaman = p.id_peminjaman) as jumlah_item,
                     (SELECT SUM(jumlah) FROM detail_peminjaman dp WHERE dp.id_peminjaman = p.id_peminjaman) as total_alat,
                     (SELECT GROUP_CONCAT(a.nama_alat SEPARATOR ", ") 
                      FROM detail_peminjaman dp 
                      JOIN alat a ON a.id_alat = dp.id_alat 
                      WHERE dp.id_peminjaman = p.id_peminjaman) as daftar_alat')
            ->join('users u', 'u.id_user = p.id_user')
            ->where('p.tanggal_pinjam >=', $tgl_mulai)
            ->where('p.tanggal_pinjam <=', $tgl_akhir);
        
        if (!empty($status)) {
            $builder->where('p.status', $status);
        }
        
        $data = $builder->orderBy('p.tanggal_pinjam', 'DESC')
                       ->get()
                       ->getResultArray();
        
        // Format data untuk response
        foreach ($data as &$row) {
            $row['tanggal_pinjam_formatted'] = date('d/m/Y', strtotime($row['tanggal_pinjam']));
            $row['tanggal_kembali_formatted'] = $row['tanggal_kembali'] ? date('d/m/Y', strtotime($row['tanggal_kembali'])) : '-';
            $row['status_badge'] = $this->getStatusBadge($row['status']);
        }
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $data
        ]);
    }
    
    /**
     * API untuk mendapatkan data laporan alat
     */
    public function getLaporanAlat()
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
        $id_kategori = $this->request->getGet('kategori') ?? '';
        $kondisi = $this->request->getGet('kondisi') ?? '';
        
        $builder = $this->alatModel->select('alat.*, kategori.nama_kategori')
                                   ->join('kategori', 'kategori.id_kategori = alat.id_kategori');
        
        if (!empty($id_kategori)) {
            $builder->where('alat.id_kategori', $id_kategori);
        }
        
        if (!empty($kondisi)) {
            $builder->where('alat.kondisi', $kondisi);
        }
        
        $data = $builder->orderBy('kategori.nama_kategori', 'ASC')
                       ->orderBy('alat.nama_alat', 'ASC')
                       ->findAll();
        
        // Hitung total nilai inventaris
        foreach ($data as &$row) {
            $row['total_nilai'] = $row['harga_beli'] * $row['stok'];
            $row['stok_total'] = $row['stok'] + ($row['stok_rusak_ringan'] ?? 0) + 
                                 ($row['stok_rusak_berat'] ?? 0) + ($row['stok_hilang'] ?? 0);
            $row['kondisi_badge'] = $this->getKondisiBadge($row['kondisi']);
        }
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $data
        ]);
    }
    
    /**
     * API untuk mendapatkan data laporan user
     */
    public function getLaporanUser()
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
        $id_role = $this->request->getGet('role') ?? '';
        $status = $this->request->getGet('status_akun') ?? '';
        
        $builder = $this->userModel->select('users.*, roles.nama_role')
                                   ->join('roles', 'roles.id_role = users.id_role');
        
        if (!empty($id_role)) {
            $builder->where('users.id_role', $id_role);
        }
        
        if (!empty($status)) {
            $builder->where('users.status', $status);
        }
        
        $data = $builder->orderBy('users.nama', 'ASC')
                       ->findAll();
        
        // Hitung statistik peminjaman per user
        $db = \Config\Database::connect();
        foreach ($data as &$row) {
            // Total peminjaman
            $total = $db->table('peminjaman')
                       ->where('id_user', $row['id_user'])
                       ->countAllResults();
            
            // Peminjaman aktif
            $aktif = $db->table('peminjaman')
                       ->where('id_user', $row['id_user'])
                       ->whereIn('status', ['menunggu', 'disetujui', 'dipinjam'])
                       ->countAllResults();
            
            $row['total_peminjaman'] = $total;
            $row['peminjaman_aktif'] = $aktif;
            $row['status_badge'] = $row['status'] == 'aktif' ? 
                '<span class="badge bg-success">Aktif</span>' : 
                '<span class="badge bg-danger">Nonaktif</span>';
        }
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $data
        ]);
    }
    
    /**
     * Export PDF Laporan Peminjaman dengan filter bulanan
     */
    public function exportPDFPeminjaman()
{
    $this->checkAdminAccess();
    
    // Ambil parameter dari GET
    $month = $this->request->getGet('month');
    $year = $this->request->getGet('year');
    $status = $this->request->getGet('status');
    $tgl_mulai = $this->request->getGet('tgl_mulai');
    $tgl_akhir = $this->request->getGet('tgl_akhir');
    
    // Cek apakah menggunakan filter custom tanggal atau bulanan
    if (!empty($tgl_mulai) && !empty($tgl_akhir)) {
        // Mode custom tanggal
        return $this->exportPDFPeminjamanCustom($tgl_mulai, $tgl_akhir, $status);
    } elseif (!empty($month) && !empty($year)) {
        // Mode bulanan
        $tgl_mulai = $year . '-' . $month . '-01';
        $tgl_akhir = date('Y-m-t', strtotime($tgl_mulai));
        $namaBulan = $this->getBulanIndonesia($month);
        
        // Ambil data peminjaman
        $data['laporan'] = $this->getPeminjamanData($tgl_mulai, $tgl_akhir, $status);
        $data['tgl_mulai'] = $tgl_mulai;
        $data['tgl_akhir'] = $tgl_akhir;
        $data['bulan'] = $namaBulan;
        $data['tahun'] = $year;
        $data['status'] = $status;
        $data['title'] = 'Laporan Peminjaman ' . $namaBulan . ' ' . $year;
        $data['user'] = [
            'name' => session()->get('nama') ?? session()->get('admin_name'),
            'role' => 'ADMIN'
        ];
        
        // Hitung statistik
        $data['stats'] = $this->calculateLoanStats($data['laporan']);
        
        // Load view untuk PDF
        $html = view('admin/laporan_peminjaman_pdf', $data);
        
        return $this->generatePDF($html, 'Laporan_Peminjaman_' . $namaBulan . '_' . $year . '.pdf');
    } else {
        // Default: bulan ini
        $tgl_mulai = date('Y-m-01');
        $tgl_akhir = date('Y-m-t');
        $namaBulan = $this->getBulanIndonesia(date('m'));
        $year = date('Y');
        
        $data['laporan'] = $this->getPeminjamanData($tgl_mulai, $tgl_akhir, $status);
        $data['tgl_mulai'] = $tgl_mulai;
        $data['tgl_akhir'] = $tgl_akhir;
        $data['bulan'] = $namaBulan;
        $data['tahun'] = $year;
        $data['status'] = $status;
        $data['title'] = 'Laporan Peminjaman ' . $namaBulan . ' ' . $year;
        $data['user'] = [
            'name' => session()->get('nama') ?? session()->get('admin_name'),
            'role' => 'ADMIN'
        ];
        
        $data['stats'] = $this->calculateLoanStats($data['laporan']);
        
        $html = view('admin/laporan_peminjaman_pdf', $data);
        
        return $this->generatePDF($html, 'Laporan_Peminjaman_' . $namaBulan . '_' . $year . '.pdf');
    }
}
    
    /**
     * Export PDF Laporan Peminjaman dengan filter tanggal custom
     */
    public function exportPDFPeminjamanCustom($tgl_mulai = null, $tgl_akhir = null, $status = '')
    {
        $this->checkAdminAccess();
        
        if ($tgl_mulai === null) {
            $tgl_mulai = $this->request->getGet('tgl_mulai');
        }
        if ($tgl_akhir === null) {
            $tgl_akhir = $this->request->getGet('tgl_akhir');
        }
        if ($status === '' && $this->request->getGet('status')) {
            $status = $this->request->getGet('status');
        }
        
        // Validasi tanggal
        if (empty($tgl_mulai) || empty($tgl_akhir)) {
            $tgl_mulai = date('Y-m-01');
            $tgl_akhir = date('Y-m-t');
        }
        
        // Format tanggal untuk ditampilkan
        $tglMulaiFormatted = date('d/m/Y', strtotime($tgl_mulai));
        $tglAkhirFormatted = date('d/m/Y', strtotime($tgl_akhir));
        
        // Ambil data peminjaman
        $data['laporan'] = $this->getPeminjamanData($tgl_mulai, $tgl_akhir, $status);
        $data['tgl_mulai'] = $tgl_mulai;
        $data['tgl_akhir'] = $tgl_akhir;
        $data['tgl_mulai_formatted'] = $tglMulaiFormatted;
        $data['tgl_akhir_formatted'] = $tglAkhirFormatted;
        $data['status'] = $status;
        $data['title'] = 'Laporan Peminjaman Periode ' . $tglMulaiFormatted . ' - ' . $tglAkhirFormatted;
        $data['user'] = [
            'name' => session()->get('nama') ?? session()->get('admin_name'),
            'role' => 'ADMIN'
        ];
        $data['bulan'] = $tglMulaiFormatted . ' s.d ' . $tglAkhirFormatted;
        $data['tahun'] = '';
        
        // Hitung statistik
        $data['stats'] = $this->calculateLoanStats($data['laporan']);
        
        // Load view untuk PDF
        $html = view('admin/laporan_peminjaman_pdf', $data);
        
        // Output PDF
        $filename = 'Laporan_Peminjaman_' . str_replace('/', '-', $tglMulaiFormatted) . '_sd_' . str_replace('/', '-', $tglAkhirFormatted) . '.pdf';
        return $this->generatePDF($html, $filename);
    }
    
    /**
     * Generate laporan cepat berdasarkan periode
     */
    public function generateLaporanCepat()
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
        $periode = $this->request->getPost('periode');
        $tgl_mulai = $this->request->getPost('tgl_mulai');
        $tgl_akhir = $this->request->getPost('tgl_akhir');
        
        // Tentukan rentang tanggal berdasarkan periode
        switch ($periode) {
            case 'hari_ini':
                $tgl_mulai = date('Y-m-d');
                $tgl_akhir = date('Y-m-d');
                break;
            case 'kemarin':
                $tgl_mulai = date('Y-m-d', strtotime('-1 day'));
                $tgl_akhir = date('Y-m-d', strtotime('-1 day'));
                break;
            case 'minggu_ini':
                $tgl_mulai = date('Y-m-d', strtotime('monday this week'));
                $tgl_akhir = date('Y-m-d', strtotime('sunday this week'));
                break;
            case 'minggu_lalu':
                $tgl_mulai = date('Y-m-d', strtotime('monday last week'));
                $tgl_akhir = date('Y-m-d', strtotime('sunday last week'));
                break;
            case 'bulan_ini':
                $tgl_mulai = date('Y-m-01');
                $tgl_akhir = date('Y-m-t');
                break;
            case 'bulan_lalu':
                $tgl_mulai = date('Y-m-01', strtotime('first day of last month'));
                $tgl_akhir = date('Y-m-t', strtotime('last day of last month'));
                break;
            case 'tahun_ini':
                $tgl_mulai = date('Y-01-01');
                $tgl_akhir = date('Y-12-31');
                break;
        }
        
        // Ambil data untuk semua jenis laporan
        $data = [
            'peminjaman' => $this->getPeminjamanData($tgl_mulai, $tgl_akhir),
            'pengembalian' => $this->getPengembalianData($tgl_mulai, $tgl_akhir),
            'pendapatan_denda' => $this->getPendapatanDenda($tgl_mulai, $tgl_akhir)
        ];
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $data,
            'periode' => $periode,
            'tgl_mulai' => $tgl_mulai,
            'tgl_akhir' => $tgl_akhir
        ]);
    }
    
    /**
     * Helper functions
     */
    private function getPeminjamanData($tgl_mulai, $tgl_akhir, $status = '')
    {
        $db = \Config\Database::connect();
        
        $builder = $db->table('peminjaman p')
            ->select('p.*, u.nama as nama_peminjam, u.kelas, u.username,
                     COUNT(dp.id_detail) as jumlah_item,
                     SUM(dp.jumlah) as total_alat')
            ->join('users u', 'u.id_user = p.id_user')
            ->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman', 'left')
            ->where('p.tanggal_pinjam >=', $tgl_mulai)
            ->where('p.tanggal_pinjam <=', $tgl_akhir)
            ->groupBy('p.id_peminjaman');
        
        if (!empty($status)) {
            $builder->where('p.status', $status);
        }
        
        $results = $builder->orderBy('p.tanggal_pinjam', 'DESC')
                       ->get()
                       ->getResultArray();
        
        // Format data
        foreach ($results as &$row) {
            $row['tanggal_pinjam_formatted'] = date('d/m/Y', strtotime($row['tanggal_pinjam']));
            $row['tanggal_kembali_formatted'] = $row['tanggal_kembali'] ? date('d/m/Y', strtotime($row['tanggal_kembali'])) : '-';
            $row['status_text'] = $this->getStatusText($row['status']);
        }
        
        return $results;
    }
    
    private function getPengembalianData($tgl_mulai, $tgl_akhir)
    {
        $db = \Config\Database::connect();
        
        return $db->table('pengembalian pg')
            ->select('pg.*, p.id_user, u.nama as nama_peminjam,
                     p.tanggal_pinjam, p.tanggal_kembali as tanggal_jatuh_tempo')
            ->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
            ->join('users u', 'u.id_user = p.id_user')
            ->where('pg.tanggal_dikembalikan >=', $tgl_mulai)
            ->where('pg.tanggal_dikembalikan <=', $tgl_akhir)
            ->orderBy('pg.tanggal_dikembalikan', 'DESC')
            ->get()
            ->getResultArray();
    }
    
    private function getPendapatanDenda($tgl_mulai, $tgl_akhir)
    {
        $db = \Config\Database::connect();
        
        return $db->table('pengembalian')
            ->selectSum('total_denda')
            ->where('tanggal_dikembalikan >=', $tgl_mulai)
            ->where('tanggal_dikembalikan <=', $tgl_akhir)
            ->get()
            ->getRow()->total_denda ?? 0;
    }
    
    private function getMonthsList()
    {
        $months = [];
        for ($i = 1; $i <= 12; $i++) {
            $months[] = [
                'value' => str_pad($i, 2, '0', STR_PAD_LEFT),
                'label' => date('F', mktime(0, 0, 0, $i, 1))
            ];
        }
        return $months;
    }
    
    private function getYearsList()
    {
        $currentYear = date('Y');
        $years = [];
        for ($i = $currentYear - 5; $i <= $currentYear + 1; $i++) {
            $years[] = $i;
        }
        return $years;
    }
    
    private function getStatusBadge($status)
    {
        $badges = [
            'menunggu' => '<span class="badge bg-warning text-dark">Menunggu</span>',
            'disetujui' => '<span class="badge bg-info">Disetujui</span>',
            'dipinjam' => '<span class="badge bg-primary">Dipinjam</span>',
            'ditolak' => '<span class="badge bg-danger">Ditolak</span>',
            'selesai' => '<span class="badge bg-success">Selesai</span>'
        ];
        
        return $badges[$status] ?? '<span class="badge bg-secondary">' . ucfirst($status) . '</span>';
    }
    
    private function getStatusText($status)
    {
        $statuses = [
            'menunggu' => 'Menunggu',
            'disetujui' => 'Disetujui',
            'dipinjam' => 'Dipinjam',
            'ditolak' => 'Ditolak',
            'selesai' => 'Selesai'
        ];
        
        return $statuses[$status] ?? ucfirst($status);
    }
    
    private function getKondisiBadge($kondisi)
    {
        $badges = [
            'Baik' => '<span class="badge bg-success">Baik</span>',
            'Rusak Ringan' => '<span class="badge bg-warning text-dark">Rusak Ringan</span>',
            'Rusak Berat' => '<span class="badge bg-danger">Rusak Berat</span>',
            'Hilang' => '<span class="badge bg-dark">Hilang</span>'
        ];
        
        return $badges[$kondisi] ?? '<span class="badge bg-secondary">' . $kondisi . '</span>';
    }
    
    private function getBulanIndonesia($month)
    {
        $bulan = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember'
        ];
        
        return $bulan[$month] ?? $month;
    }

    /**
 * Export PDF Laporan Alat
 */
public function exportPDFAlat()
{
    $this->checkAdminAccess();
    
    $id_kategori = $this->request->getGet('kategori');
    $kondisi = $this->request->getGet('kondisi');
    
    // Ambil data alat dengan filter
    $builder = $this->alatModel->select('alat.*, kategori.nama_kategori')
                               ->join('kategori', 'kategori.id_kategori = alat.id_kategori');
    
    if (!empty($id_kategori) && $id_kategori !== '') {
        $builder->where('alat.id_kategori', $id_kategori);
    }
    
    if (!empty($kondisi) && $kondisi !== '') {
        $builder->where('alat.kondisi', $kondisi);
    }
    
    $data['laporan'] = $builder->orderBy('kategori.nama_kategori', 'ASC')
                               ->orderBy('alat.nama_alat', 'ASC')
                               ->findAll();
    
    // Hitung total nilai inventaris dan statistik
    $total_nilai = 0;
    $total_stok = 0;
    $total_baik = 0;
    $total_rusak_ringan = 0;
    $total_rusak_berat = 0;
    $total_hilang = 0;
    
    foreach ($data['laporan'] as &$row) {
        $row['total_nilai'] = $row['harga_beli'] * $row['stok'];
        $row['stok_total'] = $row['stok'] + ($row['stok_rusak_ringan'] ?? 0) + 
                             ($row['stok_rusak_berat'] ?? 0) + ($row['stok_hilang'] ?? 0);
        $total_nilai += $row['total_nilai'];
        $total_stok += $row['stok'];
        $total_baik += $row['stok'];
        $total_rusak_ringan += $row['stok_rusak_ringan'] ?? 0;
        $total_rusak_berat += $row['stok_rusak_berat'] ?? 0;
        $total_hilang += $row['stok_hilang'] ?? 0;
    }
    
    $data['filter_kategori'] = $id_kategori;
    $data['filter_kondisi'] = $kondisi;
    $data['title'] = 'Laporan Inventaris Alat';
    $data['user'] = [
        'name' => session()->get('nama') ?? session()->get('admin_name'),
        'role' => 'ADMIN'
    ];
    
    // Statistik
    $data['stats'] = [
        'total_alat' => count($data['laporan']),
        'total_stok' => $total_stok,
        'total_nilai' => $total_nilai,
        'total_baik' => $total_baik,
        'total_rusak_ringan' => $total_rusak_ringan,
        'total_rusak_berat' => $total_rusak_berat,
        'total_hilang' => $total_hilang
    ];
    
    // Ambil nama kategori jika ada filter
    if (!empty($id_kategori)) {
        $kategori = $this->kategoriModel->find($id_kategori);
        $data['nama_kategori'] = $kategori['nama_kategori'] ?? 'Semua Kategori';
    } else {
        $data['nama_kategori'] = 'Semua Kategori';
    }
    
    // Kondisi teks
    $kondisi_text = '';
    if (!empty($kondisi)) {
        $kondisi_text = $kondisi;
    } else {
        $kondisi_text = 'Semua Kondisi';
    }
    $data['kondisi_text'] = $kondisi_text;
    
    // Load view untuk PDF
    $html = view('admin/laporan_alat_pdf', $data);
    
    // Output PDF
    $filename = 'Laporan_Alat_' . date('Ymd_His') . '.pdf';
    return $this->generatePDF($html, $filename);
}



/**
 * Export PDF Laporan User
 */
public function exportPDFUser()
{
    $this->checkAdminAccess();
    
    $id_role = $this->request->getGet('role');
    $status = $this->request->getGet('status_akun');
    
    // Ambil data user dengan filter
    $builder = $this->userModel->select('users.*, roles.nama_role')
                               ->join('roles', 'roles.id_role = users.id_role');
    
    if (!empty($id_role) && $id_role !== '') {
        $builder->where('users.id_role', $id_role);
    }
    
    if (!empty($status) && $status !== '') {
        $builder->where('users.status', $status);
    }
    
    $data['laporan'] = $builder->orderBy('users.nama', 'ASC')
                               ->findAll();
    
    // Hitung statistik peminjaman per user
    $db = \Config\Database::connect();
    $total_user = 0;
    $total_peminjaman = 0;
    $total_peminjaman_aktif = 0;
    $user_aktif = 0;
    $user_nonaktif = 0;
    $admin_count = 0;
    $petugas_count = 0;
    $peminjam_count = 0;
    
    foreach ($data['laporan'] as &$row) {
        // Total peminjaman
        $total = $db->table('peminjaman')
                   ->where('id_user', $row['id_user'])
                   ->countAllResults();
        
        // Peminjaman aktif
        $aktif = $db->table('peminjaman')
                   ->where('id_user', $row['id_user'])
                   ->whereIn('status', ['menunggu', 'disetujui', 'dipinjam'])
                   ->countAllResults();
        
        $row['total_peminjaman'] = $total;
        $row['peminjaman_aktif'] = $aktif;
        
        $total_user++;
        $total_peminjaman += $total;
        $total_peminjaman_aktif += $aktif;
        
        if ($row['status'] == 'aktif') {
            $user_aktif++;
        } else {
            $user_nonaktif++;
        }
        
        // Hitung berdasarkan role
        if ($row['nama_role'] == 'Admin') {
            $admin_count++;
        } elseif ($row['nama_role'] == 'Petugas') {
            $petugas_count++;
        } elseif ($row['nama_role'] == 'Peminjam') {
            $peminjam_count++;
        }
    }
    
    $data['filter_role'] = $id_role;
    $data['filter_status'] = $status;
    $data['title'] = 'Laporan User';
    $data['user'] = [
        'name' => session()->get('nama') ?? session()->get('admin_name'),
        'role' => 'ADMIN'
    ];
    
    // Statistik
    $data['stats'] = [
        'total_user' => $total_user,
        'total_peminjaman' => $total_peminjaman,
        'total_peminjaman_aktif' => $total_peminjaman_aktif,
        'user_aktif' => $user_aktif,
        'user_nonaktif' => $user_nonaktif,
        'admin_count' => $admin_count,
        'petugas_count' => $petugas_count,
        'peminjam_count' => $peminjam_count
    ];
    
    // Ambil nama role jika ada filter
    if (!empty($id_role)) {
        $role = $db->table('roles')->where('id_role', $id_role)->get()->getRowArray();
        $data['nama_role'] = $role['nama_role'] ?? 'Semua Role';
    } else {
        $data['nama_role'] = 'Semua Role';
    }
    
    // Status teks
    $status_text = '';
    if (!empty($status)) {
        $status_text = $status == 'aktif' ? 'Aktif' : 'Nonaktif';
    } else {
        $status_text = 'Semua Status';
    }
    $data['status_text'] = $status_text;
    
    // Load view untuk PDF
    $html = view('admin/laporan_user_pdf', $data);
    
    // Output PDF
    $filename = 'Laporan_User_' . date('Ymd_His') . '.pdf';
    return $this->generatePDF($html, $filename);
}


/**
 * API untuk mendapatkan data laporan denda
 */
public function getLaporanDenda()
{
    $this->checkAdminAccess();
    
    $start_date = $this->request->getGet('start_date') ?? date('Y-m-01');
    $end_date = $this->request->getGet('end_date') ?? date('Y-m-t');
    $payment_status = $this->request->getGet('payment_status') ?? '';
    $late_status = $this->request->getGet('late_status') ?? '';
    $id_user = $this->request->getGet('id_user') ?? '';
    $min_fine = $this->request->getGet('min_fine') ?? '';
    $max_fine = $this->request->getGet('max_fine') ?? '';
    
    $reportModel = new \App\Models\Report_model();
    
    $filter = [
        'start_date' => $start_date,
        'end_date' => $end_date,
        'payment_status' => $payment_status,
        'late_status' => $late_status,
        'id_user' => $id_user,
        'min_fine' => $min_fine,
        'max_fine' => $max_fine
    ];
    
    $data = $reportModel->getFineReports($filter);
    
    // Format data untuk response
    foreach ($data as &$row) {
        $row->tanggal_dikembalikan_formatted = date('d/m/Y', strtotime($row->tanggal_dikembalikan));
        $row->tanggal_pinjam_formatted = date('d/m/Y', strtotime($row->tanggal_pinjam));
        $row->tanggal_kembali_formatted = date('d/m/Y', strtotime($row->tanggal_kembali));
        $row->status_pembayaran_label = $this->getPaymentStatusLabel($row->status_pembayaran);
        
        // Format details
        if (!empty($row->details)) {
            foreach ($row->details as &$detail) {
                $detail->nama_alat = htmlspecialchars($detail->nama_alat);
            }
        }
    }
    
    return $this->response->setJSON([
        'success' => true,
        'data' => $data
    ]);
}

/**
 * API untuk mendapatkan statistik denda
 */
public function getDendaStatistics()
{
    $this->checkAdminAccess();
    
    $start_date = $this->request->getGet('start_date') ?? date('Y-m-01');
    $end_date = $this->request->getGet('end_date') ?? date('Y-m-t');
    $id_user = $this->request->getGet('id_user') ?? '';
    
    $reportModel = new \App\Models\Report_model();
    
    $filter = [
        'start_date' => $start_date,
        'end_date' => $end_date,
        'id_user' => $id_user
    ];
    
    $stats = $reportModel->getFineStatistics($filter);
    
    return $this->response->setJSON([
        'success' => true,
        'data' => $stats
    ]);
}

/**
 * API untuk mendapatkan chart data denda
 */
public function getDendaChartData()
{
    $this->checkAdminAccess();
    
    $start_date = $this->request->getGet('start_date') ?? date('Y-m-01');
    $end_date = $this->request->getGet('end_date') ?? date('Y-m-t');
    $chart_type = $this->request->getGet('chart_type') ?? 'daily';
    $id_user = $this->request->getGet('id_user') ?? '';
    
    $reportModel = new \App\Models\Report_model();
    
    $filter = [
        'start_date' => $start_date,
        'end_date' => $end_date,
        'chart_type' => $chart_type,
        'id_user' => $id_user
    ];
    
    $chart_data = $reportModel->getFineChartData($filter);
    
    return $this->response->setJSON([
        'success' => true,
        'data' => $chart_data
    ]);
}

/**
 * Export PDF Laporan Denda
 */
public function exportPDFDenda()
{
    $this->checkAdminAccess();
    
    $start_date = $this->request->getGet('start_date');
    $end_date = $this->request->getGet('end_date');
    $payment_status = $this->request->getGet('payment_status');
    $late_status = $this->request->getGet('late_status');
    $min_fine = $this->request->getGet('min_fine');
    $max_fine = $this->request->getGet('max_fine');
    
    // Validasi tanggal
    if (empty($start_date) || empty($end_date)) {
        $start_date = date('Y-m-01');
        $end_date = date('Y-m-t');
    }
    
    $reportModel = new \App\Models\Report_model();
    
    $filter = [
        'start_date' => $start_date,
        'end_date' => $end_date,
        'payment_status' => $payment_status,
        'late_status' => $late_status,
        'min_fine' => $min_fine,
        'max_fine' => $max_fine
    ];
    
    $data['laporan'] = $reportModel->getFineReports($filter);
    $data['stats'] = $reportModel->getFineStatistics($filter);
    $data['start_date'] = $start_date;
    $data['end_date'] = $end_date;
    $data['start_date_formatted'] = date('d/m/Y', strtotime($start_date));
    $data['end_date_formatted'] = date('d/m/Y', strtotime($end_date));
    $data['periode_text'] = $data['start_date_formatted'] . ' - ' . $data['end_date_formatted'];
    $data['title'] = 'Laporan Denda Periode ' . $data['periode_text'];
    $data['user'] = [
        'name' => session()->get('nama') ?? session()->get('admin_name'),
        'role' => 'ADMIN'
    ];
    
    // Hitung min dan max denda untuk filter info
    $denda_values = array_column($data['laporan'], 'total_denda');
    $data['min_denda'] = !empty($denda_values) ? min($denda_values) : 0;
    $data['max_denda'] = !empty($denda_values) ? max($denda_values) : 0;
    
    // Load view untuk PDF
    $html = view('admin/laporan_denda_pdf', $data);
    
    // Output PDF
    $filename = 'Laporan_Denda_' . date('Ymd_His') . '.pdf';
    return $this->generatePDF($html, $filename);
}

/**
 * Generate PDF helper function
 */
private function generatePDF($html, $filename)
{
    // Konfigurasi DomPDF
    $options = new \Dompdf\Options();
    $options->set('defaultFont', 'Arial');
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);
    $options->set('chroot', realpath(ROOTPATH));
    
    $dompdf = new \Dompdf\Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    
    // Output PDF
    $dompdf->stream($filename, array('Attachment' => 0));
    exit;
}

private function calculateLoanStats($laporan)
{
    return [
        'total_peminjaman' => count($laporan),
        'total_dipinjam' => count(array_filter($laporan, function($item) {
            return $item['status'] == 'dipinjam';
        })),
        'total_selesai' => count(array_filter($laporan, function($item) {
            return $item['status'] == 'selesai';
        })),
        'total_menunggu' => count(array_filter($laporan, function($item) {
            return $item['status'] == 'menunggu';
        })),
        'total_ditolak' => count(array_filter($laporan, function($item) {
            return $item['status'] == 'ditolak';
        }))
    ];
}


/**
 * Helper: Get payment status label
 */
private function getPaymentStatusLabel($status)
{
    $labels = [
        'lunas' => 'LUNAS',
        'sebagian' => 'SEBAGIAN',
        'belum_dibayar' => 'BELUM DIBAYAR'
    ];
    
    return $labels[$status] ?? ucfirst($status);
}

/**
 * Helper: Check admin access
 */
/**
 * Check admin access helper (perbaikan)
 */
private function checkAdminAccess()
{
    if (!session()->get('admin_logged_in') && !session()->get('logged_in')) {
        session()->setFlashdata('error', 'Silakan login terlebih dahulu');
        return redirect()->to(base_url('login'));
    }
    
    return true;
}
}