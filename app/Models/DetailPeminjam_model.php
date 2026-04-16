<?php
namespace App\Models;

use CodeIgniter\Model;

class DetailPeminjam_model extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';
    protected $allowedFields = [
        'id_role', 'nama', 'username', 'password', 'nisn', 'kelas', 
        'foto_profil', 'no_hp', 'alamat', 'status'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    /**
     * Mendapatkan detail peminjam
     */
    public function getPeminjamDetail($userId = null)
    {
        $builder = $this->db->table('users u');
        $builder->select('u.*, r.nama_role,
            (SELECT COALESCE(SUM(dp.denda_kerusakan), 0) FROM detail_pengembalian dp
             JOIN pengembalian pg ON dp.id_pengembalian = pg.id_pengembalian
             WHERE pg.id_peminjaman IN (SELECT id_peminjaman FROM peminjaman WHERE id_user = u.id_user)) as total_denda_kerusakan,
            (SELECT COUNT(*) FROM detail_pengembalian dp
             JOIN pengembalian pg ON dp.id_pengembalian = pg.id_pengembalian
             WHERE pg.id_peminjaman IN (SELECT id_peminjaman FROM peminjaman WHERE id_user = u.id_user) 
             AND (dp.kondisi_rusak_ringan > 0 OR dp.kondisi_rusak_berat > 0 OR dp.kondisi_hilang > 0)) as total_kerusakan')
            ->join('roles r', 'r.id_role = u.id_role')
            ->where('u.id_role', 3); // Role peminjam
        
        if ($userId) {
            $builder->where('u.id_user', $userId);
            $result = $builder->get()->getRowArray();
            
            // Jika user ditemukan, tambahkan riwayat peminjaman terbaru
            if ($result) {
                $result['riwayat_peminjaman'] = $this->getRiwayatPeminjaman($userId, 5);
            }
            
            return $result;
        }
        
        return $builder->orderBy('u.nama', 'ASC')->get()->getResultArray();
    }
    
    /**
     * Mendapatkan semua peminjam lengkap
     */
    public function getPeminjamLengkap()
    {
        $builder = $this->db->table('users u');
        $builder->select('u.*, r.nama_role,
            (SELECT COUNT(*) FROM peminjaman p WHERE p.id_user = u.id_user) as total_peminjaman,
            (SELECT COUNT(*) FROM peminjaman p WHERE p.id_user = u.id_user AND p.status IN ("disetujui", "dipinjam")) as peminjaman_aktif,
            (SELECT COUNT(*) FROM peminjaman p WHERE p.id_user = u.id_user AND p.status = "menunggu") as peminjaman_menunggu,
            (SELECT COALESCE(SUM(total_denda), 0) FROM pengembalian pg 
             WHERE pg.id_peminjaman IN (SELECT id_peminjaman FROM peminjaman WHERE id_user = u.id_user)) as total_denda,
            (SELECT COALESCE(SUM(dp.denda_kerusakan), 0) FROM detail_pengembalian dp
             JOIN pengembalian pg ON dp.id_pengembalian = pg.id_pengembalian
             WHERE pg.id_peminjaman IN (SELECT id_peminjaman FROM peminjaman WHERE id_user = u.id_user)) as total_denda_kerusakan,
            (SELECT MAX(p.tanggal_pinjam) FROM peminjaman p WHERE p.id_user = u.id_user) as terakhir_pinjam')
            ->join('roles r', 'r.id_role = u.id_role')
            ->where('u.id_role', 3)
            ->orderBy('u.nama', 'ASC');
        
        return $builder->get()->getResultArray();
    }
    
    /**
     * Mendapatkan statistik peminjam
     */
    public function getStats()
    {
        $stats = [
            'total' => 0,
            'aktif' => 0,
            'nonaktif' => 0,
            'lengkap' => 0,
            'kelas' => [],
            'paling_aktif' => [],
            'denda_tertinggi' => []
        ];
        
        // Total peminjam
        $stats['total'] = $this->db->table('users')
            ->where('id_role', 3)
            ->countAllResults();
        
        // Peminjam aktif
        $stats['aktif'] = $this->db->table('users')
            ->where('id_role', 3)
            ->where('status', 'aktif')
            ->countAllResults();
        
        // Peminjam nonaktif
        $stats['nonaktif'] = $this->db->table('users')
            ->where('id_role', 3)
            ->where('status', 'nonaktif')
            ->countAllResults();
        
        // Data lengkap (punya NISN, kelas, no_hp, alamat)
        $stats['lengkap'] = $this->db->table('users')
            ->where('id_role', 3)
            ->where('nisn IS NOT NULL')
            ->where('nisn !=', '')
            ->where('kelas IS NOT NULL')
            ->where('kelas !=', '')
            ->where('no_hp IS NOT NULL')
            ->where('no_hp !=', '')
            ->where('alamat IS NOT NULL')
            ->where('alamat !=', '')
            ->countAllResults();
        
        // Distribusi per kelas
        $stats['kelas'] = $this->db->table('users')
            ->select('kelas, COUNT(*) as jumlah')
            ->where('id_role', 3)
            ->where('kelas IS NOT NULL')
            ->where('kelas !=', '')
            ->groupBy('kelas')
            ->orderBy('kelas')
            ->get()
            ->getResultArray();
        
        // 5 peminjam paling aktif (berdasarkan jumlah peminjaman)
        $stats['paling_aktif'] = $this->db->table('users u')
            ->select('u.id_user, u.nama, u.username, u.kelas, 
                     COUNT(p.id_peminjaman) as total_peminjaman')
            ->join('peminjaman p', 'p.id_user = u.id_user')
            ->where('u.id_role', 3)
            ->groupBy('u.id_user')
            ->orderBy('total_peminjaman', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();
        
        // 5 peminjam dengan denda tertinggi (dari pengembalian + detail_pengembalian)
        $stats['denda_tertinggi'] = $this->db->table('users u')
            ->select('u.id_user, u.nama, u.username, u.kelas,
                     COALESCE(SUM(pg.total_denda), 0) + COALESCE(SUM(dp.denda_kerusakan), 0) as total_denda')
            ->join('peminjaman p', 'p.id_user = u.id_user', 'left')
            ->join('pengembalian pg', 'pg.id_peminjaman = p.id_peminjaman', 'left')
            ->join('detail_pengembalian dp', 'dp.id_pengembalian = pg.id_pengembalian', 'left')
            ->where('u.id_role', 3)
            ->groupBy('u.id_user')
            ->having('total_denda >', 0)
            ->orderBy('total_denda', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();
        
        return $stats;
    }
    
    /**
     * Mendapatkan riwayat peminjaman peminjam
     */
    public function getRiwayatPeminjaman($userId, $limit = null)
    {
        $builder = $this->db->table('peminjaman p')
            ->select('p.*, 
                     COUNT(dp.id_detail) as jumlah_alat,
                     pg.tanggal_dikembalikan, pg.total_denda, pg.denda_telat,
                     pg.keterangan as keterangan_pengembalian')
            ->join('detail_peminjaman dp', 'dp.id_peminjaman = p.id_peminjaman', 'left')
            ->join('pengembalian pg', 'pg.id_peminjaman = p.id_peminjaman', 'left')
            ->where('p.id_user', $userId)
            ->groupBy('p.id_peminjaman')
            ->orderBy('p.created_at', 'DESC');
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        $peminjaman = $builder->get()->getResultArray();
        
        // Untuk setiap peminjaman, ambil detail alat dan detail pengembaliannya
        foreach ($peminjaman as &$pinjam) {
            // Ambil detail alat yang dipinjam
            $pinjam['alat'] = $this->db->table('detail_peminjaman dp')
                ->select('dp.*, a.nama_alat, a.kondisi as kondisi_alat, k.nama_kategori')
                ->join('alat a', 'a.id_alat = dp.id_alat')
                ->join('kategori k', 'k.id_kategori = a.id_kategori')
                ->where('dp.id_peminjaman', $pinjam['id_peminjaman'])
                ->get()
                ->getResultArray();
            
            // Jika sudah dikembalikan, ambil detail pengembalian per alat
            if (isset($pinjam['tanggal_dikembalikan']) && $pinjam['tanggal_dikembalikan']) {
                $pinjam['detail_pengembalian'] = $this->db->table('detail_pengembalian dpg')
                    ->select('dpg.*, a.nama_alat')
                    ->join('pengembalian pg', 'pg.id_pengembalian = dpg.id_pengembalian')
                    ->join('alat a', 'a.id_alat = dpg.id_alat')
                    ->where('pg.id_peminjaman', $pinjam['id_peminjaman'])
                    ->get()
                    ->getResultArray();
            }
        }
        
        return $peminjaman;
    }
    
    /**
     * Update foto profil
     */
    public function updateFotoProfil($userId, $fotoNama)
    {
        return $this->update($userId, [
            'foto_profil' => $fotoNama
        ]);
    }
    
    /**
     * Menghapus foto profil
     */
    public function deleteFotoProfil($userId)
    {
        return $this->update($userId, [
            'foto_profil' => null
        ]);
    }
    
    /**
     * Mendapatkan data user berdasarkan ID
     */
    public function getByUserId($userId)
    {
        return $this->select('users.*, roles.nama_role')
            ->join('roles', 'roles.id_role = users.id_role')
            ->find($userId);
    }
    
    /**
     * Mendapatkan peminjam dengan status aktif
     */
    public function getPeminjamAktif()
    {
        return $this->where('id_role', 3)
            ->where('status', 'aktif')
            ->orderBy('nama', 'ASC')
            ->findAll();
    }
    
    /**
     * Mendapatkan peminjam dengan denda belum dibayar
     */
    public function getPeminjamWithUnpaidFines()
    {
        return $this->db->table('users u')
            ->select('u.id_user, u.nama, u.username, u.kelas, u.nisn, u.no_hp,
                     COALESCE(SUM(pg.total_denda), 0) + COALESCE(SUM(dp.denda_kerusakan), 0) as total_denda,
                     COUNT(DISTINCT p.id_peminjaman) as total_peminjaman')
            ->join('peminjaman p', 'p.id_user = u.id_user')
            ->join('pengembalian pg', 'pg.id_peminjaman = p.id_peminjaman')
            ->join('detail_pengembalian dp', 'dp.id_pengembalian = pg.id_pengembalian', 'left')
            ->where('u.id_role', 3)
            ->where('u.status', 'aktif')
            ->where('(pg.total_denda > 0 OR dp.denda_kerusakan > 0)')
            ->groupBy('u.id_user')
            ->having('total_denda >', 0)
            ->orderBy('total_denda', 'DESC')
            ->get()
            ->getResultArray();
    }
    
    /**
     * Export data peminjam ke format tertentu
     */
    public function getExportData($filter = 'all')
    {
        $builder = $this->db->table('users u')
            ->select('u.id_user, u.nama, u.username, u.nisn, u.kelas, 
                     u.no_hp, u.alamat, u.status, u.created_at,
                     COUNT(DISTINCT p.id_peminjaman) as total_peminjaman,
                     COALESCE(SUM(pg.total_denda), 0) + COALESCE(SUM(dp.denda_kerusakan), 0) as total_denda')
            ->join('peminjaman p', 'p.id_user = u.id_user', 'left')
            ->join('pengembalian pg', 'pg.id_peminjaman = p.id_peminjaman', 'left')
            ->join('detail_pengembalian dp', 'dp.id_pengembalian = pg.id_pengembalian', 'left')
            ->where('u.id_role', 3)
            ->groupBy('u.id_user');
        
        if ($filter == 'active') {
            $builder->where('u.status', 'aktif');
        } elseif ($filter == 'inactive') {
            $builder->where('u.status', 'nonaktif');
        } elseif ($filter == 'with_fines') {
            $builder->having('total_denda >', 0);
        }
        
        return $builder->orderBy('u.nama', 'ASC')
            ->get()
            ->getResultArray();
    }
    
    /**
     * Mendapatkan statistik peminjaman per kelas
     */
    public function getStatsPerKelas()
    {
        return $this->db->table('users u')
            ->select('u.kelas, 
                     COUNT(DISTINCT u.id_user) as jumlah_siswa,
                     COUNT(DISTINCT p.id_peminjaman) as total_peminjaman,
                     COALESCE(SUM(pg.total_denda), 0) + COALESCE(SUM(dp.denda_kerusakan), 0) as total_denda,
                     AVG(CASE WHEN (pg.total_denda > 0 OR dp.denda_kerusakan > 0) THEN (COALESCE(pg.total_denda, 0) + COALESCE(dp.denda_kerusakan, 0)) ELSE NULL END) as rata_denda')
            ->join('peminjaman p', 'p.id_user = u.id_user', 'left')
            ->join('pengembalian pg', 'pg.id_peminjaman = p.id_peminjaman', 'left')
            ->join('detail_pengembalian dp', 'dp.id_pengembalian = pg.id_pengembalian', 'left')
            ->where('u.id_role', 3)
            ->where('u.kelas IS NOT NULL')
            ->where('u.kelas !=', '')
            ->groupBy('u.kelas')
            ->orderBy('u.kelas')
            ->get()
            ->getResultArray();
    }
    
    /**
     * Validasi data peminjam sebelum insert/update
     */
    public function validatePeminjam($data, $isUpdate = false)
    {
        $validation = \Config\Services::validation();
        
        $rules = [
            'nama' => 'required|min_length[3]|max_length[100]',
            'username' => [
                'rules' => 'required|min_length[3]|max_length[50]' . ($isUpdate ? '' : '|is_unique[users.username]'),
                'label' => 'Username'
            ],
            'nisn' => 'permit_empty|min_length[5]|max_length[20]',
            'kelas' => 'permit_empty|max_length[50]',
            'no_hp' => 'permit_empty|max_length[20]',
            'status' => 'required|in_list[aktif,nonaktif]'
        ];
        
        if (!$isUpdate && isset($data['password']) && !empty($data['password'])) {
            $rules['password'] = 'required|min_length[6]';
        } elseif ($isUpdate && isset($data['password']) && !empty($data['password'])) {
            $rules['password'] = 'min_length[6]';
        }
        
        $validation->setRules($rules);
        
        return $validation->run($data);
    }
}