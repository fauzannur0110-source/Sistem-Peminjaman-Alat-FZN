<?php

namespace App\Controllers\Peminjam;

use App\Controllers\BaseController;
use App\Models\Peminjam\Dashboard_model;

class Notifications extends BaseController
{
    protected $dashboardModel;
    protected $session;
    protected $db;

    public function __construct()
    {
        $this->dashboardModel = new Dashboard_model();
        $this->session = session();
        $this->db = \Config\Database::connect();

        // Cek session peminjam
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'));
        }
    }

    public function index()
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        
        $userId = $this->session->get('peminjam_id_user');
        
        // Ambil parameter filter
        $type = $this->request->getGet('type') ?? 'all';
        $search = $this->request->getGet('search') ?? '';
        $page = (int)($this->request->getGet('page') ?? 1);
        $perPage = 10;
        
        // Ambil notifikasi dengan pagination menggunakan SP
        $offset = ($page - 1) * $perPage;
        $notifications = $this->dashboardModel->getNotifications($userId, $perPage, $offset, $type, $search);
        $totalNotifications = $this->dashboardModel->getTotalNotifications($userId, $type, $search);
        
        // Ambil statistik notifikasi menggunakan SP
        $stats = $this->dashboardModel->getNotificationStats($userId);
        
        $data = [
            'title' => 'Semua Notifikasi',
            'user' => $this->dashboardModel->getUserData($userId),
            'notifications' => $notifications,
            'stats' => $stats,
            'current_type' => $type,
            'search' => $search,
            'pager' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $totalNotifications,
                'total_pages' => ceil($totalNotifications / $perPage)
            ],
            'breadcrumb' => 'Notifikasi'
        ];

        return view('Peminjam/notifications_view', $data);
    }

    /**
     * Menandai notifikasi telah dibaca
     */
    public function markRead($id = null)
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }

        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }
        
        $userId = $this->session->get('peminjam_id_user');
        
        if ($id) {
            $success = $this->dashboardModel->markNotificationAsRead($id, $userId);
        } else {
            $success = $this->dashboardModel->markAllNotificationsAsRead($userId);
        }
        
        $unreadCount = $this->dashboardModel->getUnreadNotificationCount($userId);
        
        return $this->response->setJSON([
            'status' => $success ? 'success' : 'error',
            'message' => $success ? 'Notifikasi ditandai telah dibaca' : 'Gagal menandai notifikasi',
            'unread_count' => $unreadCount
        ]);
    }

    /**
     * Menghapus notifikasi
     */
    public function delete($id)
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }
        
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }
        
        $userId = $this->session->get('peminjam_id_user');
        $success = $this->dashboardModel->deleteNotification($id, $userId);
        
        $unreadCount = $this->dashboardModel->getUnreadNotificationCount($userId);
        
        return $this->response->setJSON([
            'status' => $success ? 'success' : 'error',
            'message' => $success ? 'Notifikasi berhasil dihapus' : 'Gagal menghapus notifikasi',
            'unread_count' => $unreadCount
        ]);
    }

    /**
     * Menghapus semua notifikasi
     */
    public function deleteAll()
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }
        
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }
        
        $userId = $this->session->get('peminjam_id_user');
        $success = $this->dashboardModel->deleteAllNotifications($userId);
        
        return $this->response->setJSON([
            'status' => $success ? 'success' : 'error',
            'message' => $success ? 'Semua notifikasi berhasil dihapus' : 'Gagal menghapus notifikasi'
        ]);
    }

    /**
     * Mendapatkan detail notifikasi
     */
    public function detail($id)
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }
        
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }
        
        $userId = $this->session->get('peminjam_id_user');
        $notification = $this->dashboardModel->getNotificationDetail($id, $userId);
        
        if (!$notification) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Notifikasi tidak ditemukan'
            ]);
        }
        
        // Tandai sebagai dibaca jika belum
        if (!$notification['is_dibaca']) {
            $this->dashboardModel->markNotificationAsRead($id, $userId);
            $notification['is_dibaca'] = 1;
        }
        
        // Format tanggal
        $notification['time_ago'] = $this->timeAgo($notification['created_at']);
        $notification['formatted_date'] = date('d M Y H:i', strtotime($notification['created_at']));
        
        return $this->response->setJSON([
            'status' => 'success',
            'notification' => $notification
        ]);
    }

    /**
     * Mendapatkan notifikasi terbaru (untuk real-time polling)
     */
    public function getLatest($lastId = 0)
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Unauthorized'
            ])->setStatusCode(401);
        }
        
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }
        
        $userId = $this->session->get('peminjam_id_user');
        $notifications = $this->dashboardModel->getLatestNotifications($userId, $lastId, 10);
        $unreadCount = $this->dashboardModel->getUnreadNotificationCount($userId);
        
        return $this->response->setJSON([
            'status' => 'success',
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
            'has_new' => !empty($notifications)
        ]);
    }

    /**
     * Format waktu relatif (time ago)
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