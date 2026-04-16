<?php

namespace App\Models\Peminjam;

use CodeIgniter\Model;

class Dashboard_model extends Model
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

    public function getDashboardStats($userId)
    {
        $stats = [];
        
        $builder = $this->db->table('alat');
        $builder->where('stok >', 0);
        $stats['total_alat'] = $builder->countAllResults();

        $builder = $this->db->table('peminjaman');
        $builder->where('id_user', $userId)
                ->whereIn('status', ['disetujui', 'dipinjam']);
        $stats['pinjaman_aktif'] = $builder->countAllResults();

        $builder = $this->db->table('peminjaman');
        $builder->where('id_user', $userId)
                ->where('status', 'menunggu');
        $stats['menunggu'] = $builder->countAllResults();

        $builder = $this->db->table('peminjaman');
        $builder->where('id_user', $userId)
                ->where('status', 'dipinjam')
                ->where('tanggal_kembali <', date('Y-m-d'));
        $stats['telat'] = $builder->countAllResults();

        return $stats;
    }

    public function getPinjamanAktif($userId, $limit = 5)
    {
        $builder = $this->db->table('peminjaman p');
        $builder->select('p.*, a.nama_alat, a.foto_alat, k.nama_kategori, dp.jumlah')
                ->join('detail_peminjaman dp', 'p.id_peminjaman = dp.id_peminjaman')
                ->join('alat a', 'dp.id_alat = a.id_alat')
                ->join('kategori k', 'a.id_kategori = k.id_kategori', 'left')
                ->where('p.id_user', $userId)
                ->whereIn('p.status', ['disetujui', 'dipinjam'])
                ->orderBy('p.tanggal_pinjam', 'DESC')
                ->limit($limit);
        return $builder->get()->getResultArray();
    }

    public function getAlatPopuler($limit = 5)
    {
        $builder = $this->db->table('detail_peminjaman dp');
        $builder->select('a.id_alat, a.nama_alat, a.foto_alat, k.nama_kategori, SUM(dp.jumlah) as jumlah_pinjam')
                ->join('alat a', 'dp.id_alat = a.id_alat')
                ->join('kategori k', 'a.id_kategori = k.id_kategori', 'left')
                ->groupBy('dp.id_alat')
                ->orderBy('jumlah_pinjam', 'DESC')
                ->limit($limit);
        return $builder->get()->getResultArray();
    }

    /**
     * Mendapatkan notifikasi untuk user tertentu
     */
    public function getNotifications($userId, $limit = 10, $offset = 0, $type = 'all', $search = '')
    {
        try {
            // Gunakan stored procedure jika ada
            $query = $this->db->query(
                "CALL sp_get_notifikasi_user(?, ?, ?, ?, ?)",
                [$userId, $type, $search, $limit, $offset]
            );
            
            $result = $query->getResultArray();
            $query->freeResult();
            
            // Tutup koneksi untuk membersihkan
            mysqli_next_result($this->db->connID);
            
            return $result;
            
        } catch (\Exception $e) {
            // Fallback ke query biasa
            $builder = $this->db->table('notifikasi');
            $builder->where('id_user', $userId);
            
            if ($type !== 'all') {
                $builder->where('tipe', $type);
            }
            
            if (!empty($search)) {
                $builder->groupStart()
                        ->like('judul', $search)
                        ->orLike('isi', $search)
                        ->groupEnd();
            }
            
            $builder->orderBy('created_at', 'DESC')
                    ->limit($limit, $offset);
            
            $notifications = $builder->get()->getResultArray();
            
            foreach ($notifications as &$notif) {
                $notif['time_ago'] = $this->timeAgo($notif['created_at']);
                $notif['formatted_date'] = date('d M Y H:i', strtotime($notif['created_at']));
            }
            
            return $notifications;
        }
    }

    /**
     * Mendapatkan total notifikasi
     */
    public function getTotalNotifications($userId, $type = 'all', $search = '')
    {
        // Gunakan query biasa untuk menghindari masalah multiple result sets
        $builder = $this->db->table('notifikasi');
        $builder->where('id_user', $userId);
        
        if ($type !== 'all') {
            $builder->where('tipe', $type);
        }
        
        if (!empty($search)) {
            $builder->groupStart()
                    ->like('judul', $search)
                    ->orLike('isi', $search)
                    ->groupEnd();
        }
        
        return $builder->countAllResults();
    }

    /**
     * Mendapatkan statistik notifikasi (tanpa stored procedure)
     */
    public function getNotificationStats($userId)
    {
        $stats = [
            'total' => 0,
            'unread' => 0,
            'read' => 0,
            'by_type' => []
        ];
        
        // Total notifikasi
        $builder = $this->db->table('notifikasi');
        $stats['total'] = $builder->where('id_user', $userId)->countAllResults();
        
        // Unread notifikasi
        $builder = $this->db->table('notifikasi');
        $stats['unread'] = $builder->where('id_user', $userId)->where('is_dibaca', 0)->countAllResults();
        
        $stats['read'] = $stats['total'] - $stats['unread'];
        
        // Per tipe
        $builder = $this->db->table('notifikasi');
        $byType = $builder->select('tipe, COUNT(*) as jumlah')
                          ->where('id_user', $userId)
                          ->groupBy('tipe')
                          ->get()
                          ->getResultArray();
        
        foreach ($byType as $item) {
            $stats['by_type'][$item['tipe']] = $item['jumlah'];
        }
        
        return $stats;
    }

    /**
     * Mendapatkan jumlah notifikasi yang belum dibaca
     */
    public function getUnreadNotificationCount($userId)
    {
        $builder = $this->db->table('notifikasi');
        $builder->where('id_user', $userId)
                ->where('is_dibaca', 0);
        return $builder->countAllResults();
    }

    /**
     * Menandai notifikasi telah dibaca
     */
    public function markNotificationAsRead($notificationId, $userId)
    {
        try {
            // Gunakan stored procedure jika ada
            $this->db->query(
                "CALL sp_mark_notification_read(?, ?, @affected_rows)",
                [$notificationId, $userId]
            );
            
            $result = $this->db->query("SELECT @affected_rows AS affected_rows")->getRowArray();
            
            // Bersihkan hasil
            mysqli_next_result($this->db->connID);
            
            return ($result['affected_rows'] ?? 0) > 0;
            
        } catch (\Exception $e) {
            // Fallback ke query biasa
            return $this->db->table('notifikasi')
                    ->where('id_notifikasi', $notificationId)
                    ->where('id_user', $userId)
                    ->update(['is_dibaca' => 1, 'updated_at' => date('Y-m-d H:i:s')]);
        }
    }

    /**
     * Menandai semua notifikasi telah dibaca
     */
    public function markAllNotificationsAsRead($userId)
    {
        try {
            $this->db->query(
                "CALL sp_mark_all_notifications_read(?, @affected_rows)",
                [$userId]
            );
            
            $result = $this->db->query("SELECT @affected_rows AS affected_rows")->getRowArray();
            
            mysqli_next_result($this->db->connID);
            
            return ($result['affected_rows'] ?? 0) > 0;
            
        } catch (\Exception $e) {
            return $this->db->table('notifikasi')
                    ->where('id_user', $userId)
                    ->where('is_dibaca', 0)
                    ->update(['is_dibaca' => 1, 'updated_at' => date('Y-m-d H:i:s')]);
        }
    }

    /**
     * Mendapatkan notifikasi terbaru
     */
    public function getLatestNotifications($userId, $lastId = 0, $limit = 5)
    {
        $builder = $this->db->table('notifikasi');
        $builder->where('id_user', $userId);
        
        if ($lastId > 0) {
            $builder->where('id_notifikasi >', $lastId);
        }
        
        $builder->orderBy('created_at', 'DESC')
                ->limit($limit);
        
        $notifications = $builder->get()->getResultArray();
        
        foreach ($notifications as &$notif) {
            $notif['time_ago'] = $this->timeAgo($notif['created_at']);
        }
        
        return $notifications;
    }

    /**
     * Menambahkan notifikasi baru
     */
    public function addNotification($userId, $judul, $isi, $tipe = 'info', $idReferensi = null)
    {
        try {
            $this->db->query(
                "CALL sp_add_notification(?, ?, ?, ?, ?, @id_notifikasi)",
                [$userId, $judul, $isi, $tipe, $idReferensi]
            );
            
            $result = $this->db->query("SELECT @id_notifikasi AS id_notifikasi")->getRowArray();
            
            mysqli_next_result($this->db->connID);
            
            return $result['id_notifikasi'] ?? false;
            
        } catch (\Exception $e) {
            $data = [
                'id_user' => $userId,
                'judul' => $judul,
                'isi' => $isi,
                'tipe' => $tipe,
                'id_referensi' => $idReferensi,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $this->db->table('notifikasi')->insert($data);
            return $this->db->insertID();
        }
    }

    /**
     * Mendapatkan detail notifikasi
     */
    public function getNotificationDetail($notificationId, $userId)
    {
        $builder = $this->db->table('notifikasi');
        $builder->where('id_notifikasi', $notificationId)
                ->where('id_user', $userId);
        return $builder->get()->getRowArray();
    }

    /**
     * Menghapus notifikasi
     */
    public function deleteNotification($notificationId, $userId)
    {
        try {
            $this->db->query(
                "CALL sp_delete_notification(?, ?, @affected_rows)",
                [$notificationId, $userId]
            );
            
            $result = $this->db->query("SELECT @affected_rows AS affected_rows")->getRowArray();
            
            mysqli_next_result($this->db->connID);
            
            return ($result['affected_rows'] ?? 0) > 0;
            
        } catch (\Exception $e) {
            $builder = $this->db->table('notifikasi');
            $builder->where('id_notifikasi', $notificationId)
                    ->where('id_user', $userId);
            return $builder->delete();
        }
    }

    /**
     * Menghapus semua notifikasi
     */
    public function deleteAllNotifications($userId)
    {
        try {
            $this->db->query(
                "CALL sp_delete_all_notifications(?, @affected_rows)",
                [$userId]
            );
            
            $result = $this->db->query("SELECT @affected_rows AS affected_rows")->getRowArray();
            
            mysqli_next_result($this->db->connID);
            
            return ($result['affected_rows'] ?? 0) > 0;
            
        } catch (\Exception $e) {
            $builder = $this->db->table('notifikasi');
            $builder->where('id_user', $userId);
            return $builder->delete();
        }
    }

    /**
     * Format waktu relatif
     */
    private function timeAgo($datetime)
    {
        $time = strtotime($datetime);
        $now = time();
        $diff = $now - $time;
        
        if ($diff < 60) {
            return $diff . ' detik yang lalu';
        } elseif ($diff < 3600) {
            $mins = floor($diff / 60);
            return $mins . ' menit yang lalu';
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . ' jam yang lalu';
        } elseif ($diff < 2592000) {
            $days = floor($diff / 86400);
            return $days . ' hari yang lalu';
        } else {
            return date('d M Y', $time);
        }
    }
}