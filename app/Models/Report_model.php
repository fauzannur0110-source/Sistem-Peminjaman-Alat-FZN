<?php
namespace App\Models;

use CodeIgniter\Model;

class Report_model extends Model
{
    protected $db;
    
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }
    
    /**
     * Mendapatkan laporan peminjaman dengan filter
     */
    public function getLoanReports($filter = [])
    {
        $builder = $this->db->table('peminjaman p')
            ->select('p.*, u.nama as peminjam, u.username, u.kelas, u.nisn, r.nama_role,
                     pg.tanggal_dikembalikan, pg.total_denda, pg.denda_telat')
            ->join('users u', 'u.id_user = p.id_user')
            ->join('roles r', 'r.id_role = u.id_role')
            ->join('pengembalian pg', 'pg.id_peminjaman = p.id_peminjaman', 'left')
            ->orderBy('p.tanggal_pinjam', 'DESC');
        
        // Filter by date range
        if (!empty($filter['start_date'])) {
            $builder->where('p.tanggal_pinjam >=', $filter['start_date']);
        }
        if (!empty($filter['end_date'])) {
            $builder->where('p.tanggal_pinjam <=', $filter['end_date']);
        }
        
        // Filter by status
        if (!empty($filter['status'])) {
            if (is_array($filter['status'])) {
                $builder->whereIn('p.status', $filter['status']);
            } else {
                $builder->where('p.status', $filter['status']);
            }
        }
        
        // Filter by user role
        if (!empty($filter['role'])) {
            $builder->where('u.id_role', $filter['role']);
        }
        
        // Filter by user
        if (!empty($filter['id_user'])) {
            $builder->where('p.id_user', $filter['id_user']);
        }
        
        $loans = $builder->get()->getResult();
        
        // Tambahkan detail alat untuk setiap peminjaman
        foreach ($loans as $loan) {
            $loan->details = $this->getLoanDetails($loan->id_peminjaman);
            $loan->total_items = $this->getTotalItems($loan->id_peminjaman);
            $loan->total_quantity = $this->getTotalQuantity($loan->id_peminjaman);
        }
        
        return $loans;
    }
    
    /**
     * Mendapatkan detail alat dari peminjaman
     */
    private function getLoanDetails($peminjaman_id)
    {
        return $this->db->table('detail_peminjaman dp')
            ->select('dp.*, a.nama_alat, a.kondisi as kondisi_alat, a.harga_beli, k.nama_kategori')
            ->join('alat a', 'a.id_alat = dp.id_alat')
            ->join('kategori k', 'k.id_kategori = a.id_kategori', 'left')
            ->where('dp.id_peminjaman', $peminjaman_id)
            ->get()
            ->getResult();
    }
    
    /**
     * Mendapatkan jumlah jenis item yang dipinjam
     */
    private function getTotalItems($peminjaman_id)
    {
        return $this->db->table('detail_peminjaman')
            ->where('id_peminjaman', $peminjaman_id)
            ->countAllResults();
    }
    
    /**
     * Mendapatkan total quantity alat yang dipinjam
     */
    private function getTotalQuantity($peminjaman_id)
    {
        $result = $this->db->table('detail_peminjaman')
            ->selectSum('jumlah')
            ->where('id_peminjaman', $peminjaman_id)
            ->get()
            ->getRow();
        
        return $result->jumlah ?? 0;
    }
    
    /**
     * Mendapatkan laporan pengembalian dengan filter
     */
    public function getReturnReports($filter = [])
    {
        $builder = $this->db->table('pengembalian pg')
            ->select('pg.*, p.tanggal_pinjam, p.tanggal_kembali, p.status as status_peminjaman, 
                     u.nama as peminjam, u.username, u.kelas, u.nisn,
                     DATEDIFF(pg.tanggal_dikembalikan, p.tanggal_kembali) as hari_terlambat')
            ->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
            ->join('users u', 'u.id_user = p.id_user')
            ->orderBy('pg.tanggal_dikembalikan', 'DESC');
        
        // Filter by date range
        if (!empty($filter['start_date'])) {
            $builder->where('pg.tanggal_dikembalikan >=', $filter['start_date']);
        }
        if (!empty($filter['end_date'])) {
            $builder->where('pg.tanggal_dikembalikan <=', $filter['end_date']);
        }
        
        // Filter by user
        if (!empty($filter['id_user'])) {
            $builder->where('p.id_user', $filter['id_user']);
        }
        
        // Filter by fine status
        if (!empty($filter['fine_status'])) {
            if ($filter['fine_status'] == 'with_fine') {
                $builder->where('pg.total_denda >', 0);
            } elseif ($filter['fine_status'] == 'no_fine') {
                $builder->where('pg.total_denda', 0);
            }
        }
        
        $returns = $builder->get()->getResult();
        
        // Tambahkan detail alat untuk setiap pengembalian
        foreach ($returns as $return) {
            $return->details = $this->getReturnDetails($return->id_pengembalian);
        }
        
        return $returns;
    }
    
    /**
     * Mendapatkan detail alat dari pengembalian
     */
    private function getReturnDetails($pengembalian_id)
    {
        return $this->db->table('detail_pengembalian dp')
            ->select('dp.*, a.nama_alat, a.kondisi, a.harga_beli, k.nama_kategori')
            ->join('alat a', 'a.id_alat = dp.id_alat')
            ->join('kategori k', 'k.id_kategori = a.id_kategori', 'left')
            ->where('dp.id_pengembalian', $pengembalian_id)
            ->get()
            ->getResult();
    }
    
    /**
     * Mendapatkan laporan user dengan filter
     */
    public function getUserReports($filter = [])
    {
        $builder = $this->db->table('users u')
            ->select('u.*, r.nama_role, 
                     COUNT(DISTINCT p.id_peminjaman) as total_peminjaman,
                     COUNT(DISTINCT CASE WHEN p.status = "dipinjam" THEN p.id_peminjaman END) as pinjam_aktif,
                     COUNT(DISTINCT CASE WHEN p.status = "selesai" THEN p.id_peminjaman END) as pinjam_selesai,
                     COALESCE(SUM(pg.total_denda), 0) as total_denda,
                     MAX(p.tanggal_pinjam) as terakhir_pinjam')
            ->join('roles r', 'r.id_role = u.id_role')
            ->join('peminjaman p', 'p.id_user = u.id_user', 'left')
            ->join('pengembalian pg', 'pg.id_peminjaman = p.id_peminjaman', 'left')
            ->groupBy('u.id_user')
            ->orderBy('u.created_at', 'DESC');
        
        // Filter by date range (user creation)
        if (!empty($filter['start_date'])) {
            $builder->where('u.created_at >=', $filter['start_date'] . ' 00:00:00');
        }
        if (!empty($filter['end_date'])) {
            $builder->where('u.created_at <=', $filter['end_date'] . ' 23:59:59');
        }
        
        // Filter by role
        if (!empty($filter['role'])) {
            $builder->where('u.id_role', $filter['role']);
        }
        
        // Filter by status
        if (!empty($filter['status'])) {
            $builder->where('u.status', $filter['status']);
        }
        
        return $builder->get()->getResult();
    }
    
    /**
     * Mendapatkan laporan alat dengan filter
     */
    public function getToolReports($filter = [])
    {
        $builder = $this->db->table('alat a')
            ->select('a.*, k.nama_kategori,
                     COUNT(DISTINCT p.id_peminjaman) as total_peminjaman,
                     COUNT(DISTINCT CASE WHEN p.status IN ("disetujui", "dipinjam") THEN p.id_peminjaman END) as sedang_dipinjam,
                     COALESCE(SUM(dp.jumlah), 0) as total_dipinjam,
                     a.stok_rusak_ringan,
                     a.stok_rusak_berat,
                     a.stok_hilang')
            ->join('kategori k', 'k.id_kategori = a.id_kategori', 'left')
            ->join('detail_peminjaman dp', 'dp.id_alat = a.id_alat', 'left')
            ->join('peminjaman p', 'p.id_peminjaman = dp.id_peminjaman', 'left')
            ->groupBy('a.id_alat')
            ->orderBy('a.nama_alat', 'ASC');
        
        // Filter by category
        if (!empty($filter['kategori'])) {
            $builder->where('a.id_kategori', $filter['kategori']);
        }
        
        // Filter by date range
        if (!empty($filter['start_date'])) {
            $builder->where('p.tanggal_pinjam >=', $filter['start_date']);
        }
        if (!empty($filter['end_date'])) {
            $builder->where('p.tanggal_pinjam <=', $filter['end_date']);
        }
        
        // Filter low stock
        if (!empty($filter['low_stock'])) {
            $builder->where('a.stok <=', 3);
        }
        
        return $builder->get()->getResult();
    }
    
    /**
     * Mendapatkan ringkasan laporan
     */
    public function getReportSummary($filter = [])
    {
        $summary = [];
        
        // Total Peminjaman
        $builder = $this->db->table('peminjaman p');
        if (!empty($filter['start_date'])) {
            $builder->where('p.tanggal_pinjam >=', $filter['start_date']);
        }
        if (!empty($filter['end_date'])) {
            $builder->where('p.tanggal_pinjam <=', $filter['end_date']);
        }
        if (!empty($filter['id_user'])) {
            $builder->where('p.id_user', $filter['id_user']);
        }
        $summary['total_loans'] = $builder->countAllResults();
        
        // Peminjaman per status
        $statuses = ['menunggu', 'disetujui', 'dipinjam', 'selesai', 'ditolak'];
        foreach ($statuses as $status) {
            $builder = $this->db->table('peminjaman p')
                ->where('p.status', $status);
            
            if (!empty($filter['start_date'])) {
                $builder->where('p.tanggal_pinjam >=', $filter['start_date']);
            }
            if (!empty($filter['end_date'])) {
                $builder->where('p.tanggal_pinjam <=', $filter['end_date']);
            }
            if (!empty($filter['id_user'])) {
                $builder->where('p.id_user', $filter['id_user']);
            }
            
            $summary['loans_' . $status] = $builder->countAllResults();
        }
        
        // Total Pengembalian
        $builder = $this->db->table('pengembalian pg')
            ->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman');
        if (!empty($filter['start_date'])) {
            $builder->where('pg.tanggal_dikembalikan >=', $filter['start_date']);
        }
        if (!empty($filter['end_date'])) {
            $builder->where('pg.tanggal_dikembalikan <=', $filter['end_date']);
        }
        if (!empty($filter['id_user'])) {
            $builder->where('p.id_user', $filter['id_user']);
        }
        $summary['total_returns'] = $builder->countAllResults();
        
        // Total Denda
        $builder = $this->db->table('pengembalian pg')
            ->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
            ->selectSum('pg.total_denda', 'total_denda');
        if (!empty($filter['start_date'])) {
            $builder->where('pg.tanggal_dikembalikan >=', $filter['start_date']);
        }
        if (!empty($filter['end_date'])) {
            $builder->where('pg.tanggal_dikembalikan <=', $filter['end_date']);
        }
        if (!empty($filter['id_user'])) {
            $builder->where('p.id_user', $filter['id_user']);
        }
        $summary['total_fines'] = $builder->get()->getRow()->total_denda ?? 0;
        
        // Total Denda Telat
        $builder = $this->db->table('pengembalian pg')
            ->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
            ->selectSum('pg.denda_telat', 'total_denda_telat');
        if (!empty($filter['start_date'])) {
            $builder->where('pg.tanggal_dikembalikan >=', $filter['start_date']);
        }
        if (!empty($filter['end_date'])) {
            $builder->where('pg.tanggal_dikembalikan <=', $filter['end_date']);
        }
        if (!empty($filter['id_user'])) {
            $builder->where('p.id_user', $filter['id_user']);
        }
        $summary['total_fines_late'] = $builder->get()->getRow()->total_denda_telat ?? 0;
        
        // Pengguna Baru
        $builder = $this->db->table('users u');
        if (!empty($filter['start_date'])) {
            $builder->where('u.created_at >=', $filter['start_date'] . ' 00:00:00');
        }
        if (!empty($filter['end_date'])) {
            $builder->where('u.created_at <=', $filter['end_date'] . ' 23:59:59');
        }
        $summary['new_users'] = $builder->countAllResults();
        
        // Alat dengan Stok Rendah
        $summary['low_stock'] = $this->db->table('alat')
            ->where('stok <=', 3)
            ->where('stok >', 0)
            ->countAllResults();
        
        // Alat Stok Habis
        $summary['out_of_stock'] = $this->db->table('alat')
            ->where('stok', 0)
            ->countAllResults();
        
        // Total Item yang Dipinjam
        $builder = $this->db->table('detail_peminjaman dp')
            ->join('peminjaman p', 'p.id_peminjaman = dp.id_peminjaman')
            ->selectSum('dp.jumlah', 'total_items');
        
        if (!empty($filter['start_date'])) {
            $builder->where('p.tanggal_pinjam >=', $filter['start_date']);
        }
        if (!empty($filter['end_date'])) {
            $builder->where('p.tanggal_pinjam <=', $filter['end_date']);
        }
        if (!empty($filter['id_user'])) {
            $builder->where('p.id_user', $filter['id_user']);
        }
        
        $result = $builder->get()->getRow();
        $summary['total_items_loaned'] = $result->total_items ?? 0;
        
        return $summary;
    }
    
    /**
     * Mendapatkan data untuk chart
     */
    public function getChartData($filter = [])
    {
        $chart_data = [];
        
        // Default dates if not set
        if (empty($filter['start_date'])) {
            $filter['start_date'] = date('Y-m-01');
        }
        if (empty($filter['end_date'])) {
            $filter['end_date'] = date('Y-m-t');
        }
        
        // Tipe chart (daily, monthly)
        $chart_type = $filter['chart_type'] ?? 'daily';
        
        if ($chart_type == 'daily') {
            // Data per hari dalam rentang tanggal
            try {
                $start = new \DateTime($filter['start_date']);
                $end = new \DateTime($filter['end_date']);
                $interval = \DateInterval::createFromDateString('1 day');
                $period = new \DatePeriod($start, $interval, $end->modify('+1 day'));
                
                foreach ($period as $date) {
                    $date_str = $date->format('Y-m-d');
                    
                    // Peminjaman per hari
                    $builder = $this->db->table('peminjaman')
                        ->where('tanggal_pinjam', $date_str);
                    if (!empty($filter['id_user'])) {
                        $builder->where('id_user', $filter['id_user']);
                    }
                    $loans = $builder->countAllResults();
                    
                    // Pengembalian per hari
                    $builder = $this->db->table('pengembalian')
                        ->where('tanggal_dikembalikan', $date_str);
                    if (!empty($filter['id_user'])) {
                        $builder->join('peminjaman p', 'p.id_peminjaman = pengembalian.id_peminjaman')
                               ->where('p.id_user', $filter['id_user']);
                    }
                    $returns = $builder->countAllResults();
                    
                    // Total denda per hari
                    $builder = $this->db->table('pengembalian')
                        ->selectSum('total_denda')
                        ->where('tanggal_dikembalikan', $date_str);
                    if (!empty($filter['id_user'])) {
                        $builder->join('peminjaman p', 'p.id_peminjaman = pengembalian.id_peminjaman')
                               ->where('p.id_user', $filter['id_user']);
                    }
                    $denda = $builder->get()->getRow()->total_denda ?? 0;
                    
                    $chart_data['labels'][] = $date->format('d M');
                    $chart_data['loans'][] = $loans;
                    $chart_data['returns'][] = $returns;
                    $chart_data['fines'][] = $denda;
                }
            } catch (\Exception $e) {
                $chart_data['labels'] = [];
                $chart_data['loans'] = [];
                $chart_data['returns'] = [];
                $chart_data['fines'] = [];
            }
        } elseif ($chart_type == 'monthly') {
            // Data per bulan
            $builder = $this->db->table('peminjaman')
                ->select("DATE_FORMAT(tanggal_pinjam, '%Y-%m') as bulan, 
                         COUNT(*) as total")
                ->groupBy("DATE_FORMAT(tanggal_pinjam, '%Y-%m')")
                ->orderBy('bulan', 'ASC');
            
            if (!empty($filter['year'])) {
                $builder->where("YEAR(tanggal_pinjam)", $filter['year']);
            }
            if (!empty($filter['id_user'])) {
                $builder->where('id_user', $filter['id_user']);
            }
            
            $monthly_loans = $builder->get()->getResult();
            
            $builder = $this->db->table('pengembalian')
                ->select("DATE_FORMAT(tanggal_dikembalikan, '%Y-%m') as bulan, 
                         COUNT(*) as total,
                         SUM(total_denda) as total_denda")
                ->groupBy("DATE_FORMAT(tanggal_dikembalikan, '%Y-%m')")
                ->orderBy('bulan', 'ASC');
            
            if (!empty($filter['year'])) {
                $builder->where("YEAR(tanggal_dikembalikan)", $filter['year']);
            }
            if (!empty($filter['id_user'])) {
                $builder->join('peminjaman p', 'p.id_peminjaman = pengembalian.id_peminjaman')
                       ->where('p.id_user', $filter['id_user']);
            }
            
            $monthly_returns = $builder->get()->getResult();
            
            // Gabungkan data
            $months = [];
            foreach ($monthly_loans as $loan) {
                $months[$loan->bulan] = [
                    'loans' => $loan->total,
                    'returns' => 0,
                    'fines' => 0
                ];
            }
            foreach ($monthly_returns as $return) {
                if (!isset($months[$return->bulan])) {
                    $months[$return->bulan] = ['loans' => 0, 'returns' => 0, 'fines' => 0];
                }
                $months[$return->bulan]['returns'] = $return->total;
                $months[$return->bulan]['fines'] = $return->total_denda;
            }
            
            ksort($months);
            
            foreach ($months as $bulan => $data) {
                $chart_data['labels'][] = date('M Y', strtotime($bulan . '-01'));
                $chart_data['loans'][] = $data['loans'];
                $chart_data['returns'][] = $data['returns'];
                $chart_data['fines'][] = $data['fines'];
            }
        }
        
        return $chart_data;
    }
    
    /**
     * Mendapatkan data untuk export
     */
    public function getExportData($type, $filter = [])
    {
        switch ($type) {
            case 'loans':
                return $this->getLoanReports($filter);
                
            case 'returns':
                return $this->getReturnReports($filter);
                
            case 'users':
                return $this->getUserReports($filter);
                
            case 'tools':
                return $this->getToolReports($filter);
                
            case 'summary':
                return $this->getReportSummary($filter);
                
            default:
                return [];
        }
    }
    /**
     * Mendapatkan laporan alat populer
     */
    public function getPopularTools($filter = [])
    {
        $builder = $this->db->table('detail_peminjaman dp')
            ->select('a.nama_alat, a.kondisi, k.nama_kategori,
                     COUNT(DISTINCT dp.id_peminjaman) as jumlah_peminjaman,
                     SUM(dp.jumlah) as total_dipinjam')
            ->join('alat a', 'a.id_alat = dp.id_alat')
            ->join('kategori k', 'k.id_kategori = a.id_kategori', 'left')
            ->join('peminjaman p', 'p.id_peminjaman = dp.id_peminjaman')
            ->groupBy('dp.id_alat')
            ->orderBy('jumlah_peminjaman', 'DESC')
            ->orderBy('total_dipinjam', 'DESC');
        
        if (!empty($filter['start_date'])) {
            $builder->where('p.tanggal_pinjam >=', $filter['start_date']);
        }
        if (!empty($filter['end_date'])) {
            $builder->where('p.tanggal_pinjam <=', $filter['end_date']);
        }
        
        if (!empty($filter['limit'])) {
            $builder->limit($filter['limit']);
        } else {
            $builder->limit(10);
        }
        
        return $builder->get()->getResult();
    }
    
    /**
     * Mendapatkan statistik kondisi alat dari pengembalian
     */
    public function getKondisiAlatStats($filter = [])
    {
        $builder = $this->db->table('detail_pengembalian dp')
            ->select('
                SUM(dp.kondisi_baik) as total_baik,
                SUM(dp.kondisi_rusak_ringan) as total_rusak_ringan,
                SUM(dp.kondisi_rusak_berat) as total_rusak_berat,
                SUM(dp.kondisi_hilang) as total_hilang,
                SUM(dp.denda_kerusakan) as total_denda_kerusakan
            ')
            ->join('pengembalian pg', 'pg.id_pengembalian = dp.id_pengembalian');
        
        if (!empty($filter['start_date'])) {
            $builder->where('pg.tanggal_dikembalikan >=', $filter['start_date']);
        }
        if (!empty($filter['end_date'])) {
            $builder->where('pg.tanggal_dikembalikan <=', $filter['end_date']);
        }
        
        return $builder->get()->getRow();
    }

    // Tambahkan method ini ke file Report_model.php

/**
 * Mendapatkan laporan denda dengan filter
 */
public function getFineReports($filter = [])
{
    $builder = $this->db->table('pengembalian pg')
        ->select('pg.*, p.id_peminjaman, p.tanggal_pinjam, p.tanggal_kembali,
                 u.nama as peminjam, u.username, u.kelas, u.nisn, u.id_user,
                 DATEDIFF(pg.tanggal_dikembalikan, p.tanggal_kembali) as hari_terlambat,
                 COALESCE(pg.denda_telat, 0) as denda_telat')
        ->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
        ->join('users u', 'u.id_user = p.id_user')
        ->where('pg.total_denda >', 0)
        ->orderBy('pg.total_denda', 'DESC');
    
    // Filter by date range (tanggal dikembalikan)
    if (!empty($filter['start_date'])) {
        $builder->where('pg.tanggal_dikembalikan >=', $filter['start_date']);
    }
    if (!empty($filter['end_date'])) {
        $builder->where('pg.tanggal_dikembalikan <=', $filter['end_date']);
    }
    
    // Filter by date range (tanggal pinjam)
    if (!empty($filter['pinjam_start_date'])) {
        $builder->where('p.tanggal_pinjam >=', $filter['pinjam_start_date']);
    }
    if (!empty($filter['pinjam_end_date'])) {
        $builder->where('p.tanggal_pinjam <=', $filter['pinjam_end_date']);
    }
    
    // Filter by user
    if (!empty($filter['id_user'])) {
        $builder->where('p.id_user', $filter['id_user']);
    }
    
    // Filter by user role
    if (!empty($filter['role'])) {
        $builder->where('u.id_role', $filter['role']);
    }
    
    // Filter by min fine
    if (!empty($filter['min_fine'])) {
        $builder->where('pg.total_denda >=', $filter['min_fine']);
    }
    
    // Filter by max fine
    if (!empty($filter['max_fine'])) {
        $builder->where('pg.total_denda <=', $filter['max_fine']);
    }
    
    // Filter by payment status
    if (!empty($filter['payment_status'])) {
        $builder->where('pg.status_pembayaran', $filter['payment_status']);
    }
    
    // Filter by late status (whether has late fine)
    if (!empty($filter['late_status'])) {
        if ($filter['late_status'] == 'late') {
            $builder->where('pg.denda_telat >', 0);
        } elseif ($filter['late_status'] == 'on_time') {
            $builder->where('pg.denda_telat', 0);
        }
    }
    
    $fines = $builder->get()->getResult();
    
    // Tambahkan detail alat dan perhitungan denda kerusakan untuk setiap pengembalian
    foreach ($fines as $fine) {
        $fine->details = $this->getReturnDetailsWithDamage($fine->id_pengembalian);
        $fine->total_denda_kerusakan = $this->getTotalDamageFine($fine->id_pengembalian);
        $fine->total_denda_keseluruhan = ($fine->denda_telat ?? 0) + ($fine->total_denda_kerusakan ?? 0);
    }
    
    return $fines;
}

/**
 * Mendapatkan detail alat dari pengembalian dengan informasi denda kerusakan
 */
private function getReturnDetailsWithDamage($pengembalian_id)
{
    return $this->db->table('detail_pengembalian dp')
        ->select('dp.*, a.nama_alat, a.kondisi as kondisi_alat, a.harga_beli, k.nama_kategori,
                 (dp.kondisi_rusak_ringan * a.harga_beli * 0.5) as denda_ringan,
                 (dp.kondisi_rusak_berat * a.harga_beli * 0.8) as denda_berat,
                 (dp.kondisi_hilang * a.harga_beli * 1) as denda_hilang')
        ->join('alat a', 'a.id_alat = dp.id_alat')
        ->join('kategori k', 'k.id_kategori = a.id_kategori', 'left')
        ->where('dp.id_pengembalian', $pengembalian_id)
        ->get()
        ->getResult();
}

/**
 * Mendapatkan total denda kerusakan dari pengembalian
 */
private function getTotalDamageFine($pengembalian_id)
{
    $result = $this->db->table('detail_pengembalian dp')
        ->select('SUM(dp.denda_kerusakan) as total_denda')
        ->where('dp.id_pengembalian', $pengembalian_id)
        ->get()
        ->getRow();
    
    return $result->total_denda ?? 0;
}

/**
 * Mendapatkan statistik denda
 */
public function getFineStatistics($filter = [])
{
    $stats = [];
    
    // Total transaksi denda
    $builder = $this->db->table('pengembalian pg')
        ->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
        ->where('pg.total_denda >', 0);
    
    if (!empty($filter['start_date'])) {
        $builder->where('pg.tanggal_dikembalikan >=', $filter['start_date']);
    }
    if (!empty($filter['end_date'])) {
        $builder->where('pg.tanggal_dikembalikan <=', $filter['end_date']);
    }
    if (!empty($filter['id_user'])) {
        $builder->where('p.id_user', $filter['id_user']);
    }
    
    $stats['total_transaksi'] = $builder->countAllResults();
    
    // Total denda keterlambatan
    $builder = $this->db->table('pengembalian pg')
        ->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
        ->selectSum('pg.denda_telat', 'total_denda_telat');
    
    if (!empty($filter['start_date'])) {
        $builder->where('pg.tanggal_dikembalikan >=', $filter['start_date']);
    }
    if (!empty($filter['end_date'])) {
        $builder->where('pg.tanggal_dikembalikan <=', $filter['end_date']);
    }
    if (!empty($filter['id_user'])) {
        $builder->where('p.id_user', $filter['id_user']);
    }
    
    $result = $builder->get()->getRow();
    $stats['total_denda_telat'] = $result->total_denda_telat ?? 0;
    
    // Total denda kerusakan
    $builder = $this->db->table('detail_pengembalian dp')
        ->join('pengembalian pg', 'pg.id_pengembalian = dp.id_pengembalian')
        ->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
        ->selectSum('dp.denda_kerusakan', 'total_denda_kerusakan');
    
    if (!empty($filter['start_date'])) {
        $builder->where('pg.tanggal_dikembalikan >=', $filter['start_date']);
    }
    if (!empty($filter['end_date'])) {
        $builder->where('pg.tanggal_dikembalikan <=', $filter['end_date']);
    }
    if (!empty($filter['id_user'])) {
        $builder->where('p.id_user', $filter['id_user']);
    }
    
    $result = $builder->get()->getRow();
    $stats['total_denda_kerusakan'] = $result->total_denda_kerusakan ?? 0;
    
    // Total denda keseluruhan
    $stats['total_denda_keseluruhan'] = $stats['total_denda_telat'] + $stats['total_denda_kerusakan'];
    
    // Total yang sudah dibayar (status pembayaran lunas)
    $builder = $this->db->table('pengembalian pg')
        ->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
        ->selectSum('pg.total_denda', 'total_dibayar')
        ->where('pg.status_pembayaran', 'lunas')
        ->where('pg.total_denda >', 0);
    
    if (!empty($filter['start_date'])) {
        $builder->where('pg.tanggal_dikembalikan >=', $filter['start_date']);
    }
    if (!empty($filter['end_date'])) {
        $builder->where('pg.tanggal_dikembalikan <=', $filter['end_date']);
    }
    if (!empty($filter['id_user'])) {
        $builder->where('p.id_user', $filter['id_user']);
    }
    
    $result = $builder->get()->getRow();
    $stats['total_dibayar'] = $result->total_dibayar ?? 0;
    
    // Total yang masih belum dibayar
    $stats['total_belum_dibayar'] = $stats['total_denda_keseluruhan'] - $stats['total_dibayar'];
    
    // Jumlah pengembalian terlambat
    $builder = $this->db->table('pengembalian pg')
        ->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
        ->where('pg.denda_telat >', 0);
    
    if (!empty($filter['start_date'])) {
        $builder->where('pg.tanggal_dikembalikan >=', $filter['start_date']);
    }
    if (!empty($filter['end_date'])) {
        $builder->where('pg.tanggal_dikembalikan <=', $filter['end_date']);
    }
    if (!empty($filter['id_user'])) {
        $builder->where('p.id_user', $filter['id_user']);
    }
    
    $stats['total_terlambat'] = $builder->countAllResults();
    
    // Ringkasan kerusakan
    $builder = $this->db->table('detail_pengembalian dp')
        ->join('pengembalian pg', 'pg.id_pengembalian = dp.id_pengembalian')
        ->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
        ->select('SUM(dp.kondisi_rusak_ringan) as rusak_ringan,
                  SUM(dp.kondisi_rusak_berat) as rusak_berat,
                  SUM(dp.kondisi_hilang) as hilang');
    
    if (!empty($filter['start_date'])) {
        $builder->where('pg.tanggal_dikembalikan >=', $filter['start_date']);
    }
    if (!empty($filter['end_date'])) {
        $builder->where('pg.tanggal_dikembalikan <=', $filter['end_date']);
    }
    if (!empty($filter['id_user'])) {
        $builder->where('p.id_user', $filter['id_user']);
    }
    
    $result = $builder->get()->getRow();
    $stats['kerusakan_summary'] = [
        'rusak_ringan' => $result->rusak_ringan ?? 0,
        'rusak_berat' => $result->rusak_berat ?? 0,
        'hilang' => $result->hilang ?? 0
    ];
    
    return $stats;
}

/**
 * Mendapatkan data untuk chart denda
 */
public function getFineChartData($filter = [])
{
    $chart_data = [];
    
    // Default dates if not set
    if (empty($filter['start_date'])) {
        $filter['start_date'] = date('Y-m-01');
    }
    if (empty($filter['end_date'])) {
        $filter['end_date'] = date('Y-m-t');
    }
    
    $chart_type = $filter['chart_type'] ?? 'daily';
    
    if ($chart_type == 'daily') {
        try {
            $start = new \DateTime($filter['start_date']);
            $end = new \DateTime($filter['end_date']);
            $interval = \DateInterval::createFromDateString('1 day');
            $period = new \DatePeriod($start, $interval, $end->modify('+1 day'));
            
            foreach ($period as $date) {
                $date_str = $date->format('Y-m-d');
                
                // Total denda per hari
                $builder = $this->db->table('pengembalian pg')
                    ->selectSum('pg.total_denda', 'total_denda')
                    ->where('pg.tanggal_dikembalikan', $date_str);
                
                if (!empty($filter['id_user'])) {
                    $builder->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
                           ->where('p.id_user', $filter['id_user']);
                }
                
                $denda = $builder->get()->getRow()->total_denda ?? 0;
                
                // Jumlah transaksi denda per hari
                $builder = $this->db->table('pengembalian pg')
                    ->where('pg.tanggal_dikembalikan', $date_str)
                    ->where('pg.total_denda >', 0);
                
                if (!empty($filter['id_user'])) {
                    $builder->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
                           ->where('p.id_user', $filter['id_user']);
                }
                
                $transaksi = $builder->countAllResults();
                
                $chart_data['labels'][] = $date->format('d M');
                $chart_data['fines'][] = $denda;
                $chart_data['transactions'][] = $transaksi;
            }
        } catch (\Exception $e) {
            $chart_data['labels'] = [];
            $chart_data['fines'] = [];
            $chart_data['transactions'] = [];
        }
    } elseif ($chart_type == 'monthly') {
        $builder = $this->db->table('pengembalian pg')
            ->select("DATE_FORMAT(pg.tanggal_dikembalikan, '%Y-%m') as bulan, 
                     SUM(pg.total_denda) as total_denda,
                     COUNT(*) as total_transaksi")
            ->where('pg.total_denda >', 0)
            ->groupBy("DATE_FORMAT(pg.tanggal_dikembalikan, '%Y-%m')")
            ->orderBy('bulan', 'ASC');
        
        if (!empty($filter['year'])) {
            $builder->where("YEAR(pg.tanggal_dikembalikan)", $filter['year']);
        }
        if (!empty($filter['id_user'])) {
            $builder->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
                   ->where('p.id_user', $filter['id_user']);
        }
        
        $monthly_data = $builder->get()->getResult();
        
        foreach ($monthly_data as $data) {
            $chart_data['labels'][] = date('M Y', strtotime($data->bulan . '-01'));
            $chart_data['fines'][] = $data->total_denda;
            $chart_data['transactions'][] = $data->total_transaksi;
        }
    }
    
    return $chart_data;
}
}