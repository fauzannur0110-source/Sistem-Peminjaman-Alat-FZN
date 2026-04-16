<?php
namespace App\Models;

use CodeIgniter\Model;

class Peminjaman_model extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';
    protected $allowedFields = ['id_user', 'tanggal_pinjam', 'tanggal_kembali', 'status', 'keterangan', 'created_at'];
    
    /**
     * Mendapatkan semua peminjaman dengan detail lengkap
     */
    public function getPeminjamanWithDetails($status = null)
    {
        $db = \Config\Database::connect();
        
        // Query utama dengan JOIN ke users
        $builder = $db->table('peminjaman p')
            ->select('p.*, u.nama as nama_peminjam, u.username, u.id_user')
            ->join('users u', 'u.id_user = p.id_user', 'left');
        
        if ($status) {
            $builder->where('p.status', $status);
        }
        
        $peminjamanList = $builder->orderBy('p.created_at', 'DESC')
                                  ->get()
                                  ->getResultArray();
        
        // Debug: Cek apakah data ditemukan
        log_message('info', 'Query peminjaman: ' . $db->getLastQuery());
        log_message('info', 'Jumlah data ditemukan: ' . count($peminjamanList));
        
        // Jika tidak ada data, return array kosong
        if (empty($peminjamanList)) {
            log_message('warning', 'Tidak ada data peminjaman ditemukan');
            return [];
        }
        
        // Untuk setiap peminjaman, tambahkan detail alat
        foreach ($peminjamanList as &$peminjaman) {
            // Debug data user
            log_message('info', 'Data peminjaman ID ' . $peminjaman['id_peminjaman'] . ': User ID = ' . $peminjaman['id_user']);
            log_message('info', 'Nama peminjam: ' . $peminjaman['nama_peminjam']);
            
            // Ambil detail alat yang dipinjam
            $details = $db->table('detail_peminjaman dp')
                ->select('dp.*, a.nama_alat, a.kondisi, k.nama_kategori, a.stok')
                ->join('alat a', 'a.id_alat = dp.id_alat', 'left')
                ->join('kategori k', 'k.id_kategori = a.id_kategori', 'left')
                ->where('dp.id_peminjaman', $peminjaman['id_peminjaman'])
                ->get()
                ->getResultArray();
            
            $peminjaman['details'] = $details;
            $peminjaman['total_items'] = count($details);
            
            // Hitung total jumlah alat
            $total_jumlah = 0;
            foreach ($details as $detail) {
                $total_jumlah += $detail['jumlah'] ?? 0;
            }
            $peminjaman['total_jumlah'] = $total_jumlah;
            
            // Tentukan nama alat untuk tampilan
            if (count($details) == 1 && isset($details[0])) {
                $peminjaman['nama_alat'] = $details[0]['nama_alat'] . ' (' . ($details[0]['jumlah'] ?? 0) . ' unit)';
                $peminjaman['nama_kategori'] = $details[0]['nama_kategori'] ?? 'Tanpa Kategori';
            } else if (count($details) > 0) {
                $peminjaman['nama_alat'] = $total_jumlah . ' item dari ' . count($details) . ' alat';
                $peminjaman['nama_kategori'] = 'Beragam';
            } else {
                $peminjaman['nama_alat'] = 'Tidak ada alat';
                $peminjaman['nama_kategori'] = 'Tidak ada kategori';
            }
            
            // Pastikan nama_peminjam ada
            if (empty($peminjaman['nama_peminjam'])) {
                $peminjaman['nama_peminjam'] = 'User ID: ' . $peminjaman['id_user'];
            }
        }
        
        return $peminjamanList;
    }

    /**
     * Mendapatkan detail peminjaman berdasarkan ID
     */
    public function getPeminjamanById($id)
    {
        $db = \Config\Database::connect();
        
        // Ambil data utama peminjaman
        $peminjaman = $db->table('peminjaman p')
            ->select('p.*, u.nama as nama_peminjam, u.username, u.id_user')
            ->join('users u', 'u.id_user = p.id_user', 'left')
            ->where('p.id_peminjaman', $id)
            ->get()
            ->getRowArray();
        
        if (!$peminjaman) {
            return null;
        }
        
        // Ambil detail alat yang dipinjam
        $details = $db->table('detail_peminjaman dp')
            ->select('dp.*, a.nama_alat, a.kondisi, k.nama_kategori')
            ->join('alat a', 'a.id_alat = dp.id_alat', 'left')
            ->join('kategori k', 'k.id_kategori = a.id_kategori', 'left')
            ->where('dp.id_peminjaman', $id)
            ->get()
            ->getResultArray();
        
        $peminjaman['details'] = $details;
        $peminjaman['total_items'] = count($details);
        
        return $peminjaman;
    }

    /**
     * Update status peminjaman
     */
    public function updateStatus($id, $status)
    {
        $data = ['status' => $status];
        
        if ($status == 'dipinjam') {
            $data['tanggal_pinjam'] = date('Y-m-d');
        }
        
        return $this->update($id, $data);
    }

    /**
     * Mendapatkan peminjaman aktif oleh user
     */
    public function getActiveLoansByUser($user_id)
    {
        $db = \Config\Database::connect();
        
        return $db->table('peminjaman p')
            ->select('p.*, u.nama as nama_peminjam')
            ->join('users u', 'u.id_user = p.id_user')
            ->where('p.id_user', $user_id)
            ->whereIn('p.status', ['menunggu', 'disetujui', 'dipinjam'])
            ->orderBy('p.tanggal_pinjam', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Mendapatkan alat dengan kategori
     */
    public function getAlatWithKategori($filter_stok = true)
    {
        $db = \Config\Database::connect();
        
        $builder = $db->table('alat a')
            ->select('a.*, k.nama_kategori')
            ->join('kategori k', 'k.id_kategori = a.id_kategori', 'left');
        
        if ($filter_stok) {
            $builder->where('a.stok >', 0);
        }
        
        return $builder->orderBy('a.nama_alat', 'ASC')
                       ->get()
                       ->getResultArray();
    }

    /**
     * Mendapatkan peminjam aktif berdasarkan role
     */
    public function getPeminjamAktif($role_id = 3)
    {
        $db = \Config\Database::connect();
        
        // Debug: Log query
        log_message('info', 'Fetching users with role_id: ' . $role_id);
        
        $users = $db->table('users u')
            ->select('u.*, r.nama_role')
            ->join('roles r', 'r.id_role = u.id_role', 'left')
            ->where('u.id_role', $role_id)
            ->where('u.status', 'aktif')
            ->orderBy('u.nama', 'ASC')
            ->get()
            ->getResultArray();
        
        // Debug output
        log_message('info', 'Query executed: ' . $db->getLastQuery());
        log_message('info', 'Number of users found: ' . count($users));
        
        if (empty($users)) {
            log_message('warning', 'No users found with role_id = ' . $role_id);
            
            // Coba query alternatif tanpa join untuk debugging
            $altUsers = $db->table('users')
                ->select('*')
                ->where('status', 'aktif')
                ->orderBy('nama', 'ASC')
                ->get()
                ->getResultArray();
            log_message('info', 'All active users (for debugging): ' . count($altUsers));
        }
        
        return $users;
    }

    /**
     * Mendapatkan detail alat untuk peminjaman
     */
    public function getDetailAlatForPeminjaman($peminjaman_id)
    {
        $db = \Config\Database::connect();
        
        return $db->table('detail_peminjaman dp')
            ->select('dp.*, a.nama_alat, a.kondisi, a.stok, k.nama_kategori')
            ->join('alat a', 'a.id_alat = dp.id_alat', 'left')
            ->join('kategori k', 'k.id_kategori = a.id_kategori', 'left')
            ->where('dp.id_peminjaman', $peminjaman_id)
            ->get()
            ->getResultArray();
    }
    
    /**
     * Menghitung statistik peminjaman
     */
    public function getStats()
    {
        $db = \Config\Database::connect();
        
        $stats = [
            'menunggu' => $db->table('peminjaman')->where('status', 'menunggu')->countAllResults(),
            'disetujui' => $db->table('peminjaman')->where('status', 'disetujui')->countAllResults(),
            'dipinjam' => $db->table('peminjaman')->where('status', 'dipinjam')->countAllResults(),
            'selesai' => $db->table('peminjaman')->where('status', 'selesai')->countAllResults(),
            'total' => $db->table('peminjaman')->countAllResults(),
        ];
        
        return $stats;
    }

    /**
     * Mendapatkan daftar peminjam
     */
    public function getPeminjamList()
    {
        $db = \Config\Database::connect();
        
        return $db->table('users')
            ->select('users.id_user, users.nama, users.username, users.id_role')
            ->join('roles', 'roles.id_role = users.id_role')
            ->where('roles.nama_role', 'peminjam')
            ->where('users.status', 'aktif')
            ->orderBy('users.nama', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * Mendapatkan alat dengan stok yang tersedia
     * Hanya untuk tampilan, bukan untuk mengurangi stok
     */
    public function getAlatWithAvailableStock()
    {
        $db = \Config\Database::connect();
        
        $query = $db->table('alat a')
            ->select('a.*, k.nama_kategori')
            ->join('kategori k', 'k.id_kategori = a.id_kategori', 'left')
            ->where('a.stok >', 0) // Filter hanya yang stok > 0
            ->orderBy('a.nama_alat', 'ASC')
            ->get();
        
        return $query->getResultArray();
    }

    /**
     * Update peminjaman dengan detail alat
     * Biarkan trigger database yang mengatur stok
     */
    public function updatePeminjamanWithDetails($id, $peminjamanData, $alatDetails)
    {
        $db = \Config\Database::connect();
        $db->transStart();
        
        try {
            // Update data peminjaman
            $this->update($id, $peminjamanData);
            
            // Hapus detail lama
            $db->table('detail_peminjaman')
                ->where('id_peminjaman', $id)
                ->delete();
            
            // Insert detail baru
            foreach ($alatDetails as $detail) {
                $db->table('detail_peminjaman')->insert([
                    'id_peminjaman' => $id,
                    'id_alat' => $detail['id_alat'],
                    'jumlah' => $detail['jumlah']
                ]);
            }
            
            $db->transComplete();
            
            return $db->transStatus();
            
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Update peminjaman error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Mendapatkan detail peminjaman untuk edit
     */
    public function getPeminjamanForEdit($id)
    {
        $db = \Config\Database::connect();
        
        // Ambil data utama peminjaman
        $peminjaman = $db->table('peminjaman p')
            ->select('p.*, u.nama as nama_peminjam, u.username, u.id_user')
            ->join('users u', 'u.id_user = p.id_user', 'left')
            ->where('p.id_peminjaman', $id)
            ->get()
            ->getRowArray();
        
        if (!$peminjaman) {
            return null;
        }
        
        // Ambil detail alat yang dipinjam
        $details = $db->table('detail_peminjaman dp')
            ->select('dp.*, a.nama_alat, a.kondisi, a.stok, k.nama_kategori')
            ->join('alat a', 'a.id_alat = dp.id_alat', 'left')
            ->join('kategori k', 'k.id_kategori = a.id_kategori', 'left')
            ->where('dp.id_peminjaman', $id)
            ->get()
            ->getResultArray();
        
        $peminjaman['details'] = $details;
        $peminjaman['total_items'] = count($details);
        
        return $peminjaman;
    }

    /**
     * Mendapatkan peminjaman aktif (status 'dipinjam')
     */
    public function getActiveLoans()
    {
        $db = \Config\Database::connect();
        
        return $db->table('peminjaman p')
            ->select('p.*, u.nama as nama_peminjam, u.username')
            ->join('users u', 'u.id_user = p.id_user')
            ->where('p.status', 'dipinjam')
            ->orderBy('p.tanggal_pinjam', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Mendapatkan total jumlah alat untuk peminjaman
     */
    public function getTotalJumlahAlat($peminjaman_id)
    {
        $db = \Config\Database::connect();
        
        $result = $db->table('detail_peminjaman')
            ->selectSum('jumlah')
            ->where('id_peminjaman', $peminjaman_id)
            ->get()
            ->getRow();
        
        return $result->jumlah ?? 0;
    }

    /**
     * Update status peminjaman
     * Biarkan trigger database yang mengatur stok
     */
    public function updatePeminjamanStatus($id, $status, $tanggal_kembali = null)
    {
        $db = \Config\Database::connect();
        $db->transBegin();
        
        try {
            // Update peminjaman status
            $data = ['status' => $status];
            if ($tanggal_kembali) {
                $data['tanggal_kembali'] = $tanggal_kembali;
            }
            
            $db->table('peminjaman')
                ->where('id_peminjaman', $id)
                ->update($data);
            
            // HAPUS: Tidak perlu mengatur stok di sini
            // Biarkan trigger database yang menangani stok
            
            $db->transCommit();
            return true;
            
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Update peminjaman status error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Validasi stok tersedia sebelum menyimpan peminjaman
     * Hanya untuk validasi, bukan untuk mengurangi stok
     */
    public function validateStockAvailability($alatDetails)
    {
        $db = \Config\Database::connect();
        $errors = [];
        
        foreach ($alatDetails as $detail) {
            $alat = $db->table('alat')
                ->select('stok, nama_alat')
                ->where('id_alat', $detail['id_alat'])
                ->get()
                ->getRowArray();
            
            if (!$alat) {
                $errors[] = 'Alat dengan ID ' . $detail['id_alat'] . ' tidak ditemukan';
            } elseif ($alat['stok'] < $detail['jumlah']) {
                $errors[] = 'Stok ' . $alat['nama_alat'] . ' tidak cukup. Tersedia: ' . $alat['stok'] . ', Diminta: ' . $detail['jumlah'];
            } elseif ($detail['jumlah'] <= 0) {
                $errors[] = 'Jumlah ' . $alat['nama_alat'] . ' harus lebih dari 0';
            }
        }
        
        return $errors;
    }

    /**
     * Mendapatkan stok aktual dari database
     */
    public function getActualStock($id_alat)
    {
        $db = \Config\Database::connect();
        
        $result = $db->table('alat')
            ->select('stok, nama_alat')
            ->where('id_alat', $id_alat)
            ->get()
            ->getRowArray();
        
        return $result ? $result['stok'] : 0;
    }
    /**
     * Get loan by ID with details
     */
    public function getLoanById($id)
    {
        $db = \Config\Database::connect();
        
        $loan = $db->table('peminjaman p')
            ->select('p.*, u.nama as nama_peminjam, u.email, u.no_hp, u.kelas, u.nisn')
            ->join('users u', 'u.id_user = p.id_user')
            ->where('p.id_peminjaman', $id)
            ->get()
            ->getRow();
        
        if (!$loan) {
            return null;
        }
        
        $loan->details = $db->table('detail_peminjaman dp')
            ->select('dp.*, a.nama_alat, a.kondisi, a.stok')
            ->join('alat a', 'a.id_alat = dp.id_alat')
            ->where('dp.id_peminjaman', $id)
            ->get()
            ->getResult();
        
        return $loan;
    }
}