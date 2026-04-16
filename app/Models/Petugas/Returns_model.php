<?php
namespace App\Models\Petugas;

use CodeIgniter\Model;

class Returns_model extends Model
{
    protected $db;
    protected $table = 'pengembalian';
    protected $primaryKey = 'id_pengembalian';
    protected $allowedFields = [
        'id_peminjaman', 
        'tanggal_dikembalikan', 
        'denda_telat', 
        'total_denda', 
        'keterangan',               
        'created_at'
    ];

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    /**
     * Mendapatkan semua pengembalian dengan filter
     */
    public function getAllReturns($search = '', $date_from = '', $date_to = '', $fines_only = false)
    {
        $builder = $this->db->table('pengembalian pg');
        $builder->select('pg.*, p.id_peminjaman, p.id_user, p.tanggal_pinjam, 
                         p.tanggal_kembali as jadwal_kembali, p.status as status_peminjaman,
                         u.nama as nama_peminjam');
        $builder->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman', 'left');
        $builder->join('users u', 'u.id_user = p.id_user', 'left');
        
        // Apply search filter
        if (!empty($search)) {
            $builder->groupStart();
            $builder->like('u.nama', $search);
            $builder->orLike('pg.id_pengembalian', $search);
            $builder->orLike('p.id_peminjaman', $search);
            $builder->groupEnd();
        }
        
        // Apply date range filter
        if (!empty($date_from)) {
            $builder->where('pg.tanggal_dikembalikan >=', $date_from);
        }
        
        if (!empty($date_to)) {
            $builder->where('pg.tanggal_dikembalikan <=', $date_to);
        }
        
        // Apply fines only filter
        if ($fines_only) {
            $builder->where('pg.total_denda >', 0);
        }
        
        $builder->orderBy('pg.tanggal_dikembalikan', 'DESC');
        
        $returns = $builder->get()->getResult();
        
        // Tambahkan detail pengembalian per alat
        foreach ($returns as $return) {
            $return->detail_pengembalian = $this->getDetailPengembalian($return->id_pengembalian);
            $return->alat_details = $this->getAlatDetailsForPeminjaman($return->id_peminjaman);
            $return->total_items = $this->getTotalItemsForPeminjaman($return->id_peminjaman);
        }
        
        return $returns;
    }

    /**
     * Mendapatkan semua pengembalian dengan status selesai
     */
    public function getCompletedReturns($search = '', $date_from = '', $date_to = '', $fines_only = false)
    {
        $builder = $this->db->table('pengembalian pg');
        $builder->select('pg.*, p.id_peminjaman, p.id_user, p.tanggal_pinjam, 
                         p.tanggal_kembali as jadwal_kembali, p.status as status_peminjaman,
                         u.nama as nama_peminjam');
        $builder->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman', 'left');
        $builder->join('users u', 'u.id_user = p.id_user', 'left');
        // Tidak ada status_pengembalian di tabel utama, semua data dianggap selesai jika ada di tabel pengembalian
        
        // Apply search filter
        if (!empty($search)) {
            $builder->groupStart();
            $builder->like('u.nama', $search);
            $builder->orLike('pg.id_pengembalian', $search);
            $builder->orLike('p.id_peminjaman', $search);
            $builder->groupEnd();
        }
        
        // Apply date range filter
        if (!empty($date_from)) {
            $builder->where('pg.tanggal_dikembalikan >=', $date_from);
        }
        
        if (!empty($date_to)) {
            $builder->where('pg.tanggal_dikembalikan <=', $date_to);
        }
        
        // Apply fines only filter
        if ($fines_only) {
            $builder->where('pg.total_denda >', 0);
        }
        
        $builder->orderBy('pg.tanggal_dikembalikan', 'DESC');
        
        $returns = $builder->get()->getResult();
        
        // Tambahkan detail pengembalian per alat
        foreach ($returns as $return) {
            $return->detail_pengembalian = $this->getDetailPengembalian($return->id_pengembalian);
            $return->alat_details = $this->getAlatDetailsForPeminjaman($return->id_peminjaman);
            $return->total_items = $this->getTotalItemsForPeminjaman($return->id_peminjaman);
        }
        
        return $returns;
    }
    
    /**
     * Mendapatkan detail pengembalian per alat
     */
    private function getDetailPengembalian($pengembalian_id)
    {
        $builder = $this->db->table('detail_pengembalian dp');
        $builder->select('dp.*, a.nama_alat, a.harga_beli, a.stok, a.stok_rusak_ringan, a.stok_rusak_berat, a.stok_hilang');
        $builder->join('alat a', 'a.id_alat = dp.id_alat', 'left');
        $builder->where('dp.id_pengembalian', $pengembalian_id);
        
        return $builder->get()->getResult();
    }
    
    /**
     * Mendapatkan detail alat untuk peminjaman
     */
    private function getAlatDetailsForPeminjaman($peminjaman_id)
    {
        $builder = $this->db->table('detail_peminjaman dp');
        $builder->select('dp.*, a.nama_alat, a.kondisi, k.nama_kategori, a.harga_beli');
        $builder->join('alat a', 'a.id_alat = dp.id_alat', 'left');
        $builder->join('kategori k', 'k.id_kategori = a.id_kategori', 'left');
        $builder->where('dp.id_peminjaman', $peminjaman_id);
        
        return $builder->get()->getResult();
    }
    
    /**
     * Mendapatkan total item untuk peminjaman
     */
    private function getTotalItemsForPeminjaman($peminjaman_id)
    {
        $builder = $this->db->table('detail_peminjaman');
        $builder->selectSum('jumlah', 'total_items');
        $builder->where('id_peminjaman', $peminjaman_id);
        $result = $builder->get()->getRow();
        
        return $result->total_items ?? 0;
    }
    
    /**
     * Mendapatkan statistik pengembalian
     */
    public function getReturnStats()
    {
        $stats = [];
        
        // Total pengembalian
        $builder = $this->db->table('pengembalian');
        $stats['total'] = $builder->countAllResults();
        
        // Pengembalian hari ini
        $builder = $this->db->table('pengembalian');
        $builder->where('DATE(tanggal_dikembalikan)', date('Y-m-d'));
        $stats['hari_ini'] = $builder->countAllResults();
        
        // Pengembalian bulan ini
        $builder = $this->db->table('pengembalian');
        $builder->where('MONTH(tanggal_dikembalikan)', date('m'));
        $builder->where('YEAR(tanggal_dikembalikan)', date('Y'));
        $stats['bulan_ini'] = $builder->countAllResults();
        
        // Pengembalian dengan denda
        $builder = $this->db->table('pengembalian');
        $builder->where('total_denda >', 0);
        $stats['denda'] = $builder->countAllResults();
        
        // Pengembalian tepat waktu (total_denda = 0)
        $builder = $this->db->table('pengembalian');
        $builder->where('total_denda', 0);
        $stats['tepat_waktu'] = $builder->countAllResults();
        
        // Pengembalian terlambat (total_denda > 0)
        $builder = $this->db->table('pengembalian');
        $builder->where('total_denda >', 0);
        $stats['terlambat'] = $builder->countAllResults();
        
        // Total item yang dikembalikan (dari detail_pengembalian)
        $builder = $this->db->table('detail_pengembalian');
        $builder->selectSum('jumlah', 'total_items');
        $result = $builder->get()->getRow();
        $stats['total_items'] = $result->total_items ?? 0;
        
        return $stats;
    }
    
    /**
     * Mendapatkan total denda
     */
    public function getTotalFines()
    {
        $builder = $this->db->table('pengembalian');
        $builder->selectSum('total_denda', 'total_denda');
        $result = $builder->get()->getRow();
        
        return $result ? $result->total_denda : 0;
    }
    
    /**
     * Mendapatkan detail pengembalian
     */
    public function getReturnDetail($id)
    {
        // Dapatkan data pengembalian utama
        $builder = $this->db->table('pengembalian pg');
        $builder->select('pg.*, p.id_peminjaman, p.id_user, p.tanggal_pinjam, 
                         p.tanggal_kembali as jadwal_kembali, p.status as status_peminjaman,
                         u.nama as nama_peminjam, u.username, u.id_user');
        $builder->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman', 'left');
        $builder->join('users u', 'u.id_user = p.id_user', 'left');
        $builder->where('pg.id_pengembalian', $id);
        
        $return = $builder->get()->getRow();
        
        if (!$return) {
            return null;
        }
        
        // Tambahkan detail pengembalian per alat
        $return->detail_pengembalian = $this->getDetailPengembalian($return->id_pengembalian);
        $return->alat_details = $this->getAlatDetailsForPeminjaman($return->id_peminjaman);
        $return->total_items = $this->getTotalItemsForPeminjaman($return->id_peminjaman);
        
        return $return;
    }
    
    public function getPendingReturns()
{
    $builder = $this->db->table('peminjaman p');
    $builder->select('p.*, u.nama as nama_peminjam, u.nisn, u.kelas');
    $builder->join('users u', 'u.id_user = p.id_user', 'left');
    
    // Hanya status 'proses_pengembalian' yang perlu dikonfirmasi
    $builder->where('p.status', 'proses_pengembalian');
    
    $builder->orderBy('p.tanggal_kembali', 'ASC');
    
    $loans = $builder->get()->getResult();
    
    // Tambahkan informasi alat untuk setiap peminjaman
    foreach ($loans as $loan) {
        $loan->alat_details = $this->getAlatDetailsForPeminjaman($loan->id_peminjaman);
        $loan->total_items = $this->getTotalItemsForPeminjaman($loan->id_peminjaman);
        
        // Hitung total harga alat yang dipinjam
        $total_harga_alat = $this->getTotalHargaAlatForPeminjaman($loan->id_peminjaman);
        
        // Hitung keterlambatan jika ada (3% per hari dari total harga alat)
        $today = date('Y-m-d');
        if ($loan->tanggal_kembali < $today) {
            $due_date = new \DateTime($loan->tanggal_kembali);
            $today_obj = new \DateTime($today);
            $interval = $today_obj->diff($due_date);
            $loan->hari_terlambat = $interval->days;
            $loan->denda_telat = $total_harga_alat * 0.03 * $interval->days; // 3% per hari
            $loan->total_harga_alat = $total_harga_alat;
        } else {
            $loan->hari_terlambat = 0;
            $loan->denda_telat = 0;
            $loan->total_harga_alat = $total_harga_alat;
        }
    }
    
    return $loans;
}
    
    /**
     * Proses pengembalian dengan denda kerusakan (untuk kompatibilitas ke belakang)
     */
    public function processReturnWithDamage($data, $alat_conditions = [], $damage_fines = [])
    {
        // Start transaction
        $this->db->transStart();
        
        try {
            // Hitung denda menggunakan metode baru
            $fine_result = $this->calculateTotalFine(
                $data['id_peminjaman'],
                $data['tanggal_dikembalikan'],
                $alat_conditions
            );
            
            // Insert ke tabel pengembalian
            $builder = $this->db->table('pengembalian');
            $return_data = [
                'id_peminjaman' => $data['id_peminjaman'],
                'tanggal_dikembalikan' => $data['tanggal_dikembalikan'],
                'denda_telat' => $fine_result['late_fine'],
                'total_denda' => $fine_result['total_fine'],
                'keterangan' => $data['keterangan'] ?? '',
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $builder->insert($return_data);
            $return_id = $this->db->insertID();
            
            if (!$return_id) {
                throw new \Exception('Gagal mendapatkan ID pengembalian');
            }
            
            // Insert ke detail_pengembalian per alat
            $alat_details = $this->getAlatDetailsForPeminjaman($data['id_peminjaman']);
            $detail_builder = $this->db->table('detail_pengembalian');
            
            foreach ($alat_details as $alat) {
                $alat_id = $alat->id_alat;
                $jumlah = $alat->jumlah;
                
                // Jika tidak ada kondisi spesifik untuk alat ini, gunakan kondisi default
                if (isset($alat_conditions[$alat_id])) {
                    $kondisi_alat = $alat_conditions[$alat_id];
                } else {
                    // Default semua dalam kondisi baik
                    $kondisi_alat = [
                        'baik' => $jumlah,
                        'rusak_ringan' => 0,
                        'rusak_berat' => 0,
                        'hilang' => 0
                    ];
                }
                
                // Siapkan data untuk insert dengan kolom kondisi terpisah
                $detail_data = [
                    'id_pengembalian' => $return_id,
                    'id_alat' => $alat_id,
                    'jumlah' => $jumlah,
                    'kondisi_baik' => $kondisi_alat['baik'] ?? 0,
                    'kondisi_rusak_ringan' => $kondisi_alat['rusak_ringan'] ?? 0,
                    'kondisi_rusak_berat' => $kondisi_alat['rusak_berat'] ?? 0,
                    'kondisi_hilang' => $kondisi_alat['hilang'] ?? 0,
                    'denda_kerusakan' => $fine_result['damage_fines'][$alat_id] ?? 0,
                    'status_pengembalian' => 'selesai',
                    'keterangan' => $data['keterangan'] ?? '',
                    'updated_at' => date('Y-m-d H:i:s')
                ];
                
                $detail_builder->insert($detail_data);
            }
            
            // Update status peminjaman menjadi 'selesai'
            $builder = $this->db->table('peminjaman');
            $builder->where('id_peminjaman', $data['id_peminjaman']);
            $builder->update(['status' => 'selesai']);
            
            // UPDATE STOK BERDASARKAN KONDISI ALAT
            foreach ($alat_details as $alat) {
                $alat_id = $alat->id_alat;
                $jumlah = $alat->jumlah;
                
                // Tentukan kondisi alat dari input
                if (isset($alat_conditions[$alat_id])) {
                    $kondisi_alat = $alat_conditions[$alat_id];
                } else {
                    $kondisi_alat = [
                        'baik' => $jumlah,
                        'rusak_ringan' => 0,
                        'rusak_berat' => 0,
                        'hilang' => 0
                    ];
                }
                
                // Update stok berdasarkan kondisi (dengan distribusi jumlah per kondisi)
                $this->updateStokByMultiCondition($alat_id, $kondisi_alat);
                
                // Catat log untuk setiap alat
                log_message('info', "[processReturnWithDamage] Alat ID {$alat_id} ({$alat->nama_alat}) dikembalikan dengan distribusi: baik {$kondisi_alat['baik']}, rusak ringan {$kondisi_alat['rusak_ringan']}, rusak berat {$kondisi_alat['rusak_berat']}, hilang {$kondisi_alat['hilang']}");
            }
            
            $this->db->transComplete();
            
            if ($this->db->transStatus() === false) {
                throw new \Exception('Transaksi gagal');
            }
            
            return [
                'return_id' => $return_id,
                'late_fine' => $fine_result['late_fine'],
                'damage_total' => $fine_result['damage_total'],
                'total_fine' => $fine_result['total_fine']
            ];
            
        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', '[Returns_model::processReturnWithDamage] Error: ' . $e->getMessage());
            throw new \Exception('Gagal memproses pengembalian: ' . $e->getMessage());
        }
    }
    
    /**
     * Mendapatkan pengembalian bulanan untuk chart
     */
    public function getMonthlyReturns($year = null)
    {
        if (!$year) {
            $year = date('Y');
        }
        
        $builder = $this->db->table('pengembalian');
        $builder->select("DATE_FORMAT(tanggal_dikembalikan, '%Y-%m') as bulan, 
                         COUNT(*) as jumlah_pengembalian,
                         SUM(total_denda) as total_denda");
        $builder->where("YEAR(tanggal_dikembalikan)", $year);
        $builder->groupBy("DATE_FORMAT(tanggal_dikembalikan, '%Y-%m')");
        $builder->orderBy('bulan', 'ASC');
        
        $result = $builder->get()->getResultArray();
        
        // Format hasil untuk chart
        $monthlyData = [];
        for ($i = 1; $i <= 12; $i++) {
            $month = sprintf('%04d-%02d', $year, $i);
            $monthlyData[$month] = [
                'returns' => 0,
                'fines' => 0
            ];
        }
        
        foreach ($result as $row) {
            $month = $row['bulan'];
            $monthlyData[$month] = [
                'returns' => (int)$row['jumlah_pengembalian'],
                'fines' => (float)$row['total_denda']
            ];
        }
        
        return $monthlyData;
    }
    
    /**
     * Mendapatkan pengguna dengan denda terbanyak
     */
    public function getTopUsersWithFines($limit = 10)
    {
        $builder = $this->db->table('pengembalian pg');
        $builder->select('u.nama, u.id_user, SUM(pg.total_denda) as total_denda, COUNT(pg.id_pengembalian) as jumlah_pengembalian');
        $builder->join('peminjaman p', 'p.id_peminjaman = pg.id_pengembalian');
        $builder->join('users u', 'u.id_user = p.id_user');
        $builder->where('pg.total_denda >', 0);
        $builder->groupBy('u.id_user');
        $builder->orderBy('total_denda', 'DESC');
        $builder->limit($limit);
        
        return $builder->get()->getResult();
    }
    
    /**
     * Mendapatkan alat yang paling sering dikembalikan dengan kondisi tidak baik
     */
    public function getMostDamagedTools($limit = 10)
    {
        $builder = $this->db->table('detail_pengembalian dp');
        $builder->select('a.nama_alat, 
                         COUNT(dp.id_detail_pengembalian) as jumlah_kembali,
                         SUM(dp.kondisi_rusak_ringan) as total_rusak_ringan,
                         SUM(dp.kondisi_rusak_berat) as total_rusak_berat,
                         SUM(dp.kondisi_hilang) as total_hilang,
                         SUM(dp.denda_kerusakan) as total_denda_kerusakan');
        $builder->join('alat a', 'a.id_alat = dp.id_alat');
        $builder->where('(dp.kondisi_rusak_ringan > 0 OR dp.kondisi_rusak_berat > 0 OR dp.kondisi_hilang > 0)');
        $builder->groupBy('a.id_alat');
        $builder->orderBy('jumlah_kembali', 'DESC');
        $builder->limit($limit);
        
        return $builder->get()->getResult();
    }
    
    /**
     * Mendapatkan peminjaman yang cocok untuk pengembalian
     */
    public function getLoanForReturn($loan_id)
    {
        $builder = $this->db->table('peminjaman p');
        $builder->select('p.*, u.nama as nama_peminjam, u.username, u.nisn, u.kelas, p.status as status_peminjaman');
        $builder->join('users u', 'u.id_user = p.id_user', 'left');
        $builder->where('p.id_peminjaman', $loan_id);
        
        // Hanya status 'proses_pengembalian' yang bisa dikonfirmasi
        $builder->where('p.status', 'proses_pengembalian');
        
        $loan = $builder->get()->getRow();
        
        if (!$loan) {
            return null;
        }
        
        // Tambahkan detail alat
        $loan->alat_details = $this->getAlatDetailsForPeminjaman($loan_id);
        $loan->total_items = $this->getTotalItemsForPeminjaman($loan_id);
        
        return $loan;
    }
    
    /**
     * Update data pengembalian
     */
    public function updateReturn($id, $data, $alat_conditions = [])
    {
        // Start transaction
        $this->db->transStart();
        
        try {
            // Update data pengembalian
            $builder = $this->db->table('pengembalian');
            $builder->where('id_pengembalian', $id);
            $builder->update($data);
            
            // Update detail_pengembalian jika ada data kondisi
            if (!empty($alat_conditions)) {
                $detail_builder = $this->db->table('detail_pengembalian');
                foreach ($alat_conditions as $alat_id => $kondisi) {
                    // Dapatkan jumlah dari detail_pengembalian yang sudah ada
                    $detail = $detail_builder->select('jumlah')
                        ->where('id_pengembalian', $id)
                        ->where('id_alat', $alat_id)
                        ->get()->getRow();
                    
                    $jumlah = $detail ? $detail->jumlah : 0;
                    
                    // Update data kondisi
                    $update_data = [
                        'kondisi_baik' => $kondisi['baik'] ?? 0,
                        'kondisi_rusak_ringan' => $kondisi['rusak_ringan'] ?? 0,
                        'kondisi_rusak_berat' => $kondisi['rusak_berat'] ?? 0,
                        'kondisi_hilang' => $kondisi['hilang'] ?? 0,
                        'updated_at' => date('Y-m-d H:i:s')
                    ];
                    
                    $detail_builder->where('id_pengembalian', $id);
                    $detail_builder->where('id_alat', $alat_id);
                    $detail_builder->update($update_data);
                }
            }
            
            $this->db->transComplete();
            
            return true;
            
        } catch (\Exception $e) {
            $this->db->transRollback();
            throw $e;
        }
    }
    
    /**
     * Hapus data pengembalian
     */
    public function deleteReturn($id)
    {
        // Start transaction
        $this->db->transStart();
        
        try {
            // Dapatkan id_peminjaman sebelum menghapus
            $return = $this->getReturnDetail($id);
            
            if (!$return) {
                return false;
            }
            
            // Dapatkan detail pengembalian untuk mengembalikan stok
            $detail_pengembalian = $this->getDetailPengembalian($id);
            
            // Kembalikan stok ke kondisi semula sebelum menghapus
            foreach ($detail_pengembalian as $detail) {
                // Siapkan array kondisi untuk revert
                $kondisi_alat = [
                    'baik' => $detail->kondisi_baik,
                    'rusak_ringan' => $detail->kondisi_rusak_ringan,
                    'rusak_berat' => $detail->kondisi_rusak_berat,
                    'hilang' => $detail->kondisi_hilang
                ];
                
                // Kembalikan stok berdasarkan kondisi (revert)
                $this->revertStokByMultiCondition($detail->id_alat, $kondisi_alat);
            }
            
            // Hapus data pengembalian (detail_pengembalian akan kehapus otomatis karena ON DELETE CASCADE)
            $builder = $this->db->table('pengembalian');
            $builder->where('id_pengembalian', $id);
            $builder->delete();
            
            // Update status peminjaman kembali ke 'proses_pengembalian'
            $builder = $this->db->table('peminjaman');
            $builder->where('id_peminjaman', $return->id_peminjaman);
            $builder->update(['status' => 'proses_pengembalian']);
            
            $this->db->transComplete();
            
            return true;
            
        } catch (\Exception $e) {
            $this->db->transRollback();
            throw $e;
        }
    }
    
    /**
     * Mengembalikan stok ke kondisi semula (untuk delete) - VERSI MULTI KONDISI
     */
    private function revertStokByMultiCondition($alat_id, $kondisi_alat)
    {
        $builder = $this->db->table('alat');
        
        // Kurangi stok baik
        if (isset($kondisi_alat['baik']) && $kondisi_alat['baik'] > 0) {
            $builder->where('id_alat', $alat_id)
                ->set('stok', 'stok - ' . (int)$kondisi_alat['baik'], false)
                ->update();
        }
        
        // Kurangi stok rusak ringan
        if (isset($kondisi_alat['rusak_ringan']) && $kondisi_alat['rusak_ringan'] > 0) {
            $builder->where('id_alat', $alat_id)
                ->set('stok_rusak_ringan', 'stok_rusak_ringan - ' . (int)$kondisi_alat['rusak_ringan'], false)
                ->update();
        }
        
        // Kurangi stok rusak berat
        if (isset($kondisi_alat['rusak_berat']) && $kondisi_alat['rusak_berat'] > 0) {
            $builder->where('id_alat', $alat_id)
                ->set('stok_rusak_berat', 'stok_rusak_berat - ' . (int)$kondisi_alat['rusak_berat'], false)
                ->update();
        }
        
        // Kurangi stok hilang
        if (isset($kondisi_alat['hilang']) && $kondisi_alat['hilang'] > 0) {
            $builder->where('id_alat', $alat_id)
                ->set('stok_hilang', 'stok_hilang - ' . (int)$kondisi_alat['hilang'], false)
                ->update();
        }
    }
    
    /**
     * Mendapatkan riwayat pengembalian oleh user
     */
    public function getUserReturnHistory($user_id, $limit = 10)
    {
        $builder = $this->db->table('pengembalian pg');
        $builder->select('pg.*, p.id_peminjaman, p.tanggal_pinjam, p.tanggal_kembali as jadwal_kembali');
        $builder->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman');
        $builder->where('p.id_user', $user_id);
        $builder->orderBy('pg.tanggal_dikembalikan', 'DESC');
        $builder->limit($limit);
        
        $returns = $builder->get()->getResult();
        
        // Tambahkan informasi alat
        foreach ($returns as $return) {
            $return->detail_pengembalian = $this->getDetailPengembalian($return->id_pengembalian);
            $return->alat_details = $this->getAlatDetailsForPeminjaman($return->id_peminjaman);
        }
        
        return $returns;
    }
    
    /**
     * Mendapatkan statistik pengembalian per kategori alat
     */
    public function getReturnStatsByCategory()
    {
        $builder = $this->db->table('detail_pengembalian dp');
        $builder->select('k.nama_kategori, 
                         COUNT(DISTINCT dp.id_pengembalian) as jumlah_pengembalian,
                         SUM(dp.jumlah) as total_item,
                         SUM(CASE WHEN (dp.kondisi_rusak_ringan > 0 OR dp.kondisi_rusak_berat > 0 OR dp.kondisi_hilang > 0) THEN 1 ELSE 0 END) as rusak,
                         SUM(dp.denda_kerusakan) as total_denda_kerusakan');
        $builder->join('alat a', 'a.id_alat = dp.id_alat');
        $builder->join('kategori k', 'k.id_kategori = a.id_kategori');
        $builder->groupBy('k.id_kategori');
        $builder->orderBy('jumlah_pengembalian', 'DESC');
        
        return $builder->get()->getResult();
    }
    
    /**
     * Mendapatkan peminjaman terlambat yang belum dikembalikan
     */
    public function getOverdueLoans()
{
    $today = date('Y-m-d');
    
    $builder = $this->db->table('peminjaman p');
    $builder->select('p.*, u.nama as nama_peminjam');
    $builder->join('users u', 'u.id_user = p.id_user', 'left');
    $builder->where('p.status', 'proses_pengembalian');
    $builder->where('p.tanggal_kembali <', $today);
    $builder->orderBy('p.tanggal_kembali', 'ASC');
    
    $loans = $builder->get()->getResult();
    
    // Tambahkan informasi alat
    foreach ($loans as $loan) {
        $loan->alat_details = $this->getAlatDetailsForPeminjaman($loan->id_peminjaman);
        $loan->total_items = $this->getTotalItemsForPeminjaman($loan->id_peminjaman);
        
        // Hitung total harga alat yang dipinjam
        $total_harga_alat = $this->getTotalHargaAlatForPeminjaman($loan->id_peminjaman);
        
        // Hitung denda harian (3% per hari dari total harga alat)
        $days_late = floor((strtotime($today) - strtotime($loan->tanggal_kembali)) / (60 * 60 * 24));
        $loan->denda_telat = $total_harga_alat * 0.03 * $days_late;
        $loan->hari_terlambat = $days_late;
        $loan->total_harga_alat = $total_harga_alat;
    }
    
    return $loans;
}
    
    /**
     * Mendapatkan ringkasan pengembalian per periode
     */
    public function getReturnSummary($start_date, $end_date)
    {
        $builder = $this->db->table('pengembalian pg');
        $builder->select('COUNT(pg.id_pengembalian) as total_pengembalian,
                         SUM(pg.total_denda) as total_denda,
                         COUNT(CASE WHEN pg.total_denda > 0 THEN 1 END) as jumlah_terlambat');
        $builder->where('pg.tanggal_dikembalikan >=', $start_date);
        $builder->where('pg.tanggal_dikembalikan <=', $end_date);
        
        return $builder->get()->getRow();
    }

    /**
     * Mendapatkan pengajuan pengembalian yang menunggu konfirmasi
     * (Sekarang menggunakan tabel peminjaman, karena pengembalian langsung selesai)
     */
    public function getPendingConfirmations()
{
    $builder = $this->db->table('peminjaman p');
    $builder->select('p.*, 
                     u.nama as nama_peminjam, u.nisn, u.kelas,
                     NULL as id_pengembalian,
                     NULL as tanggal_dikembalikan,
                     0 as denda_telat,
                     0 as total_denda');
    $builder->join('users u', 'u.id_user = p.id_user', 'left');
    $builder->where('p.status', 'proses_pengembalian');
    $builder->orderBy('p.tanggal_kembali', 'ASC');
    
    $returns = $builder->get()->getResult();
    
    // Tambahkan informasi alat untuk setiap pengembalian
    foreach ($returns as $return) {
        $return->alat_details = $this->getAlatDetailsForPeminjaman($return->id_peminjaman);
        $return->total_items = $this->getTotalItemsForPeminjaman($return->id_peminjaman);
        
        // Hitung total harga alat yang dipinjam
        $total_harga_alat = $this->getTotalHargaAlatForPeminjaman($return->id_peminjaman);
        
        // Hitung denda keterlambatan (3% per hari dari total harga alat)
        $today = date('Y-m-d');
        if ($return->tanggal_kembali < $today) {
            $due_date = new \DateTime($return->tanggal_kembali);
            $today_obj = new \DateTime($today);
            $interval = $today_obj->diff($due_date);
            $return->hari_terlambat = $interval->days;
            $return->denda_telat = $total_harga_alat * 0.03 * $interval->days;
            $return->total_harga_alat = $total_harga_alat;
        } else {
            $return->hari_terlambat = 0;
            $return->denda_telat = 0;
            $return->total_harga_alat = $total_harga_alat;
        }
    }
    
    return $returns;
}

public function getConfirmationDetail($id_peminjaman)
{
    $builder = $this->db->table('peminjaman p');
    $builder->select('p.*, 
                     u.nama as nama_peminjam, u.nisn, u.kelas, u.no_hp,
                     NULL as id_pengembalian,
                     NULL as tanggal_dikembalikan,
                     0 as denda_telat,
                     0 as total_denda');
    $builder->join('users u', 'u.id_user = p.id_user', 'left');
    $builder->where('p.id_peminjaman', $id_peminjaman);
    $builder->where('p.status', 'proses_pengembalian');
    
    $return = $builder->get()->getRow();
    
    if (!$return) {
        return null;
    }
    
    // Tambahkan detail alat
    $return->alat_details = $this->getAlatDetailsForPeminjaman($return->id_peminjaman);
    $return->total_items = $this->getTotalItemsForPeminjaman($return->id_peminjaman);
    
    // Hitung total harga alat yang dipinjam
    $total_harga_alat = $this->getTotalHargaAlatForPeminjaman($return->id_peminjaman);
    
    // Hitung denda keterlambatan (3% per hari dari total harga alat)
    $today = date('Y-m-d');
    if ($return->tanggal_kembali < $today) {
        $due_date = new \DateTime($return->tanggal_kembali);
        $today_obj = new \DateTime($today);
        $interval = $today_obj->diff($due_date);
        $return->hari_terlambat = $interval->days;
        $return->denda_telat = $total_harga_alat * 0.03 * $interval->days;
        $return->total_harga_alat = $total_harga_alat;
    } else {
        $return->hari_terlambat = 0;
        $return->denda_telat = 0;
        $return->total_harga_alat = $total_harga_alat;
    }
    
    return $return;
}

    /**
     * Fungsi untuk konfirmasi pengembalian dari peminjam
     */
    public function confirmUserReturn($id_peminjaman, $data, $alat_conditions = [])
    {
        // Start transaction
        $this->db->transStart();
        
        try {
            // Hitung ulang denda untuk memastikan akurasi
            $fine_result = $this->calculateTotalFine(
                $id_peminjaman,
                $data['tanggal_dikembalikan'],
                $alat_conditions
            );
            
            // Insert ke tabel pengembalian
            $builder = $this->db->table('pengembalian');
            $return_data = [
                'id_peminjaman' => $id_peminjaman,
                'tanggal_dikembalikan' => $data['tanggal_dikembalikan'],
                'denda_telat' => $fine_result['late_fine'],
                'total_denda' => $fine_result['total_fine'],
                'keterangan' => $data['keterangan'] ?? '',
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $builder->insert($return_data);
            $return_id = $this->db->insertID();
            
            if (!$return_id) {
                throw new \Exception('Gagal mendapatkan ID pengembalian');
            }
            
            // Insert ke detail_pengembalian per alat
            $alat_details = $this->getAlatDetailsForPeminjaman($id_peminjaman);
            $detail_builder = $this->db->table('detail_pengembalian');
            
            foreach ($alat_details as $alat) {
                $alat_id = $alat->id_alat;
                $jumlah = $alat->jumlah;
                
                // Ambil kondisi untuk alat ini
                if (isset($alat_conditions[$alat_id])) {
                    $kondisi_alat = $alat_conditions[$alat_id];
                } else {
                    // Default semua dalam kondisi baik
                    $kondisi_alat = [
                        'baik' => $jumlah,
                        'rusak_ringan' => 0,
                        'rusak_berat' => 0,
                        'hilang' => 0
                    ];
                }
                
                // Siapkan data untuk insert dengan kolom kondisi terpisah
                $detail_data = [
                    'id_pengembalian' => $return_id,
                    'id_alat' => $alat_id,
                    'jumlah' => $jumlah,
                    'kondisi_baik' => $kondisi_alat['baik'] ?? 0,
                    'kondisi_rusak_ringan' => $kondisi_alat['rusak_ringan'] ?? 0,
                    'kondisi_rusak_berat' => $kondisi_alat['rusak_berat'] ?? 0,
                    'kondisi_hilang' => $kondisi_alat['hilang'] ?? 0,
                    'denda_kerusakan' => $fine_result['damage_fines'][$alat_id] ?? 0,
                    'status_pengembalian' => 'selesai',
                    'keterangan' => $data['keterangan'] ?? '',
                    'updated_at' => date('Y-m-d H:i:s')
                ];
                
                $detail_builder->insert($detail_data);
            }
            
            // Update status peminjaman menjadi 'selesai'
            $builder = $this->db->table('peminjaman');
            $builder->where('id_peminjaman', $id_peminjaman);
            $builder->update(['status' => 'selesai']);
            
            // UPDATE STOK BERDASARKAN KONDISI ALAT
            foreach ($alat_details as $alat) {
                $alat_id = $alat->id_alat;
                $jumlah = $alat->jumlah;
                
                // Ambil kondisi untuk alat ini
                if (isset($alat_conditions[$alat_id])) {
                    $kondisi_alat = $alat_conditions[$alat_id];
                } else {
                    $kondisi_alat = [
                        'baik' => $jumlah,
                        'rusak_ringan' => 0,
                        'rusak_berat' => 0,
                        'hilang' => 0
                    ];
                }
                
                // Update stok berdasarkan kondisi (dengan distribusi jumlah per kondisi)
                $this->updateStokByMultiCondition($alat_id, $kondisi_alat);
                
                // Catat log untuk setiap alat
                log_message('info', "[confirmUserReturn] Alat ID {$alat_id} dikembalikan dengan distribusi: baik {$kondisi_alat['baik']}, rusak ringan {$kondisi_alat['rusak_ringan']}, rusak berat {$kondisi_alat['rusak_berat']}, hilang {$kondisi_alat['hilang']}");
            }
            
            $this->db->transComplete();
            
            if ($this->db->transStatus() === false) {
                throw new \Exception('Transaksi gagal');
            }
            
            return true;
            
        } catch (\Exception $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Update stok berdasarkan kondisi alat - VERSI MULTI KONDISI
     * LOGIKA YANG BENAR: Stok utama SUDAH berkurang saat peminjaman
     * Saat pengembalian, kita hanya MEMINDAHKAN ke kolom stok sesuai kondisi
     */
    private function updateStokByMultiCondition($alat_id, $kondisi_alat)
    {
        $builder = $this->db->table('alat');
        
        // Kembalikan ke stok utama (stok utama bertambah) untuk kondisi baik
        if (isset($kondisi_alat['baik']) && $kondisi_alat['baik'] > 0) {
            $builder->where('id_alat', $alat_id)
                ->set('stok', 'stok + ' . (int)$kondisi_alat['baik'], false)
                ->update();
        }
        
        // Tambah ke stok rusak ringan
        if (isset($kondisi_alat['rusak_ringan']) && $kondisi_alat['rusak_ringan'] > 0) {
            $builder->where('id_alat', $alat_id)
                ->set('stok_rusak_ringan', 'stok_rusak_ringan + ' . (int)$kondisi_alat['rusak_ringan'], false)
                ->update();
        }
        
        // Tambah ke stok rusak berat
        if (isset($kondisi_alat['rusak_berat']) && $kondisi_alat['rusak_berat'] > 0) {
            $builder->where('id_alat', $alat_id)
                ->set('stok_rusak_berat', 'stok_rusak_berat + ' . (int)$kondisi_alat['rusak_berat'], false)
                ->update();
        }
        
        // Tambah ke stok hilang
        if (isset($kondisi_alat['hilang']) && $kondisi_alat['hilang'] > 0) {
            $builder->where('id_alat', $alat_id)
                ->set('stok_hilang', 'stok_hilang + ' . (int)$kondisi_alat['hilang'], false)
                ->update();
        }
    }

    /**
     * Tolak pengajuan pengembalian
     */
    public function rejectReturn($id_peminjaman, $alasan)
    {
        // Start transaction
        $this->db->transStart();
        
        try {
            // Update status peminjaman kembali ke 'dipinjam' atau beri catatan
            $builder = $this->db->table('peminjaman');
            $builder->where('id_peminjaman', $id_peminjaman);
            $builder->where('status', 'proses_pengembalian');
            $builder->update([
                'status' => 'dipinjam', // Kembalikan ke status dipinjam
                'keterangan' => 'Pengembalian ditolak: ' . $alasan
            ]);
            
            $this->db->transComplete();
            
            return true;
            
        } catch (\Exception $e) {
            $this->db->transRollback();
            throw $e;
        }
    }

    /**
     * Mendapatkan statistik pengembalian dengan data yang lebih akurat
     */
    public function getAccurateStats()
    {
        $stats = [];
        
        // Total peminjaman yang statusnya 'proses_pengembalian' (menunggu konfirmasi)
        $builder = $this->db->table('peminjaman');
        $builder->where('status', 'proses_pengembalian');
        $stats['pending'] = $builder->countAllResults();
        
        // Total pengembalian selesai
        $builder = $this->db->table('pengembalian');
        $stats['completed'] = $builder->countAllResults();
        
        // Pengembalian tepat waktu (tanpa denda)
        $builder = $this->db->table('pengembalian');
        $builder->where('total_denda', 0);
        $stats['ontime'] = $builder->countAllResults();
        
        // Pengembalian terlambat (dengan denda)
        $builder = $this->db->table('pengembalian');
        $builder->where('total_denda >', 0);
        $stats['late'] = $builder->countAllResults();
        
        // Total denda
        $builder = $this->db->table('pengembalian');
        $builder->selectSum('total_denda', 'total_denda');
        $result = $builder->get()->getRow();
        $stats['total_fines'] = $result->total_denda ?? 0;
        
        // Total item yang dikembalikan
        $builder = $this->db->table('detail_pengembalian');
        $builder->selectSum('jumlah', 'total_items');
        $result_items = $builder->get()->getRow();
        $stats['total_items'] = $result_items->total_items ?? 0;
        
        return $stats;
    }

    /**
     * Menghitung denda keterlambatan
     * @param int $loan_id ID peminjaman
     * @param string $return_date Tanggal pengembalian (Y-m-d)
     * @return int Denda keterlambatan (Rp 5.000 per hari)
     */
    public function calculateFine($loan_id, $return_date)
{
    // Get loan details
    $builder = $this->db->table('peminjaman');
    $builder->select('tanggal_kembali');
    $builder->where('id_peminjaman', $loan_id);
    $loan = $builder->get()->getRow();
    
    if (!$loan || !$loan->tanggal_kembali) {
        return 0;
    }
    
    // Hitung total harga semua alat yang dipinjam
    $total_harga_alat = $this->getTotalHargaAlatForPeminjaman($loan_id);
    
    if ($total_harga_alat <= 0) {
        return 0;
    }
    
    $due_date = new \DateTime($loan->tanggal_kembali);
    $return_date_obj = new \DateTime($return_date);
    
    // Set time to 00:00:00 for accurate date comparison
    $due_date->setTime(0, 0, 0);
    $return_date_obj->setTime(0, 0, 0);
    
    // Jika pengembalian lebih awal atau tepat waktu (return_date <= due_date)
    if ($return_date_obj <= $due_date) {
        return 0;
    }
    
    // Hitung selisih hari
    $interval = $return_date_obj->diff($due_date);
    $days_late = $interval->days;
    
    // Denda 3% per hari dari total harga alat
    return $total_harga_alat * 0.03 * $days_late;
}
private function getTotalHargaAlatForPeminjaman($loan_id)
{
    $builder = $this->db->table('detail_peminjaman dp');
    $builder->select('SUM(dp.jumlah * a.harga_beli) as total_harga');
    $builder->join('alat a', 'a.id_alat = dp.id_alat');
    $builder->where('dp.id_peminjaman', $loan_id);
    $result = $builder->get()->getRow();
    
    return (float)($result->total_harga ?? 0);
}

    /**
     * Menghitung denda kerusakan berdasarkan kondisi alat - VERSI MULTI KONDISI
     * @param int $loan_id ID peminjaman
     * @param array $alat_conditions Array kondisi per alat [id_alat => ['baik' => x, 'rusak_ringan' => y, 'rusak_berat' => z, 'hilang' => w]]
     * @return array ['damage_fines' => array per alat, 'damage_total' => total denda kerusakan]
     */
    public function calculateDamageFines($loan_id, $alat_conditions = [])
    {
        $damage_fines = [];
        $damage_total = 0;
        
        // Jika tidak ada kondisi yang diberikan, kembalikan 0
        if (empty($alat_conditions)) {
            return [
                'damage_fines' => [],
                'damage_total' => 0
            ];
        }
        
        // Ambil detail peminjaman beserta harga alat
        $builder = $this->db->table('detail_peminjaman dp');
        $builder->select('dp.id_alat, dp.jumlah, a.harga_beli, a.kondisi as kondisi_sekarang, a.nama_alat');
        $builder->join('alat a', 'a.id_alat = dp.id_alat');
        $builder->where('dp.id_peminjaman', $loan_id);
        $detail_alat = $builder->get()->getResult();
        
        log_message('debug', 'calculateDamageFines - detail_alat: ' . json_encode($detail_alat));
        log_message('debug', 'calculateDamageFines - alat_conditions: ' . json_encode($alat_conditions));
        
        foreach ($detail_alat as $alat) {
            $alat_id = $alat->id_alat;
            
            // Cek apakah ada kondisi untuk alat ini
            if (isset($alat_conditions[$alat_id])) {
                $kondisi = $alat_conditions[$alat_id];
                $harga = $alat->harga_beli;
                $jumlah_total = $alat->jumlah;
                
                // Hitung denda untuk setiap kategori kondisi
                $denda_total_alat = 0;
                
                // Denda untuk rusak ringan
                if (isset($kondisi['rusak_ringan']) && $kondisi['rusak_ringan'] > 0) {
                    $denda_total_alat += ($harga * 0.25) * $kondisi['rusak_ringan'];
                }
                
                // Denda untuk rusak berat
                if (isset($kondisi['rusak_berat']) && $kondisi['rusak_berat'] > 0) {
                    $denda_total_alat += ($harga * 0.7) * $kondisi['rusak_berat'];
                }
                
                // Denda untuk hilang
                if (isset($kondisi['hilang']) && $kondisi['hilang'] > 0) {
                    $denda_total_alat += ($harga * 1) * $kondisi['hilang'];
                }
                
                // Baik tidak kena denda
                
                $damage_fines[$alat_id] = $denda_total_alat;
                $damage_total += $denda_total_alat;
                
                log_message('info', "[calculateDamageFines] Alat ID {$alat_id} ({$alat->nama_alat}): " . 
                    "Baik: " . ($kondisi['baik'] ?? 0) . 
                    ", Rusak Ringan: " . ($kondisi['rusak_ringan'] ?? 0) . 
                    ", Rusak Berat: " . ($kondisi['rusak_berat'] ?? 0) . 
                    ", Hilang: " . ($kondisi['hilang'] ?? 0) . 
                    ", Harga {$harga}, Total Denda {$denda_total_alat}");
            }
        }
        
        return [
            'damage_fines' => $damage_fines,
            'damage_total' => $damage_total
        ];
    }

    /**
     * Hitung total denda (keterlambatan + kerusakan) - VERSI MULTI KONDISI
     * @param int $loan_id ID peminjaman
     * @param string $return_date Tanggal pengembalian
     * @param array $alat_conditions Array kondisi per alat [id_alat => ['baik' => x, 'rusak_ringan' => y, 'rusak_berat' => z, 'hilang' => w]]
     * @return array Hasil perhitungan denda
     */
    public function calculateTotalFine($loan_id, $return_date, $alat_conditions = [])
    {
        // Hitung denda keterlambatan
        $late_fine = $this->calculateFine($loan_id, $return_date);
        
        // Hitung denda kerusakan berdasarkan kondisi PER ITEM
        $damage_result = $this->calculateDamageFines($loan_id, $alat_conditions);
        
        // Hitung selisih hari untuk informasi
        $hari_terlambat = 0;
        $builder = $this->db->table('peminjaman');
        $builder->select('tanggal_kembali');
        $builder->where('id_peminjaman', $loan_id);
        $loan = $builder->get()->getRow();
        
        if ($loan && $loan->tanggal_kembali) {
            $due_date = new \DateTime($loan->tanggal_kembali);
            $return_date_obj = new \DateTime($return_date);
            $due_date->setTime(0, 0, 0);
            $return_date_obj->setTime(0, 0, 0);
            
            if ($return_date_obj > $due_date) {
                $interval = $return_date_obj->diff($due_date);
                $hari_terlambat = $interval->days;
            }
        }
        
        return [
            'late_fine' => $late_fine,
            'hari_terlambat' => $hari_terlambat,
            'damage_fines' => $damage_result['damage_fines'],
            'damage_total' => $damage_result['damage_total'],
            'total_fine' => $late_fine + $damage_result['damage_total']
        ];
    }

    /**
     * Proses pengembalian dengan status selesai (versi sederhana)
     */
    public function processReturn($data, $alat_conditions = [])
    {
        // Start transaction
        $this->db->transStart();
        
        try {
            // Hitung denda berdasarkan kondisi yang dipilih
            $fine_result = $this->calculateTotalFine(
                $data['id_peminjaman'],
                $data['tanggal_dikembalikan'],
                $alat_conditions
            );
            
            // Insert ke tabel pengembalian
            $builder = $this->db->table('pengembalian');
            $return_data = [
                'id_peminjaman' => $data['id_peminjaman'],
                'tanggal_dikembalikan' => $data['tanggal_dikembalikan'],
                'denda_telat' => $fine_result['late_fine'],
                'total_denda' => $fine_result['total_fine'],
                'keterangan' => $data['keterangan'] ?? '',
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $builder->insert($return_data);
            $return_id = $this->db->insertID();
            
            // Validasi insert ID
            if (!$return_id) {
                throw new \Exception('Gagal mendapatkan ID pengembalian');
            }
            
            // Insert ke detail_pengembalian per alat
            $alat_details = $this->getAlatDetailsForPeminjaman($data['id_peminjaman']);
            $detail_builder = $this->db->table('detail_pengembalian');
            
            foreach ($alat_details as $alat) {
                $alat_id = $alat->id_alat;
                $jumlah = $alat->jumlah;
                
                // Ambil kondisi untuk alat ini
                if (isset($alat_conditions[$alat_id])) {
                    $kondisi_alat = $alat_conditions[$alat_id];
                } else {
                    // Default semua dalam kondisi baik
                    $kondisi_alat = [
                        'baik' => $jumlah,
                        'rusak_ringan' => 0,
                        'rusak_berat' => 0,
                        'hilang' => 0
                    ];
                }
                
                // Siapkan data untuk insert dengan kolom kondisi terpisah
                $detail_data = [
                    'id_pengembalian' => $return_id,
                    'id_alat' => $alat_id,
                    'jumlah' => $jumlah,
                    'kondisi_baik' => $kondisi_alat['baik'] ?? 0,
                    'kondisi_rusak_ringan' => $kondisi_alat['rusak_ringan'] ?? 0,
                    'kondisi_rusak_berat' => $kondisi_alat['rusak_berat'] ?? 0,
                    'kondisi_hilang' => $kondisi_alat['hilang'] ?? 0,
                    'denda_kerusakan' => $fine_result['damage_fines'][$alat_id] ?? 0,
                    'status_pengembalian' => 'selesai',
                    'keterangan' => $data['keterangan'] ?? '',
                    'updated_at' => date('Y-m-d H:i:s')
                ];
                
                $detail_builder->insert($detail_data);
            }
            
            // Update status peminjaman menjadi 'selesai'
            $builder = $this->db->table('peminjaman');
            $builder->where('id_peminjaman', $data['id_peminjaman']);
            $builder->update(['status' => 'selesai']);
            
            // UPDATE STOK BERDASARKAN KONDISI ALAT
            foreach ($alat_details as $alat) {
                $alat_id = $alat->id_alat;
                $jumlah = $alat->jumlah;
                
                // Ambil kondisi untuk alat ini
                if (isset($alat_conditions[$alat_id])) {
                    $kondisi_alat = $alat_conditions[$alat_id];
                } else {
                    $kondisi_alat = [
                        'baik' => $jumlah,
                        'rusak_ringan' => 0,
                        'rusak_berat' => 0,
                        'hilang' => 0
                    ];
                }
                
                // Update stok berdasarkan kondisi (dengan distribusi jumlah per kondisi)
                $this->updateStokByMultiCondition($alat_id, $kondisi_alat);
                
                // Catat log untuk setiap alat
                log_message('info', "[processReturn] Alat ID {$alat_id} ({$alat->nama_alat}) dikembalikan dengan distribusi: baik {$kondisi_alat['baik']}, rusak ringan {$kondisi_alat['rusak_ringan']}, rusak berat {$kondisi_alat['rusak_berat']}, hilang {$kondisi_alat['hilang']}");
            }
            
            // Catat log aktivitas
if (function_exists('session')) {
    $log_detail = [
        'id_pengembalian' => $return_id,
        'id_peminjaman' => $data['id_peminjaman'],
        'hari_terlambat' => $fine_result['hari_terlambat'],
        'denda_telat' => $fine_result['late_fine'],
        'denda_kerusakan_per_alat' => $fine_result['damage_fines'],
        'total_denda_kerusakan' => $fine_result['damage_total'],
        'total_denda' => $fine_result['total_fine']
    ];
    
    $this->db->table('log_aktivitas')->insert([
        'id_user' => session()->get('petugas_id') ?? 1,
        'aktivitas' => "Pengembalian #{$return_id} - Peminjaman #{$data['id_peminjaman']} | Terlambat: {$fine_result['hari_terlambat']} hari (Denda: Rp" . number_format($fine_result['late_fine'], 0, ',', '.') . ") | Denda Kerusakan: Rp" . number_format($fine_result['damage_total'], 0, ',', '.') . " | Total Denda: Rp" . number_format($fine_result['total_fine'], 0, ',', '.'),
        'waktu' => date('Y-m-d H:i:s')
    ]);
}
            
            $this->db->transComplete();
            
            if ($this->db->transStatus() === false) {
                throw new \Exception('Transaksi gagal');
            }
            
            return $return_id;
            
        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', '[Returns_model::processReturn] Error: ' . $e->getMessage());
            throw new \Exception('Gagal memproses pengembalian: ' . $e->getMessage());
        }
    }

    /**
     * Cek kondisi alat setelah update (hanya untuk pengecekan, tidak mengubah)
     */
    public function checkAlatConditions($peminjaman_id)
    {
        $builder = $this->db->table('detail_peminjaman dp');
        $builder->select('dp.id_alat, a.nama_alat, a.kondisi as kondisi_sekarang');
        $builder->join('alat a', 'a.id_alat = dp.id_alat');
        $builder->where('dp.id_peminjaman', $peminjaman_id);
        
        return $builder->get()->getResult();
    }

    /**
     * Update stok berdasarkan kondisi alat - VERSI SINGLE KONDISI (untuk kompatibilitas ke belakang)
     */
    private function updateStokByCondition($alat_id, $jumlah, $kondisi)
    {
        $builder = $this->db->table('alat');
        
        switch ($kondisi) {
            case 'baik':
                // Kembalikan ke stok utama (stok utama bertambah)
                $builder->where('id_alat', $alat_id)
                    ->set('stok', 'stok + ' . (int)$jumlah, false)
                    ->update();
                break;
                
            case 'rusak_ringan':
                // Tambah ke stok rusak ringan
                $builder->where('id_alat', $alat_id)
                    ->set('stok_rusak_ringan', 'stok_rusak_ringan + ' . (int)$jumlah, false)
                    ->update();
                break;
                
            case 'rusak_berat':
                // Tambah ke stok rusak berat
                $builder->where('id_alat', $alat_id)
                    ->set('stok_rusak_berat', 'stok_rusak_berat + ' . (int)$jumlah, false)
                    ->update();
                break;
                
            case 'hilang':
                // Tambah ke stok hilang
                $builder->where('id_alat', $alat_id)
                    ->set('stok_hilang', 'stok_hilang + ' . (int)$jumlah, false)
                    ->update();
                break;
                
            default:
                // Default ke stok utama (kembalikan)
                $builder->where('id_alat', $alat_id)
                    ->set('stok', 'stok + ' . (int)$jumlah, false)
                    ->update();
                break;
        }
    }

    /**
     * Mendapatkan denda kerusakan per alat untuk pengembalian tertentu
     */
    public function getDamageFinesByReturn($return_id)
    {
        $builder = $this->db->table('detail_pengembalian dp');
        $builder->select('dp.*, a.nama_alat, a.harga_beli');
        $builder->join('alat a', 'a.id_alat = dp.id_alat');
        $builder->where('dp.id_pengembalian', $return_id);
        $builder->where('dp.denda_kerusakan >', 0);
        
        return $builder->get()->getResult();
    }

    /**
     * Mendapatkan total denda kerusakan untuk pengembalian tertentu
     */
    public function getTotalDamageFines($return_id)
    {
        $builder = $this->db->table('detail_pengembalian');
        $builder->selectSum('denda_kerusakan', 'total');
        $builder->where('id_pengembalian', $return_id);
        $result = $builder->get()->getRow();
        
        return $result->total ?? 0;
    }

    /**
     * Mendapatkan kondisi pengembalian dalam format teks
     */
    public function getKondisiText($detail)
    {
        $kondisi = [];
        if ($detail->kondisi_baik > 0) {
            $kondisi[] = "Baik: {$detail->kondisi_baik}";
        }
        if ($detail->kondisi_rusak_ringan > 0) {
            $kondisi[] = "Rusak Ringan: {$detail->kondisi_rusak_ringan}";
        }
        if ($detail->kondisi_rusak_berat > 0) {
            $kondisi[] = "Rusak Berat: {$detail->kondisi_rusak_berat}";
        }
        if ($detail->kondisi_hilang > 0) {
            $kondisi[] = "Hilang: {$detail->kondisi_hilang}";
        }
        
        return implode(', ', $kondisi);
    }

    public function getFinePaymentInfo($return_id)
    {
        $builder = $this->db->table('pengembalian pg');
        $builder->select('pg.*, p.id_user, u.nama as nama_peminjam, u.nisn, u.kelas, u.no_hp');
        $builder->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman');
        $builder->join('users u', 'u.id_user = p.id_user');
        $builder->where('pg.id_pengembalian', $return_id);
        
        $return = $builder->get()->getRow();
        
        if (!$return) {
            return null;
        }
        
        // Hitung total yang sudah dibayar
        $paid_builder = $this->db->table('pembayaran_denda');
        $paid_builder->selectSum('jumlah_dibayar', 'total_dibayar');
        $paid_builder->where('id_pengembalian', $return_id);
        $paid_result = $paid_builder->get()->getRow();
        
        $return->total_dibayar = $paid_result->total_dibayar ?? 0;
        $return->sisa_denda = $return->total_denda - $return->total_dibayar;
        
        // Ambil riwayat pembayaran
        $history_builder = $this->db->table('pembayaran_denda');
        $history_builder->select('*');
        $history_builder->where('id_pengembalian', $return_id);
        $history_builder->orderBy('created_at', 'DESC');
        $return->payment_history = $history_builder->get()->getResult();
        
        return $return;
    }
    
    /**
     * Proses pembayaran denda
     */
    public function processPayment($return_id, $data)
    {
        // Start transaction
        $this->db->transStart();
        
        try {
            // Ambil informasi pengembalian
            $builder = $this->db->table('pengembalian');
            $builder->select('id_peminjaman, total_denda');
            $builder->where('id_pengembalian', $return_id);
            $return = $builder->get()->getRow();
            
            if (!$return) {
                throw new \Exception('Data pengembalian tidak ditemukan');
            }
            
            // Hitung total yang sudah dibayar sebelumnya
            $paid_builder = $this->db->table('pembayaran_denda');
            $paid_builder->selectSum('jumlah_dibayar', 'total_dibayar');
            $paid_builder->where('id_pengembalian', $return_id);
            $paid_result = $paid_builder->get()->getRow();
            $total_dibayar_sebelumnya = $paid_result->total_dibayar ?? 0;
            
            $jumlah_dibayar = $data['jumlah_dibayar'];
            $total_denda = $return->total_denda;
            $total_dibayar_baru = $total_dibayar_sebelumnya + $jumlah_dibayar;
            $sisa_denda = $total_denda - $total_dibayar_baru;
            
            // Tentukan status pembayaran
            if ($sisa_denda <= 0) {
                $status = 'lunas';
                $sisa_denda = 0;
            } else {
                $status = 'sebagian';
            }
            
            // Insert pembayaran
            $payment_data = [
                'id_pengembalian' => $return_id,
                'id_user' => $data['id_user'],
                'jumlah_dibayar' => $jumlah_dibayar,
                'sisa_denda' => $sisa_denda,
                'metode_pembayaran' => $data['metode_pembayaran'],
                'keterangan' => $data['keterangan'] ?? null,
                'status' => $status,
                'dibayar_oleh' => $data['dibayar_oleh']
            ];
            
            $payment_builder = $this->db->table('pembayaran_denda');
            $payment_builder->insert($payment_data);
            $payment_id = $this->db->insertID();
            
            // Update status pembayaran di tabel pengembalian
            $return_builder = $this->db->table('pengembalian');
            $return_builder->where('id_pengembalian', $return_id);
            $return_builder->update(['status_pembayaran' => $status]);
            
            // Catat log aktivitas
            $log_builder = $this->db->table('log_aktivitas');
            $log_builder->insert([
                'id_user' => session()->get('petugas_id') ?? 1,
                'aktivitas' => "Pembayaran denda #{$payment_id} - Pengembalian #{$return_id} - Jumlah: Rp " . number_format($jumlah_dibayar, 0, ',', '.') . " - Status: {$status}",
                'waktu' => date('Y-m-d H:i:s')
            ]);
            
            // Kirim notifikasi ke peminjam
            $this->sendPaymentNotification($return->id_peminjaman, $return_id, $jumlah_dibayar, $sisa_denda, $status);
            
            $this->db->transComplete();
            
            if ($this->db->transStatus() === false) {
                throw new \Exception('Transaksi gagal');
            }
            
            return [
                'payment_id' => $payment_id,
                'status' => $status,
                'total_dibayar' => $total_dibayar_baru,
                'sisa_denda' => $sisa_denda
            ];
            
        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', '[Returns_model::processPayment] Error: ' . $e->getMessage());
            throw new \Exception('Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }
    
    /**
     * Kirim notifikasi pembayaran ke peminjam
     */
    private function sendPaymentNotification($peminjaman_id, $return_id, $jumlah_dibayar, $sisa_denda, $status)
    {
        // Ambil id_user dari peminjaman
        $builder = $this->db->table('peminjaman');
        $builder->select('id_user');
        $builder->where('id_peminjaman', $peminjaman_id);
        $peminjaman = $builder->get()->getRow();
        
        if (!$peminjaman) {
            return;
        }
        
        $id_user = $peminjaman->id_user;
        
        if ($status == 'lunas') {
            $judul = 'Pembayaran Denda Lunas';
            $isi = "Pembayaran denda sebesar Rp " . number_format($jumlah_dibayar, 0, ',', '.') . " telah diterima. Denda Anda telah lunas.";
        } else {
            $judul = 'Pembayaran Denda Sebagian';
            $isi = "Pembayaran denda sebesar Rp " . number_format($jumlah_dibayar, 0, ',', '.') . " telah diterima. Sisa denda: Rp " . number_format($sisa_denda, 0, ',', '.');
        }
        
        $notif_builder = $this->db->table('notifikasi');
        $notif_builder->insert([
            'id_user' => $id_user,
            'judul' => $judul,
            'isi' => $isi,
            'tipe' => 'denda',
            'id_referensi' => $return_id,
            'is_dibaca' => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * Mendapatkan riwayat pembayaran untuk pengembalian tertentu
     */
    public function getPaymentHistory($return_id)
    {
        $builder = $this->db->table('pembayaran_denda');
        $builder->select('*');
        $builder->where('id_pengembalian', $return_id);
        $builder->orderBy('created_at', 'DESC');
        
        return $builder->get()->getResult();
    }
    
    /**
     * Mendapatkan statistik pembayaran denda
     */
    public function getPaymentStats()
    {
        $stats = [];
        
        // Total denda yang belum dibayar
        $builder = $this->db->table('pengembalian');
        $builder->select('SUM(total_denda - IFNULL((SELECT SUM(jumlah_dibayar) FROM pembayaran_denda WHERE pembayaran_denda.id_pengembalian = pengembalian.id_pengembalian), 0)) as total_belum_dibayar');
        $builder->where('total_denda >', 0);
        $builder->where('status_pembayaran !=', 'lunas');
        $result = $builder->get()->getRow();
        $stats['total_belum_dibayar'] = $result->total_belum_dibayar ?? 0;
        
        // Total denda yang sudah dibayar
        $builder = $this->db->table('pembayaran_denda');
        $builder->selectSum('jumlah_dibayar', 'total_dibayar');
        $result = $builder->get()->getRow();
        $stats['total_dibayar'] = $result->total_dibayar ?? 0;
        
        // Jumlah pembayaran lunas
        $builder = $this->db->table('pengembalian');
        $builder->where('status_pembayaran', 'lunas');
        $builder->where('total_denda >', 0);
        $stats['lunas'] = $builder->countAllResults();
        
        // Jumlah pembayaran sebagian
        $builder = $this->db->table('pengembalian');
        $builder->where('status_pembayaran', 'sebagian');
        $builder->where('total_denda >', 0);
        $stats['sebagian'] = $builder->countAllResults();
        
        // Jumlah belum dibayar
        $builder = $this->db->table('pengembalian');
        $builder->where('status_pembayaran', 'belum_dibayar');
        $builder->where('total_denda >', 0);
        $stats['belum_dibayar'] = $builder->countAllResults();
        
        return $stats;
    }


    /**
 * Mendapatkan pengajuan pengembalian yang menunggu konfirmasi dengan filter
 */
public function getPendingConfirmationsFiltered($search = '', $date_from = '', $date_to = '', $late_only = false)
{
    $builder = $this->db->table('peminjaman p');
    $builder->select('p.*, u.nama as nama_peminjam, u.nisn, u.kelas, u.no_hp');
    $builder->join('users u', 'u.id_user = p.id_user', 'left');
    
    // Hanya status 'proses_pengembalian' yang perlu dikonfirmasi
    $builder->where('p.status', 'proses_pengembalian');
    
    // Apply search filter (nama peminjam, NISN, ID peminjaman)
    if (!empty($search)) {
        $builder->groupStart();
        $builder->like('u.nama', $search);
        $builder->orLike('u.nisn', $search);
        $builder->orLike('p.id_peminjaman', $search);
        $builder->groupEnd();
    }
    
    // Apply date range filter (tanggal_kembali / jatuh tempo)
    if (!empty($date_from)) {
        $builder->where('p.tanggal_kembali >=', $date_from);
    }
    
    if (!empty($date_to)) {
        $builder->where('p.tanggal_kembali <=', $date_to);
    }
    
    $builder->orderBy('p.tanggal_kembali', 'ASC');
    
    $loans = $builder->get()->getResult();
    
    // Tambahkan informasi alat dan hitung denda untuk setiap peminjaman
    $filteredLoans = [];
    foreach ($loans as $loan) {
        $loan->alat_details = $this->getAlatDetailsForPeminjaman($loan->id_peminjaman);
        $loan->total_items = $this->getTotalItemsForPeminjaman($loan->id_peminjaman);
        
        // Hitung total harga alat yang dipinjam
        $total_harga_alat = $this->getTotalHargaAlatForPeminjaman($loan->id_peminjaman);
        
        // Hitung keterlambatan
        $today = date('Y-m-d');
        if ($loan->tanggal_kembali < $today) {
            $due_date = new \DateTime($loan->tanggal_kembali);
            $today_obj = new \DateTime($today);
            $interval = $today_obj->diff($due_date);
            $loan->hari_terlambat = $interval->days;
            $loan->denda_telat = $total_harga_alat * 0.03 * $interval->days;
            $loan->total_harga_alat = $total_harga_alat;
            $loan->is_late = true;
        } else {
            $loan->hari_terlambat = 0;
            $loan->denda_telat = 0;
            $loan->total_harga_alat = $total_harga_alat;
            $loan->is_late = false;
        }
        
        // Filter hanya yang terlambat jika late_only true
        if ($late_only && !$loan->is_late) {
            continue;
        }
        
        $filteredLoans[] = $loan;
    }
    
    return $filteredLoans;
}
}