<?php

namespace App\Models\Peminjam;

use CodeIgniter\Model;

class Denda_model extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    /**
     * Mendapatkan semua denda yang belum dibayar untuk user tertentu
     */
    public function getUnpaidDenda($userId)
    {
        $query = $this->db->table('pengembalian p')
            ->select('p.id_pengembalian, p.tanggal_dikembalikan, p.total_denda, p.status_pembayaran,
                      pj.id_peminjaman, pj.tanggal_pinjam, pj.tanggal_kembali,
                      COALESCE(SUM(pd.jumlah_dibayar), 0) as total_dibayar,
                      (p.total_denda - COALESCE(SUM(pd.jumlah_dibayar), 0)) as sisa_denda')
            ->join('peminjaman pj', 'p.id_peminjaman = pj.id_peminjaman')
            ->join('pembayaran_denda pd', 'p.id_pengembalian = pd.id_pengembalian', 'left')
            ->where('pj.id_user', $userId)
            ->where('p.status_pembayaran !=', 'lunas')
            ->where('p.total_denda >', 0)
            ->groupBy('p.id_pengembalian')
            ->orderBy('p.tanggal_dikembalikan', 'DESC')
            ->get()
            ->getResultArray();
        
        return $query;
    }

    /**
     * Mendapatkan semua denda (termasuk yang sudah lunas) untuk user tertentu
     */
    public function getAllDenda($userId, $status = null)
    {
        $builder = $this->db->table('pengembalian p')
            ->select('p.id_pengembalian, p.tanggal_dikembalikan, p.total_denda, p.status_pembayaran, p.denda_telat,
                      pj.id_peminjaman, pj.tanggal_pinjam, pj.tanggal_kembali,
                      COALESCE(SUM(pd.jumlah_dibayar), 0) as total_dibayar,
                      (p.total_denda - COALESCE(SUM(pd.jumlah_dibayar), 0)) as sisa_denda')
            ->join('peminjaman pj', 'p.id_peminjaman = pj.id_peminjaman')
            ->join('pembayaran_denda pd', 'p.id_pengembalian = pd.id_pengembalian', 'left')
            ->where('pj.id_user', $userId)
            ->where('p.total_denda >', 0)
            ->groupBy('p.id_pengembalian')
            ->orderBy('p.tanggal_dikembalikan', 'DESC');
        
        if ($status && $status != 'all') {
            $builder->where('p.status_pembayaran', $status);
        }
        
        return $builder->get()->getResultArray();
    }

    /**
     * Mendapatkan detail denda berdasarkan ID pengembalian
     */
    public function getDendaDetail($idPengembalian, $userId)
    {
        $query = $this->db->table('pengembalian p')
            ->select('p.*, pj.id_peminjaman, pj.tanggal_pinjam, pj.tanggal_kembali, pj.keterangan as peminjaman_keterangan,
                      u.nama as nama_peminjam, u.nisn, u.kelas, u.no_hp')
            ->join('peminjaman pj', 'p.id_peminjaman = pj.id_peminjaman')
            ->join('users u', 'pj.id_user = u.id_user')
            ->where('p.id_pengembalian', $idPengembalian)
            ->where('pj.id_user', $userId)
            ->get()
            ->getRowArray();
        
        if ($query) {
            // Ambil riwayat pembayaran
            $query['riwayat_pembayaran'] = $this->getPaymentHistoryByPengembalian($idPengembalian);
            
            // Hitung total dibayar
            $query['total_dibayar'] = array_sum(array_column($query['riwayat_pembayaran'], 'jumlah_dibayar'));
            $query['sisa_denda'] = $query['total_denda'] - $query['total_dibayar'];
        }
        
        return $query;
    }

    /**
     * Mendapatkan riwayat pembayaran untuk satu pengembalian
     */
    public function getPaymentHistoryByPengembalian($idPengembalian)
    {
        return $this->db->table('pembayaran_denda')
            ->select('*')
            ->where('id_pengembalian', $idPengembalian)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    /**
     * Mengecek apakah user memiliki denda yang belum dibayar
     */
    public function hasOutstandingDenda($userId)
    {
        $denda = $this->getUnpaidDenda($userId);
        return !empty($denda);
    }

    /**
     * Mendapatkan total denda yang belum dibayar
     */
    public function getTotalOutstandingDenda($userId)
    {
        $denda = $this->getUnpaidDenda($userId);
        $total = 0;
        foreach ($denda as $item) {
            $total += $item['sisa_denda'];
        }
        return $total;
    }

    /**
     * Mendapatkan total denda (termasuk yang sudah lunas)
     */
    public function getTotalAllDenda($userId)
    {
        $builder = $this->db->table('pengembalian p')
            ->select('COALESCE(SUM(p.total_denda), 0) as total')
            ->join('peminjaman pj', 'p.id_peminjaman = pj.id_peminjaman')
            ->where('pj.id_user', $userId);
        
        $result = $builder->get()->getRowArray();
        return $result['total'] ?? 0;
    }

    /**
     * Mendapatkan statistik denda
     */
    public function getDendaStats($userId)
    {
        $allDenda = $this->getAllDenda($userId);
        
        $stats = [
            'total_denda' => 0,
            'total_lunas' => 0,
            'total_belum_bayar' => 0,
            'total_sebagian' => 0,
            'jumlah_transaksi' => 0
        ];
        
        foreach ($allDenda as $denda) {
            $stats['total_denda'] += $denda['total_denda'];
            
            if ($denda['status_pembayaran'] == 'lunas') {
                $stats['total_lunas'] += $denda['total_denda'];
            } elseif ($denda['status_pembayaran'] == 'belum_dibayar') {
                $stats['total_belum_bayar'] += $denda['sisa_denda'];
            } elseif ($denda['status_pembayaran'] == 'sebagian') {
                $stats['total_sebagian'] += $denda['sisa_denda'];
            }
            
            $stats['jumlah_transaksi']++;
        }
        
        return $stats;
    }

    /**
     * Mendapatkan riwayat pembayaran denda
     */
    public function getPaymentHistory($userId, $limit = 10)
    {
        return $this->db->table('pembayaran_denda pd')
            ->select('pd.*, pj.id_peminjaman, pj.tanggal_pinjam, pj.tanggal_kembali,
                      p.tanggal_dikembalikan, p.total_denda, p.status_pembayaran')
            ->join('pengembalian p', 'pd.id_pengembalian = p.id_pengembalian')
            ->join('peminjaman pj', 'p.id_peminjaman = pj.id_peminjaman')
            ->where('pj.id_user', $userId)
            ->orderBy('pd.created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    /**
     * Memproses pembayaran denda
     */
    public function processPayment($idPengembalian, $userId, $jumlahBayar, $metode = 'tunai', $dibayarOleh = null)
    {
        // Mulai transaksi
        $this->db->transBegin();
        
        try {
            // Ambil data pengembalian
            $pengembalian = $this->db->table('pengembalian p')
                ->select('p.*, pj.id_user as peminjam_id')
                ->join('peminjaman pj', 'p.id_peminjaman = pj.id_peminjaman')
                ->where('p.id_pengembalian', $idPengembalian)
                ->where('pj.id_user', $userId)
                ->get()
                ->getRowArray();
            
            if (!$pengembalian) {
                throw new \Exception('Data pengembalian tidak ditemukan');
            }
            
            // Hitung total yang sudah dibayar
            $totalDibayarSebelumnya = $this->db->table('pembayaran_denda')
                ->select('COALESCE(SUM(jumlah_dibayar), 0) as total')
                ->where('id_pengembalian', $idPengembalian)
                ->get()
                ->getRowArray()['total'];
            
            $sisaDenda = $pengembalian['total_denda'] - $totalDibayarSebelumnya;
            
            if ($jumlahBayar > $sisaDenda) {
                throw new \Exception('Jumlah pembayaran melebihi sisa denda');
            }
            
            // Simpan pembayaran
            $dataPembayaran = [
                'id_pengembalian' => $idPengembalian,
                'id_user' => $userId,
                'jumlah_dibayar' => $jumlahBayar,
                'sisa_denda' => $sisaDenda - $jumlahBayar,
                'metode_pembayaran' => $metode,
                'status' => ($sisaDenda - $jumlahBayar) == 0 ? 'lunas' : 'sebagian',
                'dibayar_oleh' => $dibayarOleh ?? $userId,
                'keterangan' => 'Pembayaran denda via sistem',
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $this->db->table('pembayaran_denda')->insert($dataPembayaran);
            
            // Update status di tabel pengembalian
            $newStatus = ($sisaDenda - $jumlahBayar) == 0 ? 'lunas' : 'sebagian';
            $this->db->table('pengembalian')
                ->where('id_pengembalian', $idPengembalian)
                ->update(['status_pembayaran' => $newStatus]);
            
            // Catat log aktivitas
            $this->db->table('log_aktivitas')->insert([
                'id_user' => $userId,
                'aktivitas' => "Pembayaran denda #{$idPengembalian} sebesar Rp " . number_format($jumlahBayar, 0, ',', '.') . " - Status: {$newStatus}",
                'waktu' => date('Y-m-d H:i:s')
            ]);
            
            $this->db->transCommit();
            
            return [
                'success' => true,
                'message' => 'Pembayaran berhasil diproses',
                'status' => $newStatus,
                'sisa_denda' => $sisaDenda - $jumlahBayar
            ];
            
        } catch (\Exception $e) {
            $this->db->transRollback();
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
}