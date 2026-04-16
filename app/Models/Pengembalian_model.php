<?php
namespace App\Models;

use CodeIgniter\Model;

class Pengembalian_model extends Model
{
    protected $table = 'pengembalian';
    protected $primaryKey = 'id_pengembalian';
    
    protected $allowedFields = [
        'id_peminjaman', 
        'tanggal_dikembalikan', 
        'denda_telat', 
        'total_denda',
        'status_pembayaran',
        'keterangan',
        'created_at'
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';
    
    /**
     * Mendapatkan data peminjaman dengan detail alat
     */
    public function getPeminjamanById($id_peminjaman)
    {
        $db = \Config\Database::connect();
        
        $query = $db->table('peminjaman p')
            ->select('p.*, u.nama as nama_peminjam, u.nisn, u.kelas, u.no_hp, u.username')
            ->join('users u', 'u.id_user = p.id_user')
            ->where('p.id_peminjaman', $id_peminjaman)
            ->get();
        
        $result = $query->getRowArray();
        
        if ($result) {
            $result['alat_details'] = $this->getDetailAlatForPeminjaman($id_peminjaman);
        }
        
        return $result;
    }
    
    /**
     * Mendapatkan detail alat untuk peminjaman
     */
    public function getDetailAlatForPeminjaman($id_peminjaman)
    {
        $db = \Config\Database::connect();
        
        $query = $db->table('detail_peminjaman dp')
            ->select('dp.*, a.nama_alat, a.kondisi as kondisi_alat, a.harga_beli, a.id_kategori, k.nama_kategori')
            ->join('alat a', 'a.id_alat = dp.id_alat')
            ->join('kategori k', 'k.id_kategori = a.id_kategori', 'left')
            ->where('dp.id_peminjaman', $id_peminjaman)
            ->get();
        
        return $query->getResultArray();
    }
    
    /**
 * Menghitung total denda (keterlambatan + kerusakan) - MULTI KONDISI
 */
public function calculateTotalFine($loan_id, $return_date, $alat_conditions = [])
{
    $late_fine_result = $this->calculateLateFine($loan_id, $return_date);
    
    $damage_result = $this->calculateDamageFines($loan_id, $alat_conditions);
    
    return [
        'late_fine' => $late_fine_result['late_fine'],
        'hari_terlambat' => $late_fine_result['hari_terlambat'],
        'total_harga_alat' => $late_fine_result['total_harga_alat'],
        'damage_fines' => $damage_result['damage_fines'],
        'damage_total' => $damage_result['damage_total'],
        'total_fine' => $late_fine_result['late_fine'] + $damage_result['damage_total']
    ];
}

/**
 * Menghitung denda keterlambatan (3% per hari dari total harga alat)
 */
public function calculateLateFine($loan_id, $return_date)
{
    $db = \Config\Database::connect();
    
    // Ambil data peminjaman
    $loan = $db->table('peminjaman')
        ->select('tanggal_kembali')
        ->where('id_peminjaman', $loan_id)
        ->get()
        ->getRow();
    
    if (!$loan || !$loan->tanggal_kembali) {
        return [
            'late_fine' => 0,
            'hari_terlambat' => 0,
            'total_harga_alat' => 0
        ];
    }
    
    // Ambil semua alat yang dipinjam beserta harganya
    $detail_alat = $db->table('detail_peminjaman dp')
        ->select('dp.jumlah, a.harga_beli')
        ->join('alat a', 'a.id_alat = dp.id_alat')
        ->where('dp.id_peminjaman', $loan_id)
        ->get()
        ->getResultArray();
    
    // Hitung total harga seluruh alat yang dipinjam
    $total_harga_alat = 0;
    foreach ($detail_alat as $alat) {
        $total_harga_alat += (float)$alat['harga_beli'] * (int)$alat['jumlah'];
    }
    
    // Hitung hari keterlambatan
    $due_date = new \DateTime($loan->tanggal_kembali);
    $return_date_obj = new \DateTime($return_date);
    
    $due_date->setTime(0, 0, 0);
    $return_date_obj->setTime(0, 0, 0);
    
    if ($return_date_obj <= $due_date) {
        return [
            'late_fine' => 0,
            'hari_terlambat' => 0,
            'total_harga_alat' => $total_harga_alat
        ];
    }
    
    $interval = $return_date_obj->diff($due_date);
    $days_late = $interval->days;
    
    // Denda = 3% per hari dari total harga alat
    $late_fine = $total_harga_alat * 0.03 * $days_late;
    
    return [
        'late_fine' => $late_fine,
        'hari_terlambat' => $days_late,
        'total_harga_alat' => $total_harga_alat
    ];
}

/**
 * Menghitung denda kerusakan berdasarkan kondisi alat - MULTI KONDISI
 */
public function calculateDamageFines($loan_id, $alat_conditions = [])
{
    $damage_fines = [];
    $damage_total = 0;
    
    if (empty($alat_conditions)) {
        return [
            'damage_fines' => [],
            'damage_total' => 0
        ];
    }
    
    $db = \Config\Database::connect();
    $detail_alat = $db->table('detail_peminjaman dp')
        ->select('dp.id_alat, dp.jumlah, a.harga_beli, a.kondisi as kondisi_sekarang, a.nama_alat')
        ->join('alat a', 'a.id_alat = dp.id_alat')
        ->where('dp.id_peminjaman', $loan_id)
        ->get()
        ->getResultArray();
    
    foreach ($detail_alat as $alat) {
        $alat_id = $alat['id_alat'];
        
        if (isset($alat_conditions[$alat_id])) {
            $kondisi = $alat_conditions[$alat_id];
            $harga = (float)$alat['harga_beli'];
            
            $denda_total_alat = 0;
            
            if (isset($kondisi['rusak_ringan']) && $kondisi['rusak_ringan'] > 0) {
                $denda_total_alat += ($harga * 0.25) * $kondisi['rusak_ringan'];
            }
            
            if (isset($kondisi['rusak_berat']) && $kondisi['rusak_berat'] > 0) {
                $denda_total_alat += ($harga * 0.7) * $kondisi['rusak_berat'];
            }
            
            if (isset($kondisi['hilang']) && $kondisi['hilang'] > 0) {
                $denda_total_alat += $harga * $kondisi['hilang'];
            }
            
            $damage_fines[$alat_id] = $denda_total_alat;
            $damage_total += $denda_total_alat;
        }
    }
    
    return [
        'damage_fines' => $damage_fines,
        'damage_total' => $damage_total
    ];
}
    
    /**
     * Proses pengembalian dengan multi kondisi
     */
    public function processReturn($data, $alat_conditions = [])
    {
        $db = \Config\Database::connect();
        $db->transStart();
        
        try {
            $fine_result = $this->calculateTotalFine(
                $data['id_peminjaman'],
                $data['tanggal_dikembalikan'],
                $alat_conditions
            );
            
            $return_data = [
                'id_peminjaman' => $data['id_peminjaman'],
                'tanggal_dikembalikan' => $data['tanggal_dikembalikan'],
                'denda_telat' => $fine_result['late_fine'],
                'total_denda' => $fine_result['total_fine'],
                'status_pembayaran' => $fine_result['total_fine'] > 0 ? 'belum_dibayar' : 'lunas',
                'keterangan' => $data['keterangan'] ?? '',
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $db->table('pengembalian')->insert($return_data);
            $return_id = $db->insertID();
            
            if (!$return_id) {
                throw new \Exception('Gagal mendapatkan ID pengembalian');
            }
            
            $alat_details = $db->table('detail_peminjaman dp')
                ->select('dp.*, a.nama_alat')
                ->join('alat a', 'a.id_alat = dp.id_alat')
                ->where('dp.id_peminjaman', $data['id_peminjaman'])
                ->get()
                ->getResultArray();
            
            $detail_builder = $db->table('detail_pengembalian');
            
            foreach ($alat_details as $alat) {
                $alat_id = $alat['id_alat'];
                $jumlah = $alat['jumlah'];
                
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
                
                $this->updateStokAlat($alat_id, $kondisi_alat);
            }
            
            $db->table('peminjaman')
                ->where('id_peminjaman', $data['id_peminjaman'])
                ->update(['status' => 'selesai']);
            
            $db->transComplete();
            
            if ($db->transStatus() === false) {
                throw new \Exception('Transaksi gagal');
            }
            
            return $return_id;
            
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', '[Pengembalian_model::processReturn] Error: ' . $e->getMessage());
            throw new \Exception('Gagal memproses pengembalian: ' . $e->getMessage());
        }
    }
    
    /**
     * Update stok alat berdasarkan kondisi
     */
    private function updateStokAlat($alat_id, $kondisi_alat)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('alat');
        
        if (isset($kondisi_alat['baik']) && $kondisi_alat['baik'] > 0) {
            $builder->where('id_alat', $alat_id)
                ->set('stok', 'stok + ' . (int)$kondisi_alat['baik'], false)
                ->update();
        }
        
        if (isset($kondisi_alat['rusak_ringan']) && $kondisi_alat['rusak_ringan'] > 0) {
            $builder->where('id_alat', $alat_id)
                ->set('stok_rusak_ringan', 'stok_rusak_ringan + ' . (int)$kondisi_alat['rusak_ringan'], false)
                ->update();
        }
        
        if (isset($kondisi_alat['rusak_berat']) && $kondisi_alat['rusak_berat'] > 0) {
            $builder->where('id_alat', $alat_id)
                ->set('stok_rusak_berat', 'stok_rusak_berat + ' . (int)$kondisi_alat['rusak_berat'], false)
                ->update();
        }
        
        if (isset($kondisi_alat['hilang']) && $kondisi_alat['hilang'] > 0) {
            $builder->where('id_alat', $alat_id)
                ->set('stok_hilang', 'stok_hilang + ' . (int)$kondisi_alat['hilang'], false)
                ->update();
        }
    }
    
    /**
     * Mendapatkan semua peminjaman yang belum dikembalikan
     */
    public function getPendingLoans()
    {
        $db = \Config\Database::connect();
        
        $loans = $db->table('peminjaman p')
            ->select('p.*, u.nama as nama_peminjam, u.nisn, u.kelas')
            ->join('users u', 'u.id_user = p.id_user')
            ->whereIn('p.status', ['dipinjam', 'proses_pengembalian'])
            ->orderBy('p.tanggal_pinjam', 'DESC')
            ->get()
            ->getResultArray();
        
        foreach ($loans as &$loan) {
            $loan['alat_details'] = $this->getDetailAlatForPeminjaman($loan['id_peminjaman']);
            $loan['total_items'] = count($loan['alat_details']);
        }
        
        return $loans;
    }

    /**
     * Mendapatkan detail pengembalian dengan alat
     */
    public function getPengembalianWithAlatDetails($return_id)
    {
        $db = \Config\Database::connect();
        
        $return = $db->table('pengembalian pg')
            ->select('pg.*, p.id_peminjaman, p.id_user, p.tanggal_pinjam, p.tanggal_kembali, 
                     p.status as status_peminjaman,
                     u.nama as nama_peminjam, u.nisn, u.kelas, u.no_hp')
            ->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
            ->join('users u', 'u.id_user = p.id_user')
            ->where('pg.id_pengembalian', $return_id)
            ->get()
            ->getRowArray();
        
        if (!$return) {
            return null;
        }
        
        // Hitung total yang sudah dibayar
        $total_dibayar = $this->getTotalPaymentByReturnId($return_id);
        $return['total_dibayar'] = $total_dibayar;
        $return['sisa_denda'] = max(0, $return['total_denda'] - $total_dibayar);
        
        $return['detail_pengembalian'] = $db->table('detail_pengembalian dp')
            ->select('dp.*, a.nama_alat, a.harga_beli')
            ->join('alat a', 'a.id_alat = dp.id_alat')
            ->where('dp.id_pengembalian', $return_id)
            ->get()
            ->getResultArray();
        
        return $return;
    }
    
    /**
     * Mendapatkan total pembayaran untuk suatu pengembalian
     */
    public function getTotalPaymentByReturnId($return_id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('pembayaran_denda');
        $builder->select('COALESCE(SUM(jumlah_dibayar), 0) as total');
        $builder->where('id_pengembalian', $return_id);
        $result = $builder->get()->getRow();
        return (float)$result->total;
    }
    
    /**
     * Mendapatkan informasi denda untuk pembayaran
     */
    public function getFinePaymentInfo($return_id)
    {
        $db = \Config\Database::connect();
        
        $builder = $db->table('pengembalian pg');
        $builder->select('pg.*, p.id_user, u.nama as nama_peminjam, u.nisn, u.kelas, u.no_hp, u.email');
        $builder->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman');
        $builder->join('users u', 'u.id_user = p.id_user');
        $builder->where('pg.id_pengembalian', $return_id);
        
        $return = $builder->get()->getRow();
        
        if (!$return) {
            return null;
        }
        
        $return->total_dibayar = $this->getTotalPaymentByReturnId($return_id);
        $return->sisa_denda = max(0, $return->total_denda - $return->total_dibayar);
        
        $history_builder = $db->table('pembayaran_denda');
        $history_builder->select('*');
        $history_builder->where('id_pengembalian', $return_id);
        $history_builder->orderBy('created_at', 'DESC');
        $return->payment_history = $history_builder->get()->getResult();
        
        return $return;
    }
    
    /**
     * Proses pembayaran denda - DIPERBAIKI
     */
    public function processPayment($return_id, $data)
    {
        $db = \Config\Database::connect();
        $db->transStart();
        
        try {
            // Ambil informasi pengembalian
            $builder = $db->table('pengembalian');
            $builder->select('id_peminjaman, total_denda, status_pembayaran');
            $builder->where('id_pengembalian', $return_id);
            $return = $builder->get()->getRow();
            
            if (!$return) {
                throw new \Exception('Data pengembalian tidak ditemukan');
            }
            
            // Hitung total yang sudah dibayar sebelumnya dengan method yang benar
            $total_dibayar_sebelumnya = $this->getTotalPaymentByReturnId($return_id);
            
            $jumlah_dibayar = (float)$data['jumlah_dibayar'];
            $total_denda = (float)$return->total_denda;
            $total_dibayar_baru = $total_dibayar_sebelumnya + $jumlah_dibayar;
            $sisa_denda = max(0, $total_denda - $total_dibayar_baru);
            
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
                'dibayar_oleh' => $data['dibayar_oleh'],
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            $payment_builder = $db->table('pembayaran_denda');
            $payment_builder->insert($payment_data);
            $payment_id = $db->insertID();
            
            // Update status pembayaran di tabel pengembalian
            $return_builder = $db->table('pengembalian');
            $return_builder->where('id_pengembalian', $return_id);
            $return_builder->update(['status_pembayaran' => $status]);
            
            // Catat log aktivitas
            $log_builder = $db->table('log_aktivitas');
            $log_builder->insert([
                'id_user' => session()->get('admin_id') ?? 1,
                'aktivitas' => "Pembayaran denda #{$payment_id} - Pengembalian #{$return_id} - Jumlah: Rp " . number_format($jumlah_dibayar, 0, ',', '.') . " - Status: {$status} - Sisa: Rp " . number_format($sisa_denda, 0, ',', '.'),
                'waktu' => date('Y-m-d H:i:s')
            ]);
            
            // Kirim notifikasi ke peminjam
            $this->sendPaymentNotification($return->id_peminjaman, $return_id, $jumlah_dibayar, $sisa_denda, $status);
            
            $db->transComplete();
            
            if ($db->transStatus() === false) {
                throw new \Exception('Transaksi gagal');
            }
            
            return [
                'payment_id' => $payment_id,
                'status' => $status,
                'total_dibayar' => $total_dibayar_baru,
                'sisa_denda' => $sisa_denda
            ];
            
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', '[Pengembalian_model::processPayment] Error: ' . $e->getMessage());
            throw new \Exception('Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }
    
    /**
     * Kirim notifikasi pembayaran ke peminjam
     */
    private function sendPaymentNotification($peminjaman_id, $return_id, $jumlah_dibayar, $sisa_denda, $status)
    {
        $db = \Config\Database::connect();
        
        $builder = $db->table('peminjaman');
        $builder->select('id_user');
        $builder->where('id_peminjaman', $peminjaman_id);
        $peminjaman = $builder->get()->getRow();
        
        if (!$peminjaman) {
            return;
        }
        
        $id_user = $peminjaman->id_user;
        
        if ($status == 'lunas') {
            $judul = 'Pembayaran Denda Lunas';
            $isi = "Pembayaran denda sebesar Rp " . number_format($jumlah_dibayar, 0, ',', '.') . " telah diterima. Denda Anda telah lunas. Terima kasih.";
        } else {
            $judul = 'Pembayaran Denda Sebagian';
            $isi = "Pembayaran denda sebesar Rp " . number_format($jumlah_dibayar, 0, ',', '.') . " telah diterima. Sisa denda: Rp " . number_format($sisa_denda, 0, ',', '.') . ".";
        }
        
        $notif_builder = $db->table('notifikasi');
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
        $db = \Config\Database::connect();
        $builder = $db->table('pembayaran_denda');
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
        $db = \Config\Database::connect();
        $stats = [];
        
        $builder = $db->table('pengembalian');
        $builder->select('SUM(total_denda) as total_denda_all');
        $result = $builder->get()->getRow();
        $total_denda_all = (float)($result->total_denda_all ?? 0);
        
        $builder = $db->table('pembayaran_denda');
        $builder->select('COALESCE(SUM(jumlah_dibayar), 0) as total_dibayar');
        $result = $builder->get()->getRow();
        $stats['total_dibayar'] = (float)($result->total_dibayar ?? 0);
        $stats['total_belum_dibayar'] = max(0, $total_denda_all - $stats['total_dibayar']);
        
        $builder = $db->table('pengembalian');
        $builder->where('status_pembayaran', 'lunas');
        $builder->where('total_denda >', 0);
        $stats['lunas'] = $builder->countAllResults();
        
        $builder = $db->table('pengembalian');
        $builder->where('status_pembayaran', 'sebagian');
        $builder->where('total_denda >', 0);
        $stats['sebagian'] = $builder->countAllResults();
        
        $builder = $db->table('pengembalian');
        $builder->where('status_pembayaran', 'belum_dibayar');
        $builder->where('total_denda >', 0);
        $stats['belum_dibayar'] = $builder->countAllResults();
        
        return $stats;
    }

    private function getReturnsData($monthFilter = null)
    {
        $db = \Config\Database::connect();
        
        $builder = $db->table('pengembalian pg')
            ->select('pg.*, p.id_peminjaman, p.id_user, p.tanggal_pinjam, p.tanggal_kembali, 
                     p.status as status_peminjaman, p.keterangan,
                     u.nama as nama_peminjam, u.username,
                     pg.total_denda as denda')
            ->join('peminjaman p', 'p.id_peminjaman = pg.id_peminjaman')
            ->join('users u', 'u.id_user = p.id_user')
            ->orderBy('pg.tanggal_dikembalikan', 'DESC');
        
        if ($monthFilter) {
            $builder->where("DATE_FORMAT(pg.tanggal_dikembalikan, '%Y-%m') =", $monthFilter);
        }
        
        $returns = $builder->get()->getResultArray();
        
        foreach ($returns as &$return) {
            $return['details'] = $this->getDetailAlatForPeminjaman($return['id_peminjaman']);
            $return['total_dibayar'] = $this->getTotalPaymentByReturnId($return['id_pengembalian']);
            $return['sisa_denda'] = max(0, $return['total_denda'] - $return['total_dibayar']);
            
            $return['detail_pengembalian'] = $db->table('detail_pengembalian dp')
                ->select('dp.*, a.nama_alat, a.harga_beli')
                ->join('alat a', 'a.id_alat = dp.id_alat')
                ->where('dp.id_pengembalian', $return['id_pengembalian'])
                ->get()
                ->getResultArray();
            
            if (!empty($return['details'])) {
                $firstAlat = $return['details'][0];
                $return['nama_alat'] = $firstAlat['nama_alat'];
                $return['nama_kategori'] = $firstAlat['nama_kategori'] ?? 'Tanpa Kategori';
                
                if (count($return['details']) > 1) {
                    $totalAlat = count($return['details']);
                    $totalJumlah = array_sum(array_column($return['details'], 'jumlah'));
                    $return['nama_alat'] = $totalJumlah . ' item dari ' . $totalAlat . ' alat';
                    $return['nama_kategori'] = 'Beragam';
                }
            } else {
                $return['nama_alat'] = 'Tidak ada alat';
                $return['nama_kategori'] = 'Tidak ada kategori';
            }
            
            if (!isset($return['denda']) && isset($return['total_denda'])) {
                $return['denda'] = $return['total_denda'];
            }
        }
        
        return $returns;
    }
}