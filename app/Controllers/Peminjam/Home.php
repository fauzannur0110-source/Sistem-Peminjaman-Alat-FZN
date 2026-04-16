<?php

namespace App\Controllers\Peminjam;

use App\Controllers\BaseController;
use App\Models\Peminjam\Dashboard_model;

class Home extends BaseController
{
    protected $dashboardModel;
    protected $session;

    public function __construct()
    {
        $this->dashboardModel = new Dashboard_model();
        $this->session = session();

        // PERBAIKAN: Cek session peminjam dengan key yang benar
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'));
        }
    }

    public function index()
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        // PERBAIKAN: Gunakan key session yang benar untuk peminjam
        $userId = $this->session->get('peminjam_id_user');
        
        // Ambil notifikasi
        $notifications = $this->dashboardModel->getNotifications($userId, 10);
        $unreadCount = $this->dashboardModel->getUnreadNotificationCount($userId);
        
        $data = [
            'title' => 'Dashboard Peminjam',
            'user' => $this->dashboardModel->getUserData($userId),
            'stats' => $this->dashboardModel->getDashboardStats($userId),
            'pinjaman_aktif' => $this->dashboardModel->getPinjamanAktif($userId, 5),
            'alat_populer' => $this->dashboardModel->getAlatPopuler(5),
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
            'breadcrumb' => 'Dashboard'
        ];

        return view('Peminjam/dashboard_view', $data);
    }

    /**
     * API untuk mendapatkan notifikasi terbaru (real-time)
     */
    public function getLatestNotifications()
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }
        
        $userId = $this->session->get('peminjam_id_user');
        $lastId = $this->request->getPost('last_id') ?? 0;
        
        $notifications = $this->dashboardModel->getLatestNotifications($userId, $lastId, 5);
        $unreadCount = $this->dashboardModel->getUnreadNotificationCount($userId);
        
        return $this->response->setJSON([
            'status' => 'success',
            'notifications' => $notifications,
            'unread_count' => $unreadCount
        ]);
    }

    /**
     * Menandai notifikasi telah dibaca
     */
    public function markNotificationRead()
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }
        
        $userId = $this->session->get('peminjam_id_user');
        $notificationId = $this->request->getPost('notification_id');
        
        if ($notificationId) {
            $this->dashboardModel->markNotificationAsRead($notificationId, $userId);
        } else {
            // Jika tidak ada ID, tandai semua sebagai dibaca
            $this->dashboardModel->markAllNotificationsAsRead($userId);
        }
        
        $unreadCount = $this->dashboardModel->getUnreadNotificationCount($userId);
        
        return $this->response->setJSON([
            'status' => 'success',
            'unread_count' => $unreadCount
        ]);
    }

    /**
     * Mengembalikan alat (contoh fungsi yang akan memicu notifikasi)
     */
    public function kembalikanAlat($id)
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }
        
        $userId = $this->session->get('peminjam_id_user');
        
        // Logika pengembalian alat (sesuaikan dengan kebutuhan)
        // ... 
        
        // Contoh menambahkan notifikasi
        $this->dashboardModel->addNotification(
            $userId,
            'Pengembalian Alat',
            'Pengajuan pengembalian alat sedang diproses',
            'pengembalian',
            $id
        );
        
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Pengembalian berhasil diproses'
        ]);
    }
}