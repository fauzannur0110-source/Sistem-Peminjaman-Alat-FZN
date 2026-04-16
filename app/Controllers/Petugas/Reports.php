<?php
namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use Dompdf\Dompdf;
use Dompdf\Options;

class Reports extends BaseController
{
    protected $reportsModel;
    protected $session;

    public function __construct()
    {
        $this->reportsModel = new \App\Models\Petugas\Reports_model();
        $this->session = \Config\Services::session();
        
        // Cek login
        if (!$this->session->get('logged_in')) {
            return redirect()->to('/login');
        }
        
        // Cek role petugas
        if ($this->session->get('role') != 'petugas') {
            return redirect()->to('/');
        }
    }

    public function index()
    {
        if (!session()->get('petugas_logged_in')) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $data = [
            'title' => 'Laporan Peminjaman & Alat',
            'page' => 'reports',
            'current_year' => date('Y'),
            'current_month' => date('m'),
            'years' => $this->reportsModel->getAvailableYears(),
            'kategori' => $this->reportsModel->getCategories(),
            'user' => [
                'name' => session()->get('petugas_name'),
                'username' => session()->get('petugas_username')
            ]
        ];
        
        return view('petugas/reports_view', $data);
    }

    /**
     * Get laporan peminjaman berdasarkan filter
     */
    public function getLoansReport()
    {
        if (!session()->get('petugas_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }
        
        $request = $this->request->getJSON();
        
        $start_date = $request->start_date ?? null;
        $end_date = $request->end_date ?? null;
        $status = $request->status ?? 'all';
        $group_by = $request->group_by ?? 'daily';
        
        $report = $this->reportsModel->getLoansReport($start_date, $end_date, $status, $group_by);
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $report
        ]);
    }

    /**
     * Get laporan alat berdasarkan filter
     */
    public function getToolsReport()
    {
        if (!session()->get('petugas_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }
        
        $request = $this->request->getJSON();
        
        $kategori = $request->kategori ?? 'all';
        $kondisi = $request->kondisi ?? 'all';
        $sort_by = $request->sort_by ?? 'nama_alat';
        $sort_order = $request->sort_order ?? 'ASC';
        
        $report = $this->reportsModel->getToolsReport($kategori, $kondisi, $sort_by, $sort_order);
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $report
        ]);
    }

    /**
     * Get statistik dashboard laporan
     */
    public function getDashboardStats()
    {
        if (!session()->get('petugas_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }
        
        $stats = $this->reportsModel->getDashboardStats();
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get statistik peminjaman per bulan
     */
    public function getMonthlyStats()
    {
        if (!session()->get('petugas_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }
        
        $year = $this->request->getGet('year') ?? date('Y');
        $stats = $this->reportsModel->getMonthlyStats($year);
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get top borrowers
     */
    public function getTopBorrowers()
    {
        if (!session()->get('petugas_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }
        
        $limit = $this->request->getGet('limit') ?? 10;
        $data = $this->reportsModel->getTopBorrowers($limit);
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Get most borrowed tools
     */
    public function getMostBorrowedTools()
    {
        if (!session()->get('petugas_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }
        
        $limit = $this->request->getGet('limit') ?? 10;
        $data = $this->reportsModel->getMostBorrowedTools($limit);
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Get category stats
     */
    public function getCategoryStats()
    {
        if (!session()->get('petugas_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }
        
        $data = $this->reportsModel->getCategoryStats();
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
 * Export PDF Laporan Peminjaman
 */
public function exportPDFPeminjaman()
{
    if (!session()->get('petugas_logged_in')) {
        return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu!');
    }
    
    // Ambil filter dari GET parameter
    $start_date = $this->request->getGet('start_date');
    $end_date = $this->request->getGet('end_date');
    $status = $this->request->getGet('status') ?? '';
    
    // Jika tidak ada filter tanggal, gunakan bulan ini
    if (empty($start_date) && empty($end_date)) {
        $start_date = date('Y-m-01');
        $end_date = date('Y-m-t');
    }
    
    // Format tanggal untuk ditampilkan
    $start_date_display = date('d/m/Y', strtotime($start_date));
    $end_date_display = date('d/m/Y', strtotime($end_date));
    
    // Ambil data peminjaman
    $laporan = $this->reportsModel->getLoansForExport($start_date, $end_date, $status);
    
    // Hitung statistik
    $stats = [
        'total_peminjaman' => count($laporan),
        'total_dipinjam' => count(array_filter($laporan, function($item) {
            return $item->status == 'dipinjam';
        })),
        'total_selesai' => count(array_filter($laporan, function($item) {
            return $item->status == 'selesai';
        })),
        'total_menunggu' => count(array_filter($laporan, function($item) {
            return $item->status == 'menunggu';
        })),
        'total_ditolak' => count(array_filter($laporan, function($item) {
            return $item->status == 'ditolak';
        }))
    ];
    
    // ========== PERBAIKAN: Tambahkan variabel bulan dan tahun ==========
    $bulan = $this->reportsModel->getBulanIndonesia(date('m', strtotime($start_date)));
    $tahun = date('Y', strtotime($start_date));
    $periode = $bulan . ' ' . $tahun;
    
    $data = [
        'title' => 'Laporan Peminjaman Alat',
        'laporan' => $laporan,
        'start_date' => $start_date_display,
        'end_date' => $end_date_display,
        'periode' => $periode,  // Tambahkan periode lengkap
        'bulan' => $bulan,      // Tambahkan variabel bulan
        'tahun' => $tahun,      // Tambahkan variabel tahun
        'status_filter' => $status ?: 'Semua Status',
        'stats' => $stats,
        'user' => [
            'name' => session()->get('petugas_name'),
            'role' => 'Petugas'
        ]
    ];
    
    // Load view untuk PDF
    $html = view('petugas/laporan_peminjaman_pdf', $data);
    
    // Konfigurasi DomPDF
    $options = new Options();
    $options->set('defaultFont', 'Arial');
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);
    
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    
    // Output PDF
    $filename = 'Laporan_Peminjaman_' . $bulan . '_' . $tahun . '.pdf';
    $dompdf->stream($filename, array('Attachment' => 0));
    exit;
}

    /**
     * Export PDF Laporan Alat
     */
    public function exportPDFAlat()
    {
        if (!session()->get('petugas_logged_in')) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu!');
        }
        
        // Ambil filter dari GET parameter
        $id_kategori = $this->request->getGet('kategori') ?? '';
        $kondisi = $this->request->getGet('kondisi') ?? '';
        
        $result = $this->reportsModel->getToolsForExport($id_kategori, $kondisi);
        $laporan = $result['tools'];
        $total_nilai = $result['total_nilai'];
        
        // Hitung statistik
        $total_stok = 0;
        $total_baik = 0;
        $total_rusak_ringan = 0;
        $total_rusak_berat = 0;
        $total_hilang = 0;
        
        foreach ($laporan as $row) {
            $total_stok += $row->stok ?? 0;
            $total_baik += $row->stok ?? 0;
            $total_rusak_ringan += $row->stok_rusak_ringan ?? 0;
            $total_rusak_berat += $row->stok_rusak_berat ?? 0;
            $total_hilang += $row->stok_hilang ?? 0;
        }
        
        // Ambil nama kategori jika ada filter
        $nama_kategori = 'Semua Kategori';
        if (!empty($id_kategori)) {
            $kategori = $this->reportsModel->getCategories();
            foreach ($kategori as $kat) {
                if ($kat->id_kategori == $id_kategori) {
                    $nama_kategori = $kat->nama_kategori;
                    break;
                }
            }
        }
        
        $kondisi_text = !empty($kondisi) ? $kondisi : 'Semua Kondisi';
        
        $data = [
            'title' => 'Laporan Inventaris Alat',
            'laporan' => $laporan,
            'nama_kategori' => $nama_kategori,
            'kondisi_text' => $kondisi_text,
            'stats' => [
                'total_alat' => count($laporan),
                'total_stok' => $total_stok,
                'total_nilai' => $total_nilai,
                'total_baik' => $total_baik,
                'total_rusak_ringan' => $total_rusak_ringan,
                'total_rusak_berat' => $total_rusak_berat,
                'total_hilang' => $total_hilang
            ],
            'user' => [
                'name' => session()->get('petugas_name'),
                'role' => 'Petugas'
            ]
        ];
        
        // Load view untuk PDF
        $html = view('petugas/laporan_alat_pdf', $data);
        
        // Konfigurasi DomPDF
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        
        // Output PDF
        $filename = 'Laporan_Alat_' . date('Ymd_His') . '.pdf';
        $dompdf->stream($filename, array('Attachment' => 0));
        exit;
    }

    /**
     * Get laporan denda berdasarkan filter
     */
    public function getFinesReport()
    {
        if (!session()->get('petugas_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }
        
        $request = $this->request->getJSON();
        
        $start_date = $request->start_date ?? null;
        $end_date = $request->end_date ?? null;
        $status = $request->status ?? 'all';
        
        $report = $this->reportsModel->getFinesReport($start_date, $end_date, $status);
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $report
        ]);
    }

    /**
     * Get statistik denda
     */
    public function getFinesStats()
    {
        if (!session()->get('petugas_logged_in')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }
        
        $stats = $this->reportsModel->getFinesStats();
        
        return $this->response->setJSON([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Export PDF Laporan Denda
     */
    public function exportPDFDenda()
    {
        if (!session()->get('petugas_logged_in')) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu!');
        }
        
        $start_date = $this->request->getGet('start_date') ?? date('Y-m-01');
        $end_date = $this->request->getGet('end_date') ?? date('Y-m-t');
        $status = $this->request->getGet('status') ?? '';
        
        $laporan = $this->reportsModel->getFinesForExport($start_date, $end_date, $status);
        $stats = $this->reportsModel->getFinesStats();
        
        $data = [
            'title' => 'Laporan Pembayaran Denda',
            'laporan' => $laporan,
            'start_date' => date('d/m/Y', strtotime($start_date)),
            'end_date' => date('d/m/Y', strtotime($end_date)),
            'status' => $status ?: 'Semua Status',
            'stats' => $stats,
            'user' => [
                'name' => session()->get('petugas_name'),
                'role' => 'Petugas'
            ]
        ];
        
        $html = view('petugas/laporan_denda_pdf', $data);
        
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        
        $filename = 'Laporan_Denda_' . date('Ymd_His') . '.pdf';
        $dompdf->stream($filename, array('Attachment' => 0));
        exit;
    }
}