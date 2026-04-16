<?php
namespace App\Models\Petugas;

use CodeIgniter\Model;

class Reports_model extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    /**
     * Mendapatkan laporan peminjaman dengan filter
     */
    public function getLoansReport($start_date = null, $end_date = null, $status = 'all', $group_by = 'daily')
    {
        $builder = $this->db->table('peminjaman p');
        $builder->select('p.*, u.nama as nama_peminjam, u.id_user, u.kelas,
                         COUNT(DISTINCT dp.id_detail) as total_items,
                         SUM(dp.jumlah) as total_quantity,
                         GROUP_CONCAT(DISTINCT a.nama_alat SEPARATOR ", ") as nama_alat');
        $builder->join('users u', 'u.id_user = p.id_user', 'left');
        $builder->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman', 'left');
        $builder->join('alat a', 'a.id_alat = dp.id_alat', 'left');
        $builder->groupBy('p.id_peminjaman');
        
        // Apply date range filter
        if (!empty($start_date)) {
            $builder->where('p.tanggal_pinjam >=', $start_date);
        }
        
        if (!empty($end_date)) {
            $builder->where('p.tanggal_pinjam <=', $end_date);
        }
        
        // Apply status filter
        if (!empty($status) && $status != 'all') {
            $builder->where('p.status', $status);
        }
        
        $builder->orderBy('p.tanggal_pinjam', 'DESC');
        
        $loans = $builder->get()->getResult();
        
        // Format data untuk export
        foreach ($loans as $loan) {
            if (empty($loan->nama_alat)) {
                $loan->nama_alat = 'Tidak ada alat';
            }
            if ($loan->total_items === null) {
                $loan->total_items = 0;
            }
            if ($loan->total_quantity === null) {
                $loan->total_quantity = 0;
            }
            $loan->tanggal_pinjam_formatted = date('d/m/Y', strtotime($loan->tanggal_pinjam));
            $loan->tanggal_kembali_formatted = $loan->tanggal_kembali ? date('d/m/Y', strtotime($loan->tanggal_kembali)) : '-';
            $loan->status_text = $this->getStatusText($loan->status);
        }
        
        return $loans;
    }

    /**
     * Mendapatkan laporan alat dengan filter
     */
    public function getToolsReport($kategori = 'all', $kondisi = 'all', $sort_by = 'nama_alat', $sort_order = 'ASC')
    {
        $builder = $this->db->table('alat a');
        $builder->select('a.*, k.nama_kategori');
        $builder->join('kategori k', 'k.id_kategori = a.id_kategori', 'left');
        
        // Apply category filter
        if (!empty($kategori) && $kategori != 'all') {
            $builder->where('a.id_kategori', $kategori);
        }
        
        // Apply condition filter
        if (!empty($kondisi) && $kondisi != 'all') {
            $builder->where('a.kondisi', $kondisi);
        }
        
        // Apply sorting
        $allowed_sort = ['nama_alat', 'stok', 'harga_beli', 'kondisi', 'nama_kategori'];
        if (in_array($sort_by, $allowed_sort)) {
            $builder->orderBy($sort_by, $sort_order);
        } else {
            $builder->orderBy('nama_alat', 'ASC');
        }
        
        $tools = $builder->get()->getResult();
        
        // Hitung total stok keseluruhan dan format data
        $total_stok = 0;
        foreach ($tools as $tool) {
            $tool->total_stok = ($tool->stok ?? 0) + ($tool->stok_rusak_ringan ?? 0) + ($tool->stok_rusak_berat ?? 0) + ($tool->stok_hilang ?? 0);
            $tool->total_nilai = ($tool->harga_beli ?? 0) * ($tool->stok ?? 0);
            $total_stok += $tool->total_stok;
        }
        
        return $tools;
    }

    /**
 * Mendapatkan data untuk export PDF Peminjaman
 */
public function getLoansForExport($tgl_mulai, $tgl_akhir, $status = '')
{
    $builder = $this->db->table('peminjaman p')
        ->select('p.*, u.nama as nama_peminjam, u.kelas, u.username,
                 COUNT(dp.id_detail) as jumlah_item,
                 SUM(dp.jumlah) as total_alat,
                 GROUP_CONCAT(DISTINCT a.nama_alat SEPARATOR ", ") as daftar_alat')
        ->join('users u', 'u.id_user = p.id_user')
        ->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman', 'left')
        ->join('alat a', 'a.id_alat = dp.id_alat', 'left')
        ->where('p.tanggal_pinjam >=', $tgl_mulai)
        ->where('p.tanggal_pinjam <=', $tgl_akhir)
        ->groupBy('p.id_peminjaman');
    
    if (!empty($status) && $status != 'all') {
        $builder->where('p.status', $status);
    }
    
    $results = $builder->orderBy('p.tanggal_pinjam', 'DESC')
                   ->get()
                   ->getResult();
    
    foreach ($results as &$row) {
        $row->tanggal_pinjam_formatted = date('d/m/Y', strtotime($row->tanggal_pinjam));
        $row->tanggal_kembali_formatted = $row->tanggal_kembali ? date('d/m/Y', strtotime($row->tanggal_kembali)) : '-';
        $row->status_text = $this->getStatusText($row->status);
        
        // Handle jika tidak ada alat
        if (empty($row->daftar_alat)) {
            $row->daftar_alat = '-';
        }
        if ($row->jumlah_item === null) {
            $row->jumlah_item = 0;
        }
        if ($row->total_alat === null) {
            $row->total_alat = 0;
        }
    }
    
    return $results;
}

    /**
     * Mendapatkan data untuk export PDF Alat
     */
    public function getToolsForExport($id_kategori = '', $kondisi = '')
    {
        $builder = $this->db->table('alat a')
            ->select('a.*, k.nama_kategori')
            ->join('kategori k', 'k.id_kategori = a.id_kategori', 'left');
        
        if (!empty($id_kategori)) {
            $builder->where('a.id_kategori', $id_kategori);
        }
        
        if (!empty($kondisi)) {
            $builder->where('a.kondisi', $kondisi);
        }
        
        $tools = $builder->orderBy('k.nama_kategori', 'ASC')
                        ->orderBy('a.nama_alat', 'ASC')
                        ->get()
                        ->getResult();
        
        $total_nilai = 0;
        foreach ($tools as $tool) {
            $tool->total_stok = ($tool->stok ?? 0) + ($tool->stok_rusak_ringan ?? 0) + 
                               ($tool->stok_rusak_berat ?? 0) + ($tool->stok_hilang ?? 0);
            $tool->total_nilai = ($tool->harga_beli ?? 0) * ($tool->stok ?? 0);
            $total_nilai += $tool->total_nilai;
        }
        
        return ['tools' => $tools, 'total_nilai' => $total_nilai];
    }

    /**
     * Mendapatkan statistik dashboard laporan
     */
    public function getDashboardStats()
    {
        $stats = [];
        
        // Total alat
        $builder = $this->db->table('alat');
        $stats['total_tools'] = $builder->countAllResults();
        
        // Total kategori
        $builder = $this->db->table('kategori');
        $stats['total_categories'] = $builder->countAllResults();
        
        // Total peminjaman (semua status)
        $builder = $this->db->table('peminjaman');
        $stats['total_loans'] = $builder->countAllResults();
        
        // Peminjaman aktif
        $builder = $this->db->table('peminjaman');
        $builder->where('status', 'dipinjam');
        $stats['active_loans'] = $builder->countAllResults();
        
        // Peminjaman menunggu
        $builder = $this->db->table('peminjaman');
        $builder->where('status', 'menunggu');
        $stats['pending_loans'] = $builder->countAllResults();
        
        // Total pengembalian
        $builder = $this->db->table('pengembalian');
        $stats['total_returns'] = $builder->countAllResults();
        
        // Total denda
        $builder = $this->db->table('pengembalian');
        $builder->selectSum('total_denda', 'total_denda');
        $result = $builder->get()->getRow();
        $stats['total_fines'] = $result->total_denda ?? 0;
        
        // Alat dengan stok rendah (<=3)
        $builder = $this->db->table('alat');
        $builder->where('stok <=', 3);
        $stats['low_stock_tools'] = $builder->countAllResults();
        
        // Peminjaman terlambat
        $today = date('Y-m-d');
        $builder = $this->db->table('peminjaman');
        $builder->where('status', 'dipinjam');
        $builder->where('tanggal_kembali <', $today);
        $stats['overdue_loans'] = $builder->countAllResults();
        
        return $stats;
    }

    /**
     * Mendapatkan statistik peminjaman per bulan dalam setahun
     */
    public function getMonthlyStats($year = null)
    {
        if (!$year) {
            $year = date('Y');
        }
        
        $builder = $this->db->table('peminjaman p');
        $builder->select("DATE_FORMAT(p.tanggal_pinjam, '%Y-%m') as bulan, 
                         COUNT(DISTINCT p.id_peminjaman) as total,
                         SUM(CASE WHEN p.status = 'selesai' THEN 1 ELSE 0 END) as selesai,
                         SUM(CASE WHEN p.status = 'dipinjam' THEN 1 ELSE 0 END) as aktif,
                         SUM(CASE WHEN p.status = 'menunggu' THEN 1 ELSE 0 END) as menunggu,
                         SUM(CASE WHEN p.status = 'disetujui' THEN 1 ELSE 0 END) as disetujui,
                         COUNT(DISTINCT dp.id_detail) as total_items");
        $builder->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman', 'left');
        $builder->where('YEAR(p.tanggal_pinjam)', $year);
        $builder->groupBy("DATE_FORMAT(p.tanggal_pinjam, '%Y-%m')");
        $builder->orderBy('bulan', 'ASC');
        
        $result = $builder->get()->getResultArray();
        
        // Format hasil untuk chart
        $monthlyData = [];
        $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        
        for ($i = 1; $i <= 12; $i++) {
            $monthKey = sprintf('%04d-%02d', $year, $i);
            $monthlyData[$months[$i-1]] = [
                'total' => 0,
                'selesai' => 0,
                'aktif' => 0,
                'menunggu' => 0,
                'disetujui' => 0,
                'total_items' => 0,
                'fines' => 0
            ];
        }
        
        foreach ($result as $row) {
            $monthNum = (int)substr($row['bulan'], 5, 2);
            $monthName = $months[$monthNum - 1];
            $monthlyData[$monthName] = [
                'total' => (int)$row['total'],
                'selesai' => (int)$row['selesai'],
                'aktif' => (int)$row['aktif'],
                'menunggu' => (int)$row['menunggu'],
                'disetujui' => (int)$row['disetujui'],
                'total_items' => (int)($row['total_items'] ?? 0),
                'fines' => 0
            ];
        }
        
        // Tambahkan data denda per bulan
        $fineBuilder = $this->db->table('pengembalian pg')
            ->select("DATE_FORMAT(pg.tanggal_dikembalikan, '%Y-%m') as bulan, SUM(pg.total_denda) as total_denda")
            ->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
            ->where('YEAR(pg.tanggal_dikembalikan)', $year)
            ->groupBy("DATE_FORMAT(pg.tanggal_dikembalikan, '%Y-%m')");
        
        $fineResult = $fineBuilder->get()->getResult();
        foreach ($fineResult as $fine) {
            $monthNum = (int)substr($fine->bulan, 5, 2);
            $monthName = $months[$monthNum - 1];
            if (isset($monthlyData[$monthName])) {
                $monthlyData[$monthName]['fines'] = (float)$fine->total_denda;
            }
        }
        
        return $monthlyData;
    }

    /**
     * Mendapatkan top peminjam teraktif
     */
    public function getTopBorrowers($limit = 10)
    {
        $builder = $this->db->table('peminjaman p');
        $builder->select('u.nama, u.id_user, u.username, u.kelas,
                         COUNT(DISTINCT p.id_peminjaman) as jumlah_peminjaman,
                         SUM(CASE WHEN p.status = \'selesai\' THEN 1 ELSE 0 END) as selesai,
                         SUM(CASE WHEN p.status = \'dipinjam\' THEN 1 ELSE 0 END) as aktif,
                         COUNT(DISTINCT dp.id_detail) as total_items');
        $builder->join('users u', 'u.id_user = p.id_user');
        $builder->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman', 'left');
        $builder->groupBy('u.id_user');
        $builder->orderBy('jumlah_peminjaman', 'DESC');
        $builder->limit($limit);
        
        return $builder->get()->getResult();
    }

    /**
     * Mendapatkan alat yang paling sering dipinjam
     */
    public function getMostBorrowedTools($limit = 10)
    {
        $builder = $this->db->table('detail_peminjaman dp');
        $builder->select('a.id_alat, a.nama_alat, k.nama_kategori, a.kondisi,
                         COUNT(DISTINCT dp.id_peminjaman) as jumlah_peminjaman,
                         SUM(dp.jumlah) as total_dipinjam');
        $builder->join('alat a', 'a.id_alat = dp.id_alat');
        $builder->join('kategori k', 'k.id_kategori = a.id_kategori', 'left');
        $builder->groupBy('a.id_alat');
        $builder->orderBy('total_dipinjam', 'DESC');
        $builder->limit($limit);
        
        return $builder->get()->getResult();
    }

    /**
     * Mendapatkan statistik alat per kategori
     */
    public function getCategoryStats()
    {
        $builder = $this->db->table('alat a');
        $builder->select('k.nama_kategori, k.id_kategori,
                         COUNT(a.id_alat) as jumlah_alat,
                         SUM(a.stok) as total_stok,
                         SUM(a.stok_rusak_ringan) as total_rusak_ringan,
                         SUM(a.stok_rusak_berat) as total_rusak_berat,
                         SUM(a.stok_hilang) as total_hilang');
        $builder->join('kategori k', 'k.id_kategori = a.id_kategori', 'right');
        $builder->groupBy('k.id_kategori');
        $builder->orderBy('jumlah_alat', 'DESC');
        
        return $builder->get()->getResult();
    }

    /**
     * Mendapatkan tahun yang tersedia dalam data peminjaman
     */
    public function getAvailableYears()
    {
        $builder = $this->db->table('peminjaman');
        $builder->select('DISTINCT YEAR(tanggal_pinjam) as tahun');
        $builder->orderBy('tahun', 'DESC');
        
        $result = $builder->get()->getResult();
        $years = [];
        
        foreach ($result as $row) {
            $years[] = $row->tahun;
        }
        
        // Jika tidak ada data, tambahkan tahun sekarang
        if (empty($years)) {
            $years[] = date('Y');
        }
        
        return $years;
    }

    /**
     * Mendapatkan daftar kategori untuk filter
     */
    public function getCategories()
    {
        return $this->db->table('kategori')
            ->orderBy('nama_kategori', 'ASC')
            ->get()
            ->getResult();
    }

    /**
     * Helper: Get status text in Indonesian
     */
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

    /**
     * Helper: Get bulan in Indonesian
     */
    public function getBulanIndonesia($month)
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
 * Mendapatkan laporan denda dengan filter
 */
public function getFinesReport($start_date = null, $end_date = null, $status = 'all')
{
    $builder = $this->db->table('pembayaran_denda pd');
    $builder->select('pd.*, p.id_peminjaman, p.tanggal_pinjam, p.tanggal_kembali, 
                     u.nama as nama_peminjam, u.id_user, u.kelas, u.username');
    $builder->join('pengembalian pg', 'pg.id_pengembalian = pd.id_pengembalian');
    $builder->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman');
    $builder->join('users u', 'u.id_user = pd.id_user', 'left');
    
    // Apply date range filter
    if (!empty($start_date)) {
        $builder->where('pd.created_at >=', $start_date . ' 00:00:00');
    }
    
    if (!empty($end_date)) {
        $builder->where('pd.created_at <=', $end_date . ' 23:59:59');
    }
    
    // Apply status filter
    if (!empty($status) && $status != 'all') {
        $builder->where('pd.status', $status);
    }
    
    $builder->orderBy('pd.created_at', 'DESC');
    
    $fines = $builder->get()->getResult();
    
    // Format data untuk export
    foreach ($fines as $fine) {
        $fine->created_at_formatted = date('d/m/Y H:i', strtotime($fine->created_at));
        $fine->tanggal_pinjam_formatted = date('d/m/Y', strtotime($fine->tanggal_pinjam));
        $fine->tanggal_kembali_formatted = $fine->tanggal_kembali ? date('d/m/Y', strtotime($fine->tanggal_kembali)) : '-';
        $fine->status_text = $this->getFineStatusText($fine->status);
        $fine->metode_pembayaran_text = $this->getMetodePembayaranText($fine->metode_pembayaran);
    }
    
    return $fines;
}

/**
 * Mendapatkan statistik denda
 */
public function getFinesStats()
{
    $builder = $this->db->table('pembayaran_denda');
    
    // Total denda yang sudah dibayar
    $total_dibayar = $builder->selectSum('jumlah_dibayar')->get()->getRow()->jumlah_dibayar ?? 0;
    
    // Total sisa denda
    $total_sisa = $builder->selectSum('sisa_denda')->get()->getRow()->sisa_denda ?? 0;
    
    // Total pembayaran (lunas)
    $builder->where('status', 'lunas');
    $total_lunas = $builder->countAllResults();
    
    // Total pembayaran sebagian
    $builder = $this->db->table('pembayaran_denda');
    $builder->where('status', 'sebagian');
    $total_sebagian = $builder->countAllResults();
    
    // Total pembayaran per metode
    $builder = $this->db->table('pembayaran_denda');
    $builder->select('metode_pembayaran, COUNT(*) as jumlah, SUM(jumlah_dibayar) as total');
    $builder->groupBy('metode_pembayaran');
    $metode_stats = $builder->get()->getResult();
    
    return [
        'total_dibayar' => $total_dibayar,
        'total_sisa' => $total_sisa,
        'total_lunas' => $total_lunas,
        'total_sebagian' => $total_sebagian,
        'total_transaksi' => $total_lunas + $total_sebagian,
        'metode_stats' => $metode_stats
    ];
}

/**
 * Mendapatkan data denda untuk export PDF
 */
public function getFinesForExport($start_date, $end_date, $status = '')
{
    $builder = $this->db->table('pembayaran_denda pd');
    $builder->select('pd.*, p.id_peminjaman, p.tanggal_pinjam, p.tanggal_kembali,
                     u.nama as nama_peminjam, u.kelas, u.username');
    $builder->join('pengembalian pg', 'pg.id_pengembalian = pd.id_pengembalian');
    $builder->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman');
    $builder->join('users u', 'u.id_user = pd.id_user', 'left');
    $builder->where('DATE(pd.created_at) >=', $start_date);
    $builder->where('DATE(pd.created_at) <=', $end_date);
    
    if (!empty($status)) {
        $builder->where('pd.status', $status);
    }
    
    $builder->orderBy('pd.created_at', 'DESC');
    
    $results = $builder->get()->getResult();
    
    foreach ($results as &$row) {
        $row->created_at_formatted = date('d/m/Y H:i', strtotime($row->created_at));
        $row->tanggal_pinjam_formatted = date('d/m/Y', strtotime($row->tanggal_pinjam));
        $row->status_text = $this->getFineStatusText($row->status);
        $row->metode_pembayaran_text = $this->getMetodePembayaranText($row->metode_pembayaran);
    }
    
    return $results;
}

/**
 * Helper: Get fine status text
 */
private function getFineStatusText($status)
{
    $statuses = [
        'lunas' => 'Lunas',
        'sebagian' => 'Sebagian',
        'belum_dibayar' => 'Belum Dibayar'
    ];
    
    return $statuses[$status] ?? ucfirst($status);
}

/**
 * Helper: Get metode pembayaran text
 */
private function getMetodePembayaranText($metode)
{
    $metode_text = [
        'tunai' => 'Tunai',
        'transfer' => 'Transfer',
        'lainnya' => 'Lainnya'
    ];
    
    return $metode_text[$metode] ?? ucfirst($metode);
}
}