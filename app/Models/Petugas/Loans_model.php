<?php

namespace App\Models\Petugas;

use CodeIgniter\Model;

class Loans_model extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    /**
     * Mendapatkan semua peminjaman dengan filter
     */
    public function getAllLoans($status = 'all', $search = '', $date_from = '', $date_to = '')
    {
        $builder = $this->db->table('peminjaman p');
        $builder->select('p.*, u.nama as nama_peminjam, u.id_user,
                         COUNT(DISTINCT dp.id_detail) as total_items,
                         GROUP_CONCAT(DISTINCT a.nama_alat SEPARATOR ", ") as nama_alat');
        $builder->join('users u', 'u.id_user = p.id_user', 'left');
        $builder->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman', 'left');
        $builder->join('alat a', 'a.id_alat = dp.id_alat', 'left');
        $builder->groupBy('p.id_peminjaman');
        
        // Apply status filter
        if (!empty($status) && $status != 'all') {
            $builder->where('p.status', $status);
        }
        
        // Apply search filter
        if (!empty($search)) {
            $builder->groupStart();
            $builder->like('u.nama', $search);
            $builder->orLike('a.nama_alat', $search);
            $builder->orLike('p.id_peminjaman', $search);
            $builder->groupEnd();
        }
        
        // Apply date range filter
        if (!empty($date_from)) {
            $builder->where('p.tanggal_pinjam >=', $date_from);
        }
        
        if (!empty($date_to)) {
            $builder->where('p.tanggal_pinjam <=', $date_to);
        }
        
        $builder->orderBy('p.tanggal_pinjam', 'DESC');
        
        $loans = $builder->get()->getResult();
        
        // Jika tidak ada item, set nama_alat sebagai 'Tidak ada alat'
        foreach ($loans as $loan) {
            if (empty($loan->nama_alat)) {
                $loan->nama_alat = 'Tidak ada alat';
            }
            if ($loan->total_items === null) {
                $loan->total_items = 0;
            }
        }
        
        return $loans;
    }
    
    /**
     * Mendapatkan statistik peminjaman
     */
    public function getLoanStats()
    {
        $stats = [];
        
        // Total semua peminjaman
        $builder = $this->db->table('peminjaman');
        $stats['total'] = $builder->countAllResults();
        
        // Peminjaman menunggu
        $builder = $this->db->table('peminjaman');
        $builder->where('status', 'menunggu');
        $stats['menunggu'] = $builder->countAllResults();
        
        // Peminjaman disetujui
        $builder = $this->db->table('peminjaman');
        $builder->where('status', 'disetujui');
        $stats['disetujui'] = $builder->countAllResults();
        
        // Peminjaman aktif (dipinjam)
        $builder = $this->db->table('peminjaman');
        $builder->where('status', 'dipinjam');
        $stats['dipinjam'] = $builder->countAllResults();
        
        // Peminjaman selesai
        $builder = $this->db->table('peminjaman');
        $builder->where('status', 'selesai');
        $stats['selesai'] = $builder->countAllResults();
        
        // Peminjaman hari ini
        $builder = $this->db->table('peminjaman');
        $builder->where('DATE(tanggal_pinjam)', date('Y-m-d'));
        $stats['hari_ini'] = $builder->countAllResults();
        
        // Total item yang dipinjam
        $builder = $this->db->table('detail_peminjaman dp');
        $builder->join('peminjaman p', 'p.id_peminjaman = dp.id_peminjaman');
        $builder->selectSum('dp.jumlah', 'total_items');
        $result = $builder->get()->getRow();
        $stats['total_items'] = $result->total_items ?? 0;
        
        // Peminjaman terlambat
        $today = date('Y-m-d');
        $builder = $this->db->table('peminjaman');
        $builder->where('status', 'dipinjam');
        $builder->where('tanggal_kembali <', $today);
        $stats['terlambat'] = $builder->countAllResults();
        
        return $stats;
    }
    
    /**
     * Mendapatkan detail peminjaman
     */
    public function getLoanDetail($id)
    {
        // Dapatkan data peminjaman utama
        $builder = $this->db->table('peminjaman p');
        $builder->select('p.*, u.nama as nama_peminjam, u.username, u.id_user, u.nisn, u.kelas, u.no_hp, u.alamat');
        $builder->join('users u', 'u.id_user = p.id_user', 'left');
        $builder->where('p.id_peminjaman', $id);
        
        $loan = $builder->get()->getRow();
        
        if (!$loan) {
            return null;
        }
        
        // Dapatkan detail alat yang dipinjam
        $loan->details = $this->getLoanDetails($id);
        $loan->total_items = $this->getTotalItems($id);
        
        return $loan;
    }
    
    /**
     * Mendapatkan detail alat untuk peminjaman
     */
    public function getLoanDetails($peminjaman_id)
    {
        $builder = $this->db->table('detail_peminjaman dp');
        $builder->select('dp.*, a.nama_alat, a.kondisi, a.stok, k.nama_kategori');
        $builder->join('alat a', 'a.id_alat = dp.id_alat', 'left');
        $builder->join('kategori k', 'k.id_kategori = a.id_kategori', 'left');
        $builder->where('dp.id_peminjaman', $peminjaman_id);
        
        return $builder->get()->getResult();
    }
    
    /**
     * Mendapatkan total item untuk peminjaman
     */
    public function getTotalItems($peminjaman_id)
    {
        $builder = $this->db->table('detail_peminjaman');
        $builder->selectSum('jumlah', 'total_items');
        $builder->where('id_peminjaman', $peminjaman_id);
        $result = $builder->get()->getRow();
        
        return $result->total_items ?? 0;
    }
    
    /**
     * Update status peminjaman
     */
    public function updateLoanStatus($id, $status)
    {
        $builder = $this->db->table('peminjaman');
        $builder->where('id_peminjaman', $id);
        
        $data = ['status' => $status];
        
        // Jika status menjadi 'dipinjam', pastikan tanggal pinjam diisi
        if ($status == 'dipinjam') {
            $data['tanggal_pinjam'] = date('Y-m-d');
        }
        
        // Jika status menjadi 'selesai', catat tanggal selesai
        if ($status == 'selesai') {
            $data['tanggal_kembali'] = date('Y-m-d');
        }
        
        return $builder->update($data);
    }
    
    /**
     * Membuat peminjaman baru
     */
    public function createLoan($data, $alat_details = [])
    {
        $this->db->transBegin();
        
        try {
            // 1. Buat data peminjaman utama
            $builder = $this->db->table('peminjaman');
            $builder->insert($data);
            $loan_id = $this->db->insertID();
            
            // 2. Tambahkan detail alat
            foreach ($alat_details as $alat) {
                $detail_data = [
                    'id_peminjaman' => $loan_id,
                    'id_alat' => $alat['id_alat'],
                    'jumlah' => $alat['jumlah'] ?? 1
                ];
                $this->db->table('detail_peminjaman')->insert($detail_data);
            }
            
            $this->db->transCommit();
            return $loan_id;
            
        } catch (\Exception $e) {
            $this->db->transRollback();
            throw $e;
        }
    }
    
    /**
     * Mendapatkan peminjaman yang terlambat
     */
    public function getOverdueLoans()
    {
        $today = date('Y-m-d');
        
        $builder = $this->db->table('peminjaman p');
        $builder->select('p.*, u.nama as nama_peminjam,
                         GROUP_CONCAT(DISTINCT a.nama_alat SEPARATOR ", ") as nama_alat');
        $builder->join('users u', 'u.id_user = p.id_user', 'left');
        $builder->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman', 'left');
        $builder->join('alat a', 'a.id_alat = dp.id_alat', 'left');
        $builder->where('p.status', 'dipinjam');
        $builder->where('p.tanggal_kembali <', $today);
        $builder->groupBy('p.id_peminjaman');
        $builder->orderBy('p.tanggal_kembali', 'ASC');
        
        return $builder->get()->getResult();
    }
    
    /**
     * Mendapatkan riwayat peminjaman oleh user
     */
    public function getUserLoanHistory($user_id, $limit = 10)
    {
        $builder = $this->db->table('peminjaman p');
        $builder->select('p.*,
                         COUNT(DISTINCT dp.id_detail) as total_items,
                         GROUP_CONCAT(DISTINCT a.nama_alat SEPARATOR ", ") as nama_alat');
        $builder->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman', 'left');
        $builder->join('alat a', 'a.id_alat = dp.id_alat', 'left');
        $builder->where('p.id_user', $user_id);
        $builder->groupBy('p.id_peminjaman');
        $builder->orderBy('p.tanggal_pinjam', 'DESC');
        $builder->limit($limit);
        
        $loans = $builder->get()->getResult();
        
        // Jika tidak ada item, set nama_alat sebagai 'Tidak ada alat'
        foreach ($loans as $loan) {
            if (empty($loan->nama_alat)) {
                $loan->nama_alat = 'Tidak ada alat';
            }
        }
        
        return $loans;
    }
    
    /**
     * Mendapatkan alat yang sedang dipinjam
     */
    public function getCurrentlyBorrowedTools($limit = 10)
    {
        $builder = $this->db->table('detail_peminjaman dp');
        $builder->select('a.nama_alat, a.id_alat,
                         COUNT(DISTINCT dp.id_peminjaman) as jumlah_peminjaman,
                         SUM(dp.jumlah) as total_dipinjam');
        $builder->join('alat a', 'a.id_alat = dp.id_alat', 'left');
        $builder->join('peminjaman p', 'p.id_peminjaman = dp.id_peminjaman', 'left');
        $builder->where('p.status', 'dipinjam');
        $builder->groupBy('a.id_alat');
        $builder->orderBy('total_dipinjam', 'DESC');
        $builder->limit($limit);
        
        return $builder->get()->getResult();
    }
    
    /**
     * Mendapatkan peminjaman bulan ini
     */
    public function getMonthlyLoans($year = null, $month = null)
    {
        if (!$year) $year = date('Y');
        if (!$month) $month = date('m');
        
        $builder = $this->db->table('peminjaman p');
        $builder->select('p.*, u.nama as nama_peminjam,
                         COUNT(DISTINCT dp.id_detail) as total_items');
        $builder->join('users u', 'u.id_user = p.id_user', 'left');
        $builder->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman', 'left');
        $builder->where('YEAR(p.tanggal_pinjam)', $year);
        $builder->where('MONTH(p.tanggal_pinjam)', $month);
        $builder->groupBy('p.id_peminjaman');
        $builder->orderBy('p.tanggal_pinjam', 'DESC');
        
        return $builder->get()->getResult();
    }
    
    /**
     * Menghapus peminjaman
     */
    public function deleteLoan($id)
    {
        $this->db->transBegin();
        
        try {
            // 1. Hapus detail peminjaman terlebih dahulu
            $this->db->table('detail_peminjaman')
                ->where('id_peminjaman', $id)
                ->delete();
            
            // 2. Hapus peminjaman utama
            $builder = $this->db->table('peminjaman');
            $builder->where('id_peminjaman', $id);
            $result = $builder->delete();
            
            $this->db->transCommit();
            return $result;
            
        } catch (\Exception $e) {
            $this->db->transRollback();
            throw $e;
        }
    }
    
    /**
     * Mendapatkan peminjaman berdasarkan status
     */
    public function getLoansByStatus($status, $limit = 10)
    {
        $builder = $this->db->table('peminjaman p');
        $builder->select('p.*, u.nama as nama_peminjam,
                         COUNT(DISTINCT dp.id_detail) as total_items,
                         GROUP_CONCAT(DISTINCT a.nama_alat SEPARATOR ", ") as nama_alat');
        $builder->join('users u', 'u.id_user = p.id_user', 'left');
        $builder->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman', 'left');
        $builder->join('alat a', 'a.id_alat = dp.id_alat', 'left');
        $builder->where('p.status', $status);
        $builder->groupBy('p.id_peminjaman');
        $builder->orderBy('p.tanggal_pinjam', 'DESC');
        $builder->limit($limit);
        
        $loans = $builder->get()->getResult();
        
        // Jika tidak ada item, set nama_alat sebagai 'Tidak ada alat'
        foreach ($loans as $loan) {
            if (empty($loan->nama_alat)) {
                $loan->nama_alat = 'Tidak ada alat';
            }
        }
        
        return $loans;
    }
    
    /**
     * Update data peminjaman
     */
    public function updateLoan($id, $data, $alat_details = [])
    {
        $this->db->transBegin();
        
        try {
            // 1. Update data peminjaman utama
            $builder = $this->db->table('peminjaman');
            $builder->where('id_peminjaman', $id);
            $builder->update($data);
            
            // 2. Hapus detail lama jika ada alat_details baru
            if (!empty($alat_details)) {
                $this->db->table('detail_peminjaman')
                    ->where('id_peminjaman', $id)
                    ->delete();
                
                // 3. Tambahkan detail alat baru
                foreach ($alat_details as $alat) {
                    $detail_data = [
                        'id_peminjaman' => $id,
                        'id_alat' => $alat['id_alat'],
                        'jumlah' => $alat['jumlah'] ?? 1
                    ];
                    $this->db->table('detail_peminjaman')->insert($detail_data);
                }
            }
            
            $this->db->transCommit();
            return true;
            
        } catch (\Exception $e) {
            $this->db->transRollback();
            throw $e;
        }
    }
    
    /**
     * Mendapatkan total peminjaman per bulan dalam setahun
     */
    public function getLoanTrends($year = null)
    {
        if (!$year) $year = date('Y');
        
        $builder = $this->db->table('peminjaman');
        $builder->select("DATE_FORMAT(tanggal_pinjam, '%Y-%m') as bulan, COUNT(*) as total");
        $builder->where('YEAR(tanggal_pinjam)', $year);
        $builder->groupBy("DATE_FORMAT(tanggal_pinjam, '%Y-%m')");
        $builder->orderBy('bulan', 'ASC');
        
        return $builder->get()->getResult();
    }
    
    /**
     * Mendapatkan peminjaman yang akan segera kembali (3 hari ke depan)
     */
    public function getUpcomingReturns($days = 3)
    {
        $today = date('Y-m-d');
        $future_date = date('Y-m-d', strtotime("+{$days} days"));
        
        $builder = $this->db->table('peminjaman p');
        $builder->select('p.*, u.nama as nama_peminjam,
                         GROUP_CONCAT(DISTINCT a.nama_alat SEPARATOR ", ") as nama_alat');
        $builder->join('users u', 'u.id_user = p.id_user', 'left');
        $builder->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman', 'left');
        $builder->join('alat a', 'a.id_alat = dp.id_alat', 'left');
        $builder->where('p.status', 'dipinjam');
        $builder->where('p.tanggal_kembali >=', $today);
        $builder->where('p.tanggal_kembali <=', $future_date);
        $builder->groupBy('p.id_peminjaman');
        $builder->orderBy('p.tanggal_kembali', 'ASC');
        
        return $builder->get()->getResult();
    }
}