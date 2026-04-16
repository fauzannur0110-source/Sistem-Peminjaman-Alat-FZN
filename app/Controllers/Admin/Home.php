<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Dashboard_model;

class Home extends BaseController
{
    protected $model;
    
    public function __construct()
    {
        $this->model = new Dashboard_model();
        
        // Cek apakah user sudah login dan role admin
        if (!session()->get('admin_logged_in') || session()->get('admin_role_id') != 1) {
            return redirect()->to(base_url('login'));
        }
    }
    
    public function index()
    {
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        $data = [
            'title' => 'Dashboard Admin',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'stats' => $this->model->getDashboardStats(),
            'recent_activities' => $this->model->getRecentActivities(10),
            'pending_requests' => $this->model->getPendingRequests(5),
            'upcoming_returns' => $this->model->getUpcomingReturns(5),
            'low_stock_items' => $this->model->getLowStockItems(5)
        ];
        
        return view('admin/dashboard_view', $data);
    }
}