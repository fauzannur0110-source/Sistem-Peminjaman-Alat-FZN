<?php

namespace App\Models\Peminjam;

use CodeIgniter\Model;

class History_model extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getUserData($userId)
    {
        $builder = $this->db->table('users u');
        $builder->select('u.*, r.nama_role')
                ->join('roles r', 'u.id_role = r.id_role')
                ->where('u.id_user', $userId);
        return $builder->get()->getRowArray();
    }

    public function getRiwayatPeminjaman($userId, $status = null, $bulan = null, $tahun = null)
{
    $builder = $this->db->table('peminjaman p');
    $builder->select('p.*, 
                     (SELECT COUNT(*) FROM detail_peminjaman dp WHERE dp.id_peminjaman = p.id_peminjaman) as jumlah_alat,
                     (SELECT SUM(dp.jumlah) FROM detail_peminjaman dp WHERE dp.id_peminjaman = p.id_peminjaman) as total_alat,
                     (SELECT pg.total_denda FROM pengembalian pg WHERE pg.id_peminjaman = p.id_peminjaman LIMIT 1) as total_denda')
            ->where('p.id_user', $userId)
            ->orderBy('p.tanggal_pinjam', 'DESC');
    
    // Filter berdasarkan status
    if ($status && $status != 'all') {
        $builder->where('p.status', $status);
    }
    
    // Filter berdasarkan bulan dan tahun
    if ($bulan && $tahun) {
        $builder->where("DATE_FORMAT(p.tanggal_pinjam, '%Y-%m') =", "$tahun-$bulan");
    } elseif ($tahun) {
        $builder->where("YEAR(p.tanggal_pinjam) =", $tahun);
    }
    
    return $builder->get()->getResultArray();
}

    public function getDetailAlatPeminjaman($idPeminjaman)
    {
        $builder = $this->db->table('detail_peminjaman dp');
        $builder->select('dp.*, a.nama_alat, a.kondisi, a.harga_beli, k.nama_kategori')
                ->join('alat a', 'dp.id_alat = a.id_alat')
                ->join('kategori k', 'a.id_kategori = k.id_kategori')
                ->where('dp.id_peminjaman', $idPeminjaman);
        
        return $builder->get()->getResultArray();
    }

    public function getDataPengembalian($idPeminjaman)
    {
        $builder = $this->db->table('pengembalian pg');
        $builder->select('pg.*')
                ->where('pg.id_peminjaman', $idPeminjaman);
        
        return $builder->get()->getRowArray();
    }

    /**
     * Mendapatkan detail pengembalian lengkap dengan kondisi alat
     */
    public function getDetailPengembalian($idPeminjaman)
    {
        $builder = $this->db->table('pengembalian pg');
        $builder->select('pg.*, dpk.*, a.nama_alat, a.harga_beli')
                ->join('detail_pengembalian dpk', 'pg.id_pengembalian = dpk.id_pengembalian')
                ->join('alat a', 'dpk.id_alat = a.id_alat')
                ->where('pg.id_peminjaman', $idPeminjaman);
        
        return $builder->get()->getResultArray();
    }

    public function countRiwayatPeminjaman($userId)
    {
        $builder = $this->db->table('peminjaman');
        $builder->where('id_user', $userId);
        return $builder->countAllResults();
    }

    public function getHistoryStats($userId)
    {
        $stats = [];
        
        // Total semua peminjaman
        $builder = $this->db->table('peminjaman');
        $builder->where('id_user', $userId);
        $stats['total'] = $builder->countAllResults();
        
        // Peminjaman aktif (disetujui/dipinjam)
        $builder = $this->db->table('peminjaman');
        $builder->where('id_user', $userId)
                ->where("(status = 'disetujui' OR status = 'dipinjam')");
        $stats['aktif'] = $builder->countAllResults();
        
        // Telat kembali
        $builder = $this->db->table('peminjaman');
        $builder->where('id_user', $userId)
                ->where('status', 'dipinjam')
                ->where('tanggal_kembali <', date('Y-m-d'));
        $stats['telat'] = $builder->countAllResults();
        
        // Selesai
        $builder = $this->db->table('peminjaman');
        $builder->where('id_user', $userId)
                ->where('status', 'selesai');
        $stats['selesai'] = $builder->countAllResults();
        
        // Menunggu konfirmasi
        $builder = $this->db->table('peminjaman');
        $builder->where('id_user', $userId)
                ->where('status', 'menunggu');
        $stats['menunggu'] = $builder->countAllResults();
        
        // Ditolak
        $builder = $this->db->table('peminjaman');
        $builder->where('id_user', $userId)
                ->where('status', 'ditolak');
        $stats['ditolak'] = $builder->countAllResults();
        
        return $stats;
    }

    public function canCancelPeminjaman($idPeminjaman, $userId)
    {
        return $this->db->table('peminjaman')
            ->where('id_peminjaman', $idPeminjaman)
            ->where('id_user', $userId)
            ->where('status', 'menunggu')
            ->countAllResults() > 0;
    }

    public function cancelPeminjaman($idPeminjaman)
    {
        // Langsung update status saja
        // Stok alat akan otomatis ditangani oleh TRIGGER database
        return $this->db->table('peminjaman')
            ->where('id_peminjaman', $idPeminjaman)
            ->update(['status' => 'ditolak']);
    }

    public function getYearsWithLoans($userId)
    {
        $builder = $this->db->table('peminjaman');
        $builder->select("YEAR(tanggal_pinjam) as tahun")
                ->where('id_user', $userId)
                ->groupBy("YEAR(tanggal_pinjam)")
                ->orderBy("tahun", "DESC");
        
        return $builder->get()->getResultArray();
    }

    /**
     * Mendapatkan status pengembalian dari tabel pengembalian
     */
    public function getPengembalianStatus($idPeminjaman)
    {
        $builder = $this->db->table('pengembalian');
        $builder->select('*')
                ->where('id_peminjaman', $idPeminjaman);
        
        return $builder->get()->getRowArray();
    }

    /**
     * Mendapatkan detail pengembalian per alat
     */
    public function getDetailPengembalianAlat($idPeminjaman)
    {
        $builder = $this->db->table('detail_pengembalian dpk');
        $builder->select('dpk.*, a.nama_alat, a.harga_beli')
                ->join('pengembalian pk', 'dpk.id_pengembalian = pk.id_pengembalian')
                ->join('alat a', 'dpk.id_alat = a.id_alat')
                ->where('pk.id_peminjaman', $idPeminjaman);
        
        return $builder->get()->getResultArray();
    }

    /**
     * Mendapatkan riwayat pengembalian dengan detail kondisi
     */
    public function getRiwayatPengembalianWithDetail($userId)
    {
        $builder = $this->db->table('pengembalian pk');
        $builder->select('pk.*, p.tanggal_pinjam, p.tanggal_kembali as tanggal_jatuh_tempo')
                ->join('peminjaman p', 'pk.id_peminjaman = p.id_peminjaman')
                ->where('p.id_user', $userId)
                ->orderBy('pk.tanggal_dikembalikan', 'DESC');
        
        $pengembalian = $builder->get()->getResultArray();
        
        foreach ($pengembalian as &$item) {
            // Ambil detail peralatan yang dikembalikan
            $detailBuilder = $this->db->table('detail_pengembalian dpk');
            $detailBuilder->select('dpk.*, a.nama_alat')
                         ->join('alat a', 'dpk.id_alat = a.id_alat')
                         ->where('dpk.id_pengembalian', $item['id_pengembalian']);
            
            $item['detail_alat'] = $detailBuilder->get()->getResultArray();
            
            // Hitung total denda kerusakan
            $item['total_denda_kerusakan'] = array_sum(array_column($item['detail_alat'], 'denda_kerusakan'));
        }
        
        return $pengembalian;
    }

    /**
     * Mendapatkan statistik denda untuk user
     */
    public function getDendaStats($userId)
    {
        $builder = $this->db->table('pengembalian pk');
        $builder->select('SUM(pk.total_denda) as total_denda, 
                         SUM(pk.denda_telat) as total_denda_telat,
                         SUM(dpk.denda_kerusakan) as total_denda_kerusakan')
                ->join('peminjaman p', 'pk.id_peminjaman = p.id_peminjaman')
                ->join('detail_pengembalian dpk', 'pk.id_pengembalian = dpk.id_pengembalian', 'left')
                ->where('p.id_user', $userId);
        
        $result = $builder->get()->getRowArray();
        
        return [
            'total_denda' => $result['total_denda'] ?? 0,
            'total_denda_telat' => $result['total_denda_telat'] ?? 0,
            'total_denda_kerusakan' => $result['total_denda_kerusakan'] ?? 0
        ];
    }

    /**
     * Menghitung denda berdasarkan kondisi alat (menggunakan stored procedure hitung_denda_kerusakan)
     */
    public function hitungDendaKerusakan($idPeminjaman, $kondisi)
    {
        // Panggil stored procedure hitung_denda_kerusakan
        $query = "CALL hitung_denda_kerusakan(?, ?, @total_denda)";
        $this->db->query($query, [$idPeminjaman, $kondisi]);
        
        // Ambil hasil dari OUT parameter
        $result = $this->db->query("SELECT @total_denda as total_denda")->getRowArray();
        
        return $result['total_denda'] ?? 0;
    }

    /**
     * Mendapatkan log aktivitas untuk user
     */
    public function getLogAktivitas($userId, $limit = 50)
    {
        $builder = $this->db->table('log_aktivitas');
        $builder->select('*')
                ->where('id_user', $userId)
                ->orderBy('waktu', 'DESC')
                ->limit($limit);
        
        return $builder->get()->getResultArray();
    }



    // Tambahkan fungsi untuk cek apakah bisa mengajukan pengembalian
public function canAjukanPengembalian($idPeminjaman, $userId)
{
    $builder = $this->db->table('peminjaman');
    $builder->where('id_peminjaman', $idPeminjaman)
            ->where('id_user', $userId)
            ->where('status', 'dipinjam');
    
    return $builder->countAllResults() > 0;
}

public function getPengajuanPengembalianStatus($idPeminjaman)
{
    $builder = $this->db->table('pengembalian');
    $builder->select('*')
            ->where('id_peminjaman', $idPeminjaman);
    
    $result = $builder->get()->getRowArray();
    
    if ($result) {
        return [
            'id_pengembalian' => $result['id_pengembalian'],
            'status_pengembalian' => $result['status_pengembalian'] ?? 'menunggu',
            'tanggal_dikembalikan' => $result['tanggal_dikembalikan'],
            'kondisi_kembali' => $result['kondisi_kembali'],
            'denda' => $result['denda'],
            'keterangan' => $result['keterangan'],
            'created_at' => $result['created_at']
        ];
    }
    
    return null;
}

// Update fungsi ajukanPengembalian
public function ajukanPengembalian($idPeminjaman, $userId)
{
    // Cek apakah sudah ada pengajuan
    $existing = $this->db->table('pengembalian')
        ->where('id_peminjaman', $idPeminjaman)
        ->countAllResults();
    
    if ($existing > 0) {
        return [
            'success' => false,
            'message' => 'Pengembalian sudah diajukan sebelumnya'
        ];
    }
    
    // Cek apakah peminjaman milik user dan statusnya 'dipinjam'
    $builder = $this->db->table('peminjaman');
    $builder->where('id_peminjaman', $idPeminjaman)
            ->where('id_user', $userId)
            ->where('status', 'dipinjam');
    
    $peminjaman = $builder->get()->getRowArray();
    
    if (!$peminjaman) {
        return [
            'success' => false,
            'message' => 'Peminjaman tidak valid atau sudah dikembalikan'
        ];
    }
    
    // Mulai transaksi
    $this->db->transBegin();
    
    try {
        // 1. Update status peminjaman menjadi 'proses_pengembalian'
        $this->db->table('peminjaman')
                ->where('id_peminjaman', $idPeminjaman)
                ->update(['status' => 'proses_pengembalian']);
        
        // 2. Buat data di tabel pengembalian dengan status 'menunggu'
        $dataPengembalian = [
            'id_peminjaman' => $idPeminjaman,
            'tanggal_dikembalikan' => null,
            'kondisi_kembali' => null,
            'denda' => 0,
            'status_pengembalian' => 'menunggu',
            'keterangan' => 'Pengembalian diajukan oleh peminjam',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $this->db->table('pengembalian')->insert($dataPengembalian);
        $idPengembalian = $this->db->insertID();
        
        // Log activity
        $logData = [
            'user_id' => $userId,
            'activity_type' => 'pengajuan_pengembalian',
            'description' => "Mengajukan pengembalian untuk peminjaman #{$idPeminjaman} (ID Pengembalian: #{$idPengembalian})",
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'created_at' => date('Y-m-d H:i:s')
        ];
        $this->db->table('activity_logs')->insert($logData);
        
        // Commit transaksi
        $this->db->transCommit();
        
        return [
            'success' => true,
            'message' => 'Pengembalian berhasil diajukan. Menunggu konfirmasi petugas.',
            'id_pengembalian' => $idPengembalian
        ];
        
    } catch (\Exception $e) {
        // Rollback transaksi jika ada error
        $this->db->transRollback();
        log_message('error', 'Error ajukan pengembalian: ' . $e->getMessage());
        return [
            'success' => false,
            'message' => 'Gagal mengajukan pengembalian: ' . $e->getMessage()
        ];
    }
}

/**
 * Menghapus peminjaman beserta detailnya (untuk pembatalan)
 */
public function deletePeminjaman($idPeminjaman)
{
    // Mulai transaksi
    $this->db->transBegin();
    
    try {
        // 1. Ambil semua detail peminjaman untuk mengembalikan stok
        $detailBuilder = $this->db->table('detail_peminjaman');
        $detailBuilder->select('id_alat, jumlah');
        $detailBuilder->where('id_peminjaman', $idPeminjaman);
        $details = $detailBuilder->get()->getResultArray();
        
        // 2. Kembalikan stok untuk setiap alat
        foreach ($details as $detail) {
            $this->db->table('alat')
                ->set('stok', 'stok + ' . (int)$detail['jumlah'], false)
                ->where('id_alat', $detail['id_alat'])
                ->update();
        }
        
        // 3. Hapus detail peminjaman
        $this->db->table('detail_peminjaman')
            ->where('id_peminjaman', $idPeminjaman)
            ->delete();
        
        // 4. Hapus data pengembalian jika ada
        $this->db->table('pengembalian')
            ->where('id_peminjaman', $idPeminjaman)
            ->delete();
        
        // 5. Hapus peminjaman
        $this->db->table('peminjaman')
            ->where('id_peminjaman', $idPeminjaman)
            ->delete();
        
        // Commit transaksi
        $this->db->transCommit();
        
        return true;
        
    } catch (\Exception $e) {
        // Rollback jika error
        $this->db->transRollback();
        log_message('error', 'Error delete peminjaman: ' . $e->getMessage());
        return false;
    }
}

// Di App/Models/Peminjam/History_model.php

public function getDetailPeminjaman($idPeminjaman, $userId)
{
    $builder = $this->db->table('peminjaman p');
    $builder->select('p.*, u.nama as nama_peminjam, u.nisn, u.kelas, u.no_hp, u.alamat')
            ->join('users u', 'p.id_user = u.id_user')
            ->where('p.id_peminjaman', $idPeminjaman)
            ->where('p.id_user', $userId);
    
    return $builder->get()->getRowArray();
}

// Tambahkan method ini di History_model.php

/**
 * Mendapatkan status pembayaran denda untuk suatu peminjaman
 */
public function getDendaStatus($idPeminjaman)
{
    $builder = $this->db->table('pengembalian p')
        ->select('p.status_pembayaran, p.total_denda, 
                  COALESCE(SUM(pd.jumlah_dibayar), 0) as total_dibayar')
        ->join('pembayaran_denda pd', 'p.id_pengembalian = pd.id_pengembalian', 'left')
        ->where('p.id_peminjaman', $idPeminjaman)
        ->groupBy('p.id_pengembalian')
        ->get()
        ->getRowArray();
    
    if ($builder) {
        $builder['sisa_denda'] = $builder['total_denda'] - $builder['total_dibayar'];
        
        // Tentukan status display
        if ($builder['status_pembayaran'] == 'lunas') {
            $builder['status_display'] = 'Lunas';
            $builder['status_class'] = 'badge-success';
            $builder['status_icon'] = 'fa-check-circle';
        } elseif ($builder['status_pembayaran'] == 'sebagian') {
            $builder['status_display'] = 'Sebagian';
            $builder['status_class'] = 'badge-warning';
            $builder['status_icon'] = 'fa-clock';
        } else {
            $builder['status_display'] = 'Belum Dibayar';
            $builder['status_class'] = 'badge-danger';
            $builder['status_icon'] = 'fa-exclamation-circle';
        }
    }
    
    return $builder;
}
}