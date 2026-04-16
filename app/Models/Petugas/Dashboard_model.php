<?php
namespace App\Models\Petugas;

use CodeIgniter\Model;

class Dashboard_model extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    /**
     * Mendapatkan statistik dashboard
     */
    public function getDashboardStats()
    {
        $stats = [];

        // Total alat
        $builder = $this->db->table('alat');
        $stats['total_alat'] = $builder->countAllResults();

        // Total alat tersedia (stok > 0)
        $builder = $this->db->table('alat');
        $builder->where('stok >', 0);
        $stats['available_alat'] = $builder->countAllResults();

        // Total peminjaman menunggu
        $builder = $this->db->table('peminjaman');
        $builder->where('status', 'menunggu');
        $stats['pending_loans'] = $builder->countAllResults();

        // Total peminjaman aktif (disetujui/dipinjam)
        $builder = $this->db->table('peminjaman');
        $builder->whereIn('status', ['disetujui', 'dipinjam']);
        $stats['active_loans'] = $builder->countAllResults();

        // Total peminjaman disetujui (belum dipinjam)
        $builder = $this->db->table('peminjaman');
        $builder->where('status', 'disetujui');
        $stats['approved_loans'] = $builder->countAllResults();

        // Total alat dengan stok rendah (≤ 3)
        $builder = $this->db->table('alat');
        $builder->where('stok <=', 3);
        $builder->where('stok >', 0);
        $stats['low_stock'] = $builder->countAllResults();

        // Total alat stok habis
        $builder = $this->db->table('alat');
        $builder->where('stok', 0);
        $stats['out_of_stock'] = $builder->countAllResults();

        // Peminjaman hari ini
        $today = date('Y-m-d');
        $builder = $this->db->table('peminjaman');
        $builder->where('tanggal_pinjam', $today);
        $stats['today_loans'] = $builder->countAllResults();

        // Pengembalian hari ini
        $builder = $this->db->table('pengembalian');
        $builder->where('tanggal_dikembalikan', $today);
        $stats['today_returns'] = $builder->countAllResults();

        // Peminjaman terlambat
        $builder = $this->db->table('peminjaman');
        $builder->where('status', 'dipinjam');
        $builder->where('tanggal_kembali <', $today);
        $stats['overdue_loans'] = $builder->countAllResults();

        // Total pengembalian bulan ini
        $currentMonth = date('Y-m');
        $builder = $this->db->table('pengembalian');
        $builder->like('tanggal_dikembalikan', $currentMonth);
        $stats['monthly_returns'] = $builder->countAllResults();

        // Total denda bulan ini (total_denda)
        $builder = $this->db->table('pengembalian');
        $builder->selectSum('total_denda');
        $builder->like('tanggal_dikembalikan', $currentMonth);
        $result = $builder->get()->getRow();
        $stats['monthly_fines'] = $result->total_denda ?? 0;

        // Total denda telat bulan ini
        $builder = $this->db->table('pengembalian');
        $builder->selectSum('denda_telat');
        $builder->like('tanggal_dikembalikan', $currentMonth);
        $result = $builder->get()->getRow();
        $stats['monthly_late_fines'] = $result->denda_telat ?? 0;

        // Total user aktif
        $builder = $this->db->table('users');
        $builder->where('status', 'aktif');
        $stats['active_users'] = $builder->countAllResults();

        return $stats;
    }

    /**
     * Mendapatkan permintaan menunggu
     */
    public function getPendingRequests($limit = 10)
    {
        $builder = $this->db->table('peminjaman p');
        $builder->select('p.*, u.nama as peminjam, u.kelas,
                         GROUP_CONCAT(DISTINCT a.nama_alat SEPARATOR ", ") as nama_alat,
                         COUNT(DISTINCT dp.id_detail) as total_items,
                         SUM(dp.jumlah) as total_quantity');
        $builder->join('users u', 'u.id_user = p.id_user', 'left');
        $builder->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman', 'left');
        $builder->join('alat a', 'a.id_alat = dp.id_alat', 'left');
        $builder->where('p.status', 'menunggu');
        $builder->groupBy('p.id_peminjaman');
        $builder->orderBy('p.tanggal_pinjam', 'ASC');
        $builder->limit($limit);

        return $builder->get()->getResult();
    }

    /**
     * Mendapatkan peminjaman aktif (disetujui/dipinjam)
     */
    public function getActiveLoans($limit = 10)
    {
        $builder = $this->db->table('peminjaman p');
        $builder->select('p.*, u.nama as peminjam, u.kelas,
                         GROUP_CONCAT(DISTINCT a.nama_alat SEPARATOR ", ") as nama_alat,
                         COUNT(DISTINCT dp.id_detail) as total_items,
                         SUM(dp.jumlah) as total_quantity');
        $builder->join('users u', 'u.id_user = p.id_user', 'left');
        $builder->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman', 'left');
        $builder->join('alat a', 'a.id_alat = dp.id_alat', 'left');
        $builder->whereIn('p.status', ['disetujui', 'dipinjam']);
        $builder->groupBy('p.id_peminjaman');
        $builder->orderBy('p.tanggal_kembali', 'ASC');
        $builder->limit($limit);

        return $builder->get()->getResult();
    }

    /**
     * Mendapatkan peminjaman disetujui (belum dipinjam)
     */
    public function getApprovedLoans($limit = 10)
    {
        $builder = $this->db->table('peminjaman p');
        $builder->select('p.*, u.nama as peminjam, u.kelas,
                         GROUP_CONCAT(DISTINCT a.nama_alat SEPARATOR ", ") as nama_alat,
                         COUNT(DISTINCT dp.id_detail) as total_items,
                         SUM(dp.jumlah) as total_quantity');
        $builder->join('users u', 'u.id_user = p.id_user', 'left');
        $builder->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman', 'left');
        $builder->join('alat a', 'a.id_alat = dp.id_alat', 'left');
        $builder->where('p.status', 'disetujui');
        $builder->groupBy('p.id_peminjaman');
        $builder->orderBy('p.tanggal_pinjam', 'ASC');
        $builder->limit($limit);

        return $builder->get()->getResult();
    }

    /**
     * Mendapatkan pengembalian mendatang (3 hari ke depan)
     */
    public function getUpcomingReturns($limit = 5)
    {
        $today = date('Y-m-d');
        $next_three_days = date('Y-m-d', strtotime('+3 days'));

        $builder = $this->db->table('peminjaman p');
        $builder->select('p.*, u.nama as peminjam, u.kelas,
                         GROUP_CONCAT(DISTINCT a.nama_alat SEPARATOR ", ") as nama_alat');
        $builder->join('users u', 'u.id_user = p.id_user', 'left');
        $builder->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman', 'left');
        $builder->join('alat a', 'a.id_alat = dp.id_alat', 'left');
        $builder->where('p.status', 'dipinjam');
        $builder->where('p.tanggal_kembali >=', $today);
        $builder->where('p.tanggal_kembali <=', $next_three_days);
        $builder->groupBy('p.id_peminjaman');
        $builder->orderBy('p.tanggal_kembali', 'ASC');
        $builder->limit($limit);

        return $builder->get()->getResult();
    }

    /**
     * Mendapatkan alat dengan stok rendah
     */
    public function getLowStockItems($limit = 5)
    {
        $builder = $this->db->table('alat a');
        $builder->select('a.*, k.nama_kategori');
        $builder->join('kategori k', 'k.id_kategori = a.id_kategori', 'left');
        $builder->where('a.stok <=', 3);
        $builder->where('a.stok >', 0);
        $builder->orderBy('a.stok', 'ASC');
        $builder->limit($limit);

        return $builder->get()->getResult();
    }

    /**
     * Mendapatkan alat stok habis
     */
    public function getOutOfStockItems($limit = 5)
    {
        $builder = $this->db->table('alat a');
        $builder->select('a.*, k.nama_kategori');
        $builder->join('kategori k', 'k.id_kategori = a.id_kategori', 'left');
        $builder->where('a.stok', 0);
        $builder->orderBy('a.nama_alat', 'ASC');
        $builder->limit($limit);

        return $builder->get()->getResult();
    }

    /**
     * Update status peminjaman
     */
    public function updateLoanStatus($loan_id, $status)
    {
        $builder = $this->db->table('peminjaman');
        $builder->where('id_peminjaman', $loan_id);
        
        $data = [
            'status' => $status
        ];

        // Jika status menjadi 'dipinjam', catat waktu peminjaman
        if ($status == 'dipinjam') {
            $data['tanggal_pinjam'] = date('Y-m-d');
        }

        return $builder->update($data);
    }

    /**
     * Mendapatkan detail peminjaman dengan alat
     */
    public function getLoanDetail($loan_id)
    {
        // Dapatkan data peminjaman
        $builder = $this->db->table('peminjaman p');
        $builder->select('p.*, u.nama as peminjam, u.id_user, u.kelas, u.nisn, u.no_hp');
        $builder->join('users u', 'u.id_user = p.id_user', 'left');
        $builder->where('p.id_peminjaman', $loan_id);
        $loan = $builder->get()->getRow();

        if (!$loan) {
            return null;
        }

        // Dapatkan detail alat
        $loan->details = $this->getLoanDetails($loan_id);
        $loan->total_items = count($loan->details);
        $loan->total_quantity = $this->getTotalQuantity($loan_id);

        // Dapatkan data pengembalian jika ada
        $builder = $this->db->table('pengembalian');
        $builder->where('id_peminjaman', $loan_id);
        $loan->return_info = $builder->get()->getRow();

        return $loan;
    }

    /**
     * Mendapatkan detail alat untuk peminjaman
     */
    public function getLoanDetails($loan_id)
    {
        $builder = $this->db->table('detail_peminjaman dp');
        $builder->select('dp.*, a.nama_alat, a.stok, a.harga_beli, k.nama_kategori');
        $builder->join('alat a', 'a.id_alat = dp.id_alat', 'left');
        $builder->join('kategori k', 'k.id_kategori = a.id_kategori', 'left');
        $builder->where('dp.id_peminjaman', $loan_id);
        
        return $builder->get()->getResult();
    }

    /**
     * Mendapatkan total quantity alat dalam peminjaman
     */
    public function getTotalQuantity($loan_id)
    {
        $builder = $this->db->table('detail_peminjaman');
        $builder->selectSum('jumlah');
        $builder->where('id_peminjaman', $loan_id);
        $result = $builder->get()->getRow();
        
        return $result->jumlah ?? 0;
    }

    /**
     * Proses pengembalian alat dengan kondisi
     * Sesuai dengan stored procedure kembalikan_alat_dengan_kondisi
     */
    public function processReturn($loan_id, $return_date, $kondisi_data = [], $keterangan = null)
    {
        try {
            // Cek apakah sudah ada pengembalian
            $existing = $this->db->table('pengembalian')
                ->where('id_peminjaman', $loan_id)
                ->get()
                ->getRow();

            if ($existing) {
                return false; // Sudah pernah dikembalikan
            }

            // Format kondisi_data untuk stored procedure
            // Contoh format: '1:Baik,2:Rusak'
            $kondisi_string = '';
            if (!empty($kondisi_data)) {
                $parts = [];
                foreach ($kondisi_data as $alat_id => $kondisi) {
                    $parts[] = $alat_id . ':' . $kondisi;
                }
                $kondisi_string = implode(',', $parts);
            }

            // Panggil stored procedure kembalikan_alat_dengan_kondisi
            $this->db->query("CALL kembalikan_alat_dengan_kondisi(?, ?, ?)", [
                $loan_id,
                $return_date,
                $kondisi_string
            ]);

            // Ambil data pengembalian yang baru dibuat
            $builder = $this->db->table('pengembalian');
            $builder->where('id_peminjaman', $loan_id);
            $builder->orderBy('id_pengembalian', 'DESC');
            $return = $builder->get()->getRow();

            return $return ? $return->id_pengembalian : true;

        } catch (\Exception $e) {
            log_message('error', 'Error in processReturn: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Log aktivitas
     */
    public function logActivity($user_id, $activity)
    {
        $builder = $this->db->table('log_aktivitas');
        $data = [
            'id_user' => $user_id,
            'aktivitas' => $activity
            // waktu akan otomatis diisi CURRENT_TIMESTAMP
        ];
        return $builder->insert($data);
    }

    /**
     * Cek apakah alat tersedia untuk dipinjam
     * Menggunakan trigger trg_cek_stok_sebelum_pinjam
     */
    public function checkToolAvailability($tool_id, $quantity = 1)
    {
        // Cek stok saat ini
        $builder = $this->db->table('alat');
        $builder->select('stok');
        $builder->where('id_alat', $tool_id);
        $tool = $builder->get()->getRow();

        if (!$tool || $tool->stok < $quantity) {
            return false;
        }

        // Cek peminjaman aktif yang belum dikembalikan
        $builder = $this->db->table('detail_peminjaman dp');
        $builder->join('peminjaman p', 'p.id_peminjaman = dp.id_peminjaman');
        $builder->where('dp.id_alat', $tool_id);
        $builder->whereIn('p.status', ['disetujui', 'dipinjam']);
        $builder->selectSum('dp.jumlah', 'total_dipinjam');
        $result = $builder->get()->getRow();
        
        $total_dipinjam = $result->total_dipinjam ?? 0;
        
        return ($tool->stok - $total_dipinjam) >= $quantity;
    }

    /**
     * Mendapatkan jumlah peminjaman per bulan untuk chart
     */
    public function getMonthlyLoanStats($year = null)
    {
        if (!$year) {
            $year = date('Y');
        }

        $builder = $this->db->table('peminjaman');
        $builder->select("DATE_FORMAT(tanggal_pinjam, '%Y-%m') as bulan, COUNT(*) as jumlah");
        $builder->where("YEAR(tanggal_pinjam)", $year);
        $builder->groupBy("DATE_FORMAT(tanggal_pinjam, '%Y-%m')");
        $builder->orderBy('bulan', 'ASC');

        $result = $builder->get()->getResultArray();

        // Format hasil untuk chart
        $monthlyData = [];
        for ($i = 1; $i <= 12; $i++) {
            $month = sprintf('%04d-%02d', $year, $i);
            $monthlyData[$month] = 0;
        }

        foreach ($result as $row) {
            $monthlyData[$row['bulan']] = (int)$row['jumlah'];
        }

        return $monthlyData;
    }

    /**
     * Mendapatkan data denda per bulan untuk chart
     */
    public function getMonthlyFineStats($year = null)
    {
        if (!$year) {
            $year = date('Y');
        }

        $builder = $this->db->table('pengembalian');
        $builder->select("DATE_FORMAT(tanggal_dikembalikan, '%Y-%m') as bulan, 
                         SUM(total_denda) as total_denda,
                         SUM(denda_telat) as denda_telat");
        $builder->where("YEAR(tanggal_dikembalikan)", $year);
        $builder->groupBy("DATE_FORMAT(tanggal_dikembalikan, '%Y-%m')");
        $builder->orderBy('bulan', 'ASC');

        $result = $builder->get()->getResultArray();

        // Format hasil untuk chart
        $monthlyData = [];
        for ($i = 1; $i <= 12; $i++) {
            $month = sprintf('%04d-%02d', $year, $i);
            $monthlyData[$month] = [
                'total' => 0,
                'telat' => 0
            ];
        }

        foreach ($result as $row) {
            $monthlyData[$row['bulan']] = [
                'total' => (int)$row['total_denda'],
                'telat' => (int)$row['denda_telat']
            ];
        }

        return $monthlyData;
    }

    /**
     * Mendapatkan alat yang paling sering dipinjam
     */
    public function getMostBorrowedTools($limit = 5)
    {
        $builder = $this->db->table('detail_peminjaman dp');
        $builder->select('a.nama_alat, k.nama_kategori, 
                         COUNT(DISTINCT dp.id_peminjaman) as jumlah_peminjaman, 
                         SUM(dp.jumlah) as total_dipinjam');
        $builder->join('alat a', 'a.id_alat = dp.id_alat', 'left');
        $builder->join('kategori k', 'k.id_kategori = a.id_kategori', 'left');
        $builder->groupBy('a.id_alat');
        $builder->orderBy('jumlah_peminjaman', 'DESC');
        $builder->limit($limit);

        return $builder->get()->getResult();
    }

    /**
     * Mendapatkan aktivitas terbaru untuk dashboard
     */
    public function getRecentActivities($limit = 10)
    {
        $builder = $this->db->table('log_aktivitas l');
        $builder->select('l.*, u.nama as user_name, r.nama_role');
        $builder->join('users u', 'u.id_user = l.id_user', 'left');
        $builder->join('roles r', 'r.id_role = u.id_role', 'left');
        $builder->orderBy('l.waktu', 'DESC');
        $builder->limit($limit);

        return $builder->get()->getResult();
    }

    /**
     * Mendapatkan peminjaman terlambat
     */
    public function getOverdueLoans($limit = 10)
    {
        $today = date('Y-m-d');

        $builder = $this->db->table('peminjaman p');
        $builder->select('p.*, u.nama as peminjam, u.kelas, u.no_hp,
                         GROUP_CONCAT(DISTINCT a.nama_alat SEPARATOR ", ") as nama_alat,
                         DATEDIFF("' . $today . '", p.tanggal_kembali) as hari_terlambat');
        $builder->join('users u', 'u.id_user = p.id_user', 'left');
        $builder->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman', 'left');
        $builder->join('alat a', 'a.id_alat = dp.id_alat', 'left');
        $builder->where('p.status', 'dipinjam');
        $builder->where('p.tanggal_kembali <', $today);
        $builder->groupBy('p.id_peminjaman');
        $builder->orderBy('p.tanggal_kembali', 'ASC');
        $builder->limit($limit);

        return $builder->get()->getResult();
    }

    /**
     * Mendapatkan riwayat pengembalian terbaru
     */
    public function getRecentReturns($limit = 10)
    {
        $builder = $this->db->table('pengembalian pg');
        $builder->select('pg.*, p.id_peminjaman, u.nama as peminjam, u.kelas,
                         GROUP_CONCAT(DISTINCT a.nama_alat SEPARATOR ", ") as nama_alat,
                         COUNT(DISTINCT dp.id_detail) as total_items');
        $builder->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman', 'left');
        $builder->join('users u', 'u.id_user = p.id_user', 'left');
        $builder->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman', 'left');
        $builder->join('alat a', 'a.id_alat = dp.id_alat', 'left');
        $builder->groupBy('pg.id_pengembalian');
        $builder->orderBy('pg.tanggal_dikembalikan', 'DESC');
        $builder->limit($limit);

        return $builder->get()->getResult();
    }

    /**
     * Hitung denda preview berdasarkan keterlambatan dan kondisi
     * Menggunakan stored procedure hitung_denda_kerusakan
     */
    public function calculateFinePreview($due_date, $return_date, $kondisi_kembali = 'baik', $loan_id = null)
    {
        // Hitung denda keterlambatan
        $telat_hari = 0;
        if (strtotime($return_date) > strtotime($due_date)) {
            $telat_hari = floor((strtotime($return_date) - strtotime($due_date)) / (60 * 60 * 24));
        }
        $denda_telat = $telat_hari * 5000; // Rp 5.000 per hari
        
        // Hitung denda kerusakan menggunakan stored procedure jika loan_id diberikan
        $denda_kerusakan = 0;
        if ($kondisi_kembali != 'baik' && $loan_id) {
            try {
                $this->db->query("SET @denda = 0");
                $this->db->query("CALL hitung_denda_kerusakan(?, ?, @denda)", [
                    $loan_id,
                    $kondisi_kembali
                ]);
                $result = $this->db->query("SELECT @denda as total_denda")->getRow();
                $denda_kerusakan = $result->total_denda ?? 0;
            } catch (\Exception $e) {
                log_message('error', 'Error calculating damage fine: ' . $e->getMessage());
            }
        }
        
        return [
            'hari_terlambat' => $telat_hari,
            'denda_telat' => $denda_telat,
            'denda_kerusakan' => $denda_kerusakan,
            'total_denda' => $denda_telat + $denda_kerusakan
        ];
    }

    /**
     * Mendapatkan alat tersedia untuk dipinjam
     */
    public function getAvailableTools($limit = 10)
    {
        $builder = $this->db->table('alat a');
        $builder->select('a.*, k.nama_kategori,
                         (SELECT COALESCE(SUM(dp.jumlah), 0) 
                          FROM detail_peminjaman dp 
                          JOIN peminjaman p ON p.id_peminjaman = dp.id_peminjaman
                          WHERE dp.id_alat = a.id_alat 
                          AND p.status IN ("disetujui", "dipinjam")) as total_dipinjam');
        $builder->join('kategori k', 'k.id_kategori = a.id_kategori', 'left');
        $builder->where('a.stok >', 0);
        $builder->orderBy('a.nama_alat', 'ASC');
        $builder->limit($limit);

        return $builder->get()->getResult();
    }

    /**
     * Mendapatkan statistik kategori alat
     */
    public function getCategoryStats()
    {
        $builder = $this->db->table('kategori k');
        $builder->select('k.*, COUNT(a.id_alat) as total_alat, 
                         SUM(CASE WHEN a.stok > 0 THEN 1 ELSE 0 END) as available_alat,
                         SUM(a.stok) as total_stok,
                         SUM(CASE WHEN a.stok <= 3 AND a.stok > 0 THEN 1 ELSE 0 END) as low_stock');
        $builder->join('alat a', 'a.id_kategori = k.id_kategori', 'left');
        $builder->groupBy('k.id_kategori');
        $builder->orderBy('k.nama_kategori', 'ASC');

        return $builder->get()->getResult();
    }

    /**
     * Mendapatkan notifikasi untuk dashboard
     */
    public function getNotifications()
    {
        $today = date('Y-m-d');
        $notifications = [];
        
        // Pending requests
        $notifications['pending_requests'] = $this->db->table('peminjaman')
            ->where('status', 'menunggu')
            ->countAllResults();
        
        // Overdue loans
        $notifications['overdue_loans'] = $this->db->table('peminjaman')
            ->where('status', 'dipinjam')
            ->where('tanggal_kembali <', $today)
            ->countAllResults();
        
        // Low stock items
        $notifications['low_stock'] = $this->db->table('alat')
            ->where('stok <=', 3)
            ->where('stok >', 0)
            ->countAllResults();
        
        // Out of stock
        $notifications['out_of_stock'] = $this->db->table('alat')
            ->where('stok', 0)
            ->countAllResults();
        
        // Upcoming returns (today)
        $notifications['due_today'] = $this->db->table('peminjaman')
            ->where('status', 'dipinjam')
            ->where('tanggal_kembali', $today)
            ->countAllResults();
        
        return $notifications;
    }

    /**
     * Mendapatkan detail pengembalian berdasarkan peminjaman
     */
    public function getReturnDetails($loan_id)
    {
        $builder = $this->db->table('detail_pengembalian dpg');
        $builder->select('dpg.*, a.nama_alat, pg.id_pengembalian, pg.tanggal_dikembalikan');
        $builder->join('pengembalian pg', 'pg.id_pengembalian = dpg.id_pengembalian', 'left');
        $builder->join('alat a', 'a.id_alat = dpg.id_alat', 'left');
        $builder->where('pg.id_peminjaman', $loan_id);
        
        return $builder->get()->getResult();
    }

    /**
     * Update status detail pengembalian
     */
    public function updateReturnDetailStatus($detail_id, $status, $keterangan = null)
    {
        $builder = $this->db->table('detail_pengembalian');
        $data = [
            'status_pengembalian' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        if ($keterangan) {
            $data['keterangan'] = $keterangan;
        }
        
        return $builder->where('id_detail_pengembalian', $detail_id)
                       ->update($data);
    }
}