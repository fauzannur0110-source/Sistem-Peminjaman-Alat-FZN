<?php

namespace App\Controllers\Peminjam;

use App\Controllers\BaseController;
use App\Models\Peminjam\Dashboard_model;

class BasePeminjam extends BaseController
{
    protected $dashboardModel;
    protected $session;
    protected $data = [];

    public function __construct()
    {
        parent::__construct();
        
        $this->dashboardModel = new Dashboard_model();
        $this->session = session();

        // Cek login peminjam
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'));
        }

        // Load data notifikasi untuk semua halaman
        $this->loadGlobalData();
    }

    protected function loadGlobalData()
    {
        $userId = $this->session->get('peminjam_id_user');
        
        if ($userId) {
            // Ambil notifikasi terbaru (5 notifikasi terakhir)
            $this->data['global_notifications'] = $this->dashboardModel->getNotifications($userId, 5);
            $this->data['global_unread_count'] = $this->dashboardModel->getUnreadNotificationCount($userId);
            $this->data['global_user'] = $this->dashboardModel->getUserData($userId);
        }
    }

    /**
     * Render view dengan data global
     */
    protected function render($view, $data = [])
    {
        // Gabungkan data global dengan data spesifik halaman
        $mergedData = array_merge($this->data, $data);
        return view($view, $mergedData);
    }
}