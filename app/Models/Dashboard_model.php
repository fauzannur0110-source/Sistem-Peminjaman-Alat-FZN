<?php
namespace App\Models;

use CodeIgniter\Model;

class Dashboard_model extends Model
{
    protected $db;
    
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }
    
    public function getDashboardStats()
    {
        $stats = [];   
        
        // Total Users (hanya yang aktif)
        $stats['total_users'] = $this->db->table('users')
            ->where('status', 'aktif')
            ->countAllResults();
        
        // Total Alat
        $stats['total_alat'] = $this->db->table('alat')
            ->countAllResults();
        
        // Total Alat Tersedia (stok > 0)
        $stats['available_alat'] = $this->db->table('alat')
            ->where('stok >', 0)
            ->countAllResults();
        
        // Total Peminjaman Aktif
        $stats['active_loans'] = $this->db->table('peminjaman')
            ->where('status', 'dipinjam')
            ->countAllResults();
        
        // Peminjaman Menunggu Persetujuan
        $stats['pending_loans'] = $this->db->table('peminjaman')
            ->where('status', 'menunggu')
            ->countAllResults();
        
        // Peminjaman Disetujui (belum dipinjam)
        $stats['approved_loans'] = $this->db->table('peminjaman')
            ->where('status', 'disetujui')
            ->countAllResults();
        
        // Total Kategori
        $stats['total_categories'] = $this->db->table('kategori')
            ->countAllResults();
        
        // Alat dengan Stok Rendah (stok <= 3)
        $stats['low_stock'] = $this->db->table('alat')
            ->where('stok <=', 3)
            ->where('stok >', 0)
            ->countAllResults();
        
        // Alat Stok Habis (stok = 0)
        $stats['out_of_stock'] = $this->db->table('alat')
            ->where('stok', 0)
            ->countAllResults();
        
        // Peminjaman Bulan Ini
        $currentMonth = date('Y-m');
        $stats['monthly_loans'] = $this->db->table('peminjaman')
            ->like('tanggal_pinjam', $currentMonth)
            ->countAllResults();
        
        // Pengembalian Bulan Ini
        $stats['monthly_returns'] = $this->db->table('pengembalian')
            ->like('tanggal_dikembalikan', $currentMonth)
            ->countAllResults();
        
        // Total Denda Bulan Ini (total_denda)
        $stats['monthly_fines'] = $this->db->table('pengembalian')
            ->selectSum('total_denda')
            ->like('tanggal_dikembalikan', $currentMonth)
            ->get()
            ->getRow()->total_denda ?? 0;
        
        // Peminjaman Hari Ini
        $today = date('Y-m-d');
        $stats['today_loans'] = $this->db->table('peminjaman')
            ->where('tanggal_pinjam', $today)
            ->countAllResults();
        
        // Pengembalian Hari Ini
        $stats['today_returns'] = $this->db->table('pengembalian')
            ->where('tanggal_dikembalikan', $today)
            ->countAllResults();
        
        return $stats;
    }
    
    // ===============================
    // RECENT ACTIVITIES
    // ===============================
    
    public function getRecentActivities($limit = 10)
    {
        return $this->db->table('log_aktivitas la')
            ->select('la.*, u.nama, u.username, r.nama_role')
            ->join('users u', 'u.id_user = la.id_user', 'left')
            ->join('roles r', 'r.id_role = u.id_role', 'left')
            ->orderBy('la.waktu', 'DESC')
            ->limit($limit)
            ->get()
            ->getResult();
    }
    
    // ===============================
    // PENDING REQUESTS
    // ===============================
    
    public function getPendingRequests($limit = 5)
    {
        return $this->db->table('peminjaman p')
            ->select('p.*, u.nama as peminjam, u.username, 
                     GROUP_CONCAT(a.nama_alat SEPARATOR ", ") as nama_alat,
                     GROUP_CONCAT(dp.jumlah SEPARATOR ", ") as jumlah_alat')
            ->join('users u', 'u.id_user = p.id_user')
            ->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman')
            ->join('alat a', 'a.id_alat = dp.id_alat')
            ->where('p.status', 'menunggu')
            ->groupBy('p.id_peminjaman')
            ->orderBy('p.tanggal_pinjam', 'ASC')
            ->limit($limit)
            ->get()
            ->getResult();
    }
    
    // ===============================
    // UPCOMING RETURNS
    // ===============================
    
    public function getUpcomingReturns($limit = 5)
    {
        $today = date('Y-m-d');
        $nextWeek = date('Y-m-d', strtotime('+7 days'));
        
        return $this->db->table('peminjaman p')
            ->select('p.*, u.nama as peminjam, u.username,
                     GROUP_CONCAT(a.nama_alat SEPARATOR ", ") as nama_alat')
            ->join('users u', 'u.id_user = p.id_user')
            ->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman')
            ->join('alat a', 'a.id_alat = dp.id_alat')
            ->where('p.status', 'dipinjam')
            ->where('p.tanggal_kembali >=', $today)
            ->where('p.tanggal_kembali <=', $nextWeek)
            ->groupBy('p.id_peminjaman')
            ->orderBy('p.tanggal_kembali', 'ASC')
            ->limit($limit)
            ->get()
            ->getResult();
    }
    
    // ===============================
    // ACTIVE LOANS
    // ===============================
    
    public function getActiveLoans($limit = 10)
    {
        return $this->db->table('peminjaman p')
            ->select('p.*, u.nama as peminjam, u.username,
                     GROUP_CONCAT(a.nama_alat SEPARATOR ", ") as nama_alat')
            ->join('users u', 'u.id_user = p.id_user')
            ->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman')
            ->join('alat a', 'a.id_alat = dp.id_alat')
            ->whereIn('p.status', ['disetujui', 'dipinjam'])
            ->groupBy('p.id_peminjaman')
            ->orderBy('p.tanggal_kembali', 'ASC')
            ->limit($limit)
            ->get()
            ->getResult();
    }
    
    // ===============================
    // LOW STOCK ITEMS
    // ===============================
    
    public function getLowStockItems($limit = 5)
    {
        return $this->db->table('alat a')
            ->select('a.*, k.nama_kategori')
            ->join('kategori k', 'k.id_kategori = a.id_kategori')
            ->where('a.stok <=', 3)
            ->where('a.stok >', 0)
            ->orderBy('a.stok', 'ASC')
            ->limit($limit)
            ->get()
            ->getResult();
    }
    
    // ===============================
    // OUT OF STOCK ITEMS
    // ===============================
    
    public function getOutOfStockItems($limit = 5)
    {
        return $this->db->table('alat a')
            ->select('a.*, k.nama_kategori')
            ->join('kategori k', 'k.id_kategori = a.id_kategori')
            ->where('a.stok', 0)
            ->orderBy('a.nama_alat', 'ASC')
            ->limit($limit)
            ->get()
            ->getResult();
    }
    
    // ===============================
    // LOAN MANAGEMENT
    // ===============================
    
    public function getLoanDetail($id)
    {
        // Get loan basic info
        $loan = $this->db->table('peminjaman p')
            ->select('p.*, u.nama as peminjam, u.username, u.id_user')
            ->join('users u', 'u.id_user = p.id_user')
            ->where('p.id_peminjaman', $id)
            ->get()
            ->getRow();
        
        if (!$loan) {
            return null;
        }
        
        // Get loan details (alat yang dipinjam)
        $details = $this->db->table('detail_peminjaman dp')
            ->select('dp.*, a.nama_alat, a.kondisi, a.stok, a.harga_beli, k.nama_kategori')
            ->join('alat a', 'a.id_alat = dp.id_alat')
            ->join('kategori k', 'k.id_kategori = a.id_kategori')
            ->where('dp.id_peminjaman', $id)
            ->get()
            ->getResult();
        
        $loan->details = $details;
        $loan->total_items = count($details);
        
        // Get return info if exists
        $return = $this->db->table('pengembalian')
            ->where('id_peminjaman', $id)
            ->get()
            ->getRow();
        
        if ($return) {
            $loan->return_info = $return;
        }
        
        return $loan;
    }
    
    public function updateLoanStatus($id, $status)
    {
        $data = ['status' => $status];
        
        // Jika status menjadi 'dipinjam', update tanggal pinjam
        if ($status == 'dipinjam') {
            $data['tanggal_pinjam'] = date('Y-m-d');
        }
        
        return $this->db->table('peminjaman')
            ->where('id_peminjaman', $id)
            ->update($data);
    }
    
    // ===============================
    // RETURN MANAGEMENT
    // ===============================
    
    public function processReturn($loan_id, $tanggal, $kondisi_kembali = 'baik')
    {
        // Insert data pengembalian - trigger akan menghitung denda otomatis
        $returnData = [
            'id_peminjaman' => $loan_id,
            'tanggal_dikembalikan' => $tanggal,
            'kondisi_kembali' => $kondisi_kembali,
            'status_pengembalian' => 'selesai'
        ];
        
        $this->db->table('pengembalian')
            ->insert($returnData);
            
        return $this->db->insertID();
    }
    
    public function getReturnHistory($limit = 10)
    {
        return $this->db->table('pengembalian pg')
            ->select('pg.*, p.id_peminjaman, p.tanggal_pinjam, p.tanggal_kembali,
                     u.nama as peminjam, u.username')
            ->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
            ->join('users u', 'u.id_user = p.id_user')
            ->orderBy('pg.tanggal_dikembalikan', 'DESC')
            ->limit($limit)
            ->get()
            ->getResult();
    }
    
    public function getReturnDetail($id)
    {
        return $this->db->table('pengembalian pg')
            ->select('pg.*, p.id_peminjaman, p.tanggal_pinjam, p.tanggal_kembali,
                     u.nama as peminjam, u.username, u.kelas, u.nisn')
            ->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
            ->join('users u', 'u.id_user = p.id_user')
            ->where('pg.id_pengembalian', $id)
            ->get()
            ->getRow();
    }
    
    // ===============================
    // TOOLS MANAGEMENT
    // ===============================
    
    public function getAvailableTools()
    {
        return $this->db->table('alat a')
            ->select('a.*, k.nama_kategori')
            ->join('kategori k', 'k.id_kategori = a.id_kategori')
            ->where('a.stok >', 0)
            ->orderBy('a.nama_alat', 'ASC')
            ->get()
            ->getResult();
    }
    
    public function getToolDetail($id)
    {
        return $this->db->table('alat a')
            ->select('a.*, k.nama_kategori')
            ->join('kategori k', 'k.id_kategori = a.id_kategori')
            ->where('a.id_alat', $id)
            ->get()
            ->getRow();
    }
    
    public function updateToolStock($id, $quantity, $operation = 'add')
    {
        if ($operation == 'add') {
            return $this->db->table('alat')
                ->where('id_alat', $id)
                ->set('stok', 'stok + ' . $quantity, false)
                ->update();
        } else {
            return $this->db->table('alat')
                ->where('id_alat', $id)
                ->set('stok', 'stok - ' . $quantity, false)
                ->update();
        }
    }
    
    // ===============================
    // CATEGORY MANAGEMENT
    // ===============================
    
    public function getAllCategories()
    {
        return $this->db->table('kategori')
            ->orderBy('nama_kategori', 'ASC')
            ->get()
            ->getResult();
    }
    
    // ===============================
    // USER MANAGEMENT
    // ===============================
    
    public function getActiveUsers($limit = 10)
    {
        return $this->db->table('users u')
            ->select('u.*, r.nama_role')
            ->join('roles r', 'r.id_role = u.id_role')
            ->where('u.status', 'aktif')
            ->orderBy('u.nama', 'ASC')
            ->limit($limit)
            ->get()
            ->getResult();
    }
    
    public function getUserDetail($id)
    {
        return $this->db->table('users u')
            ->select('u.*, r.nama_role')
            ->join('roles r', 'r.id_role = u.id_role')
            ->where('u.id_user', $id)
            ->get()
            ->getRow();
    }
    
    public function getUserLoans($user_id, $limit = 10)
    {
        return $this->db->table('peminjaman p')
            ->select('p.*, 
                     COUNT(dp.id_detail) as total_items,
                     pg.tanggal_dikembalikan, pg.total_denda')
            ->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman')
            ->join('pengembalian pg', 'pg.id_peminjaman = p.id_peminjaman', 'left')
            ->where('p.id_user', $user_id)
            ->groupBy('p.id_peminjaman')
            ->orderBy('p.created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->getResult();
    }
    
    // ===============================
    // LOG ACTIVITY
    // ===============================
    
    public function logActivity($user_id, $activity)
    {
        return $this->db->table('log_aktivitas')
            ->insert([
                'id_user' => $user_id,
                'aktivitas' => $activity,
                'waktu' => date('Y-m-d H:i:s')
            ]);
    }
    
    // ===============================
    // REPORTS
    // ===============================
    
    public function getLoanReport($start_date = null, $end_date = null)
    {
        $builder = $this->db->table('peminjaman p')
            ->select('p.*, u.nama as peminjam, u.username, u.kelas,
                     COUNT(dp.id_detail) as total_items,
                     pg.tanggal_dikembalikan, pg.total_denda, pg.kondisi_kembali')
            ->join('users u', 'u.id_user = p.id_user')
            ->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman', 'left')
            ->join('pengembalian pg', 'pg.id_peminjaman = p.id_peminjaman', 'left')
            ->groupBy('p.id_peminjaman');
        
        if ($start_date) {
            $builder->where('p.tanggal_pinjam >=', $start_date);
        }
        
        if ($end_date) {
            $builder->where('p.tanggal_pinjam <=', $end_date);
        }
        
        return $builder->orderBy('p.tanggal_pinjam', 'DESC')
            ->get()
            ->getResult();
    }
    
    public function getReturnReport($start_date = null, $end_date = null)
    {
        $builder = $this->db->table('pengembalian pg')
            ->select('pg.*, p.tanggal_pinjam, p.tanggal_kembali,
                     u.nama as peminjam, u.username, u.kelas,
                     p.id_peminjaman')
            ->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
            ->join('users u', 'u.id_user = p.id_user');
        
        if ($start_date) {
            $builder->where('pg.tanggal_dikembalikan >=', $start_date);
        }
        
        if ($end_date) {
            $builder->where('pg.tanggal_dikembalikan <=', $end_date);
        }
        
        return $builder->orderBy('pg.tanggal_dikembalikan', 'DESC')
            ->get()
            ->getResult();
    }
    
    public function getMonthlyStats($year = null, $month = null)
    {
        if (!$year) $year = date('Y');
        if (!$month) $month = date('m');
        
        $monthStart = $year . '-' . $month . '-01';
        $monthEnd = date('Y-m-t', strtotime($monthStart));
        
        $stats = [];
        
        // Loans this month
        $stats['loans'] = $this->db->table('peminjaman')
            ->where('tanggal_pinjam >=', $monthStart)
            ->where('tanggal_pinjam <=', $monthEnd)
            ->countAllResults();
        
        // Returns this month
        $stats['returns'] = $this->db->table('pengembalian')
            ->where('tanggal_dikembalikan >=', $monthStart)
            ->where('tanggal_dikembalikan <=', $monthEnd)
            ->countAllResults();
        
        // Fines this month (total_denda)
        $result = $this->db->table('pengembalian')
            ->selectSum('total_denda')
            ->where('tanggal_dikembalikan >=', $monthStart)
            ->where('tanggal_dikembalikan <=', $monthEnd)
            ->get()
            ->getRow();
        
        $stats['fines'] = $result->total_denda ?? 0;
        
        // Most borrowed tools (based on detail_peminjaman)
        $stats['popular_tools'] = $this->db->table('detail_peminjaman dp')
            ->select('a.nama_alat, SUM(dp.jumlah) as total')
            ->join('alat a', 'a.id_alat = dp.id_alat')
            ->join('peminjaman p', 'p.id_peminjaman = dp.id_peminjaman')
            ->where('p.tanggal_pinjam >=', $monthStart)
            ->where('p.tanggal_pinjam <=', $monthEnd)
            ->groupBy('dp.id_alat')
            ->orderBy('total', 'DESC')
            ->limit(5)
            ->get()
            ->getResult();
        
        return $stats;
    }
    
    // ===============================
    // OVERDUE LOANS
    // ===============================
    
    public function getOverdueLoans()
    {
        $today = date('Y-m-d');
        
        return $this->db->table('peminjaman p')
            ->select('p.*, u.nama as peminjam, u.username, u.kelas, u.no_hp,
                     DATEDIFF("' . $today . '", p.tanggal_kembali) as hari_terlambat')
            ->join('users u', 'u.id_user = p.id_user')
            ->where('p.status', 'dipinjam')
            ->where('p.tanggal_kembali <', $today)
            ->orderBy('p.tanggal_kembali', 'ASC')
            ->get()
            ->getResult();
    }
    
    // ===============================
    // NOTIFICATIONS
    // ===============================
    
    public function getNotifications($user_id = null)
    {
        $notifications = [];
        $today = date('Y-m-d');
        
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
        
        // Upcoming returns (within 3 days)
        $threeDaysLater = date('Y-m-d', strtotime('+3 days'));
        $notifications['upcoming_returns'] = $this->db->table('peminjaman')
            ->where('status', 'dipinjam')
            ->where('tanggal_kembali >=', $today)
            ->where('tanggal_kembali <=', $threeDaysLater)
            ->countAllResults();
        
        return $notifications;
    }
    
    // ===============================
    // SEARCH FUNCTIONALITY
    // ===============================
    
    public function searchTools($keyword)
    {
        return $this->db->table('alat a')
            ->select('a.*, k.nama_kategori')
            ->join('kategori k', 'k.id_kategori = a.id_kategori')
            ->groupStart()
                ->like('a.nama_alat', $keyword)
                ->orLike('k.nama_kategori', $keyword)
                ->orLike('a.kondisi', $keyword)
                ->orLike('a.deskripsi', $keyword)
            ->groupEnd()
            ->where('a.stok >', 0)
            ->orderBy('a.nama_alat', 'ASC')
            ->get()
            ->getResult();
    }
    
    public function searchLoans($keyword)
    {
        return $this->db->table('peminjaman p')
            ->select('p.*, u.nama as peminjam, u.username, u.kelas')
            ->join('users u', 'u.id_user = p.id_user')
            ->groupStart()
                ->like('u.nama', $keyword)
                ->orLike('u.username', $keyword)
                ->orLike('p.status', $keyword)
                ->orLike('p.keterangan', $keyword)
            ->groupEnd()
            ->orderBy('p.tanggal_pinjam', 'DESC')
            ->get()
            ->getResult();
    }
    
    // ===============================
    // CART MANAGEMENT
    // ===============================
    
    public function getCartItems($user_id)
    {
        return $this->db->table('keranjang_peminjaman kp')
            ->select('kp.*, a.nama_alat, a.stok, a.kondisi, k.nama_kategori')
            ->join('alat a', 'a.id_alat = kp.id_alat')
            ->join('kategori k', 'k.id_kategori = a.id_kategori')
            ->where('kp.id_user', $user_id)
            ->orderBy('kp.created_at', 'DESC')
            ->get()
            ->getResult();
    }
    
    public function addToCart($user_id, $alat_id, $jumlah = 1)
    {
        // Check if item already exists in cart
        $existing = $this->db->table('keranjang_peminjaman')
            ->where('id_user', $user_id)
            ->where('id_alat', $alat_id)
            ->get()
            ->getRow();
        
        if ($existing) {
            // Update quantity
            return $this->db->table('keranjang_peminjaman')
                ->where('id_keranjang', $existing->id_keranjang)
                ->update([
                    'jumlah' => $existing->jumlah + $jumlah,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
        } else {
            // Add new item
            return $this->db->table('keranjang_peminjaman')
                ->insert([
                    'id_user' => $user_id,
                    'id_alat' => $alat_id,
                    'jumlah' => $jumlah,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
        }
    }
    
    public function removeFromCart($cart_id, $user_id = null)
    {
        $builder = $this->db->table('keranjang_peminjaman')
            ->where('id_keranjang', $cart_id);
        
        if ($user_id) {
            $builder->where('id_user', $user_id);
        }
        
        return $builder->delete();
    }
    
    public function clearCart($user_id)
    {
        return $this->db->table('keranjang_peminjaman')
            ->where('id_user', $user_id)
            ->delete();
    }
    
    public function updateCartQuantity($cart_id, $quantity, $user_id = null)
    {
        $builder = $this->db->table('keranjang_peminjaman')
            ->where('id_keranjang', $cart_id);
        
        if ($user_id) {
            $builder->where('id_user', $user_id);
        }
        
        return $builder->update([
            'jumlah' => $quantity,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
    
    // ===============================
    // NEW LOAN CREATION
    // ===============================
    
    public function createLoanFromCart($user_id, $tanggal_kembali, $keterangan = null)
    {
        // Start transaction
        $this->db->transBegin();
        
        try {
            // 1. Create loan record
            $loanData = [
                'id_user' => $user_id,
                'tanggal_pinjam' => date('Y-m-d'),
                'tanggal_kembali' => $tanggal_kembali,
                'status' => 'menunggu',
                'keterangan' => $keterangan,
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $this->db->table('peminjaman')
                ->insert($loanData);
            
            $loan_id = $this->db->insertID();
            
            // 2. Get cart items
            $cartItems = $this->getCartItems($user_id);
            
            // 3. Insert into detail_peminjaman
            foreach ($cartItems as $item) {
                $detailData = [
                    'id_peminjaman' => $loan_id,
                    'id_alat' => $item->id_alat,
                    'jumlah' => $item->jumlah
                ];
                
                $this->db->table('detail_peminjaman')
                    ->insert($detailData);
            }
            
            // 4. Clear cart
            $this->clearCart($user_id);
            
            // 5. Log activity
            $this->logActivity($user_id, "Membuat peminjaman #$loan_id");
            
            // Commit transaction
            $this->db->transCommit();
            
            return $loan_id;
            
        } catch (\Exception $e) {
            // Rollback transaction
            $this->db->transRollback();
            throw $e;
        }
    }
    
    // ===============================
    // DETAIL PEMINJAMAN
    // ===============================
    
    public function getLoanDetails($loan_id)
    {
        return $this->db->table('detail_peminjaman dp')
            ->select('dp.*, a.nama_alat, a.kondisi, a.harga_beli, k.nama_kategori')
            ->join('alat a', 'a.id_alat = dp.id_alat')
            ->join('kategori k', 'k.id_kategori = a.id_kategori')
            ->where('dp.id_peminjaman', $loan_id)
            ->get()
            ->getResult();
    }
    
    // ===============================
    // CART COUNT
    // ===============================
    
    public function getCartCount($user_id)
    {
        return $this->db->table('keranjang_peminjaman')
            ->where('id_user', $user_id)
            ->countAllResults();
    }
    
    // ===============================
    // FINE CALCULATION
    // ===============================
    
    public function calculateFine($loan_id, $return_date)
    {
        // Get loan details
        $loan = $this->db->table('peminjaman')
            ->select('tanggal_kembali')
            ->where('id_peminjaman', $loan_id)
            ->get()
            ->getRow();
            
        if (!$loan) {
            return 0;
        }
        
        $return = new \DateTime($return_date);
        $due_date = new \DateTime($loan->tanggal_kembali);
        
        // Jika telat
        if ($return > $due_date) {
            $interval = $return->diff($due_date);
            $days_late = $interval->days;
            return $days_late * 5000; // Rp 5.000 per hari
        }
        
        return 0;
    }
    
    // ===============================
    // GET RETURN BY LOAN ID
    // ===============================
    
    public function getReturnByLoanId($loan_id)
    {
        return $this->db->table('pengembalian')
            ->where('id_peminjaman', $loan_id)
            ->get()
            ->getRow();
    }
}