<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LogAktivitas_model;

class Activities extends BaseController
{
    protected $model;
    
    public function __construct()
    {
        $this->model = new LogAktivitas_model();
        
        // Cek apakah user sudah login dan role admin
        if (!session()->get('admin_logged_in') || session()->get('admin_role_id') != 1) {
            return redirect()->to(base_url('login'));
        }
    }
    
    public function index()
    {
        if (!session()->get('admin_logged_in')) {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard'));
        }
        
        // Setup pagination
        $perPage = 20;
        $currentPage = $this->request->getVar('page') ? $this->request->getVar('page') : 1;
        
        // Get filter parameters
        $search = $this->request->getVar('search');
        $date_from = $this->request->getVar('date_from');
        $date_to = $this->request->getVar('date_to');
        $user_id = $this->request->getVar('user_id');
        
        // Get data with filters
        $logs = $this->model->getLogsWithFilters($search, $date_from, $date_to, $user_id);
        $total = count($logs);
        
        // Paginate data
        $offset = ($currentPage - 1) * $perPage;
        $paginatedLogs = array_slice($logs, $offset, $perPage);
        
        // Get users for filter dropdown
        $users = $this->model->getUsersForFilter();
        
        $data = [
            'title' => 'Log Aktivitas Sistem',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'logs' => $paginatedLogs,
            'users' => $users,
            'pager' => [
                'total' => $total,
                'perPage' => $perPage,
                'currentPage' => $currentPage
            ],
            'filters' => [
                'search' => $search,
                'date_from' => $date_from,
                'date_to' => $date_to,
                'user_id' => $user_id
            ]
        ];
        
        return view('admin/activities_view', $data);
    }
    
    public function clearOldLogs()
    {
        // Cek request method
        if (!$this->request->is('post')) {
            return redirect()->to(base_url('admin/activities'));
        }
        
        if (!session()->get('admin_logged_in')) {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super.');
            return redirect()->to(base_url('dashboard'));
        }
        
        $days = $this->request->getPost('days');
        
        // Validasi input
        if (empty($days) || !is_numeric($days) || $days < 1) {
            session()->setFlashdata('error', 'Periode hari tidak valid.');
            return redirect()->to(base_url('admin/activities'));
        }
        
        // Validasi maksimal 365 hari
        if ($days > 365) {
            $days = 365;
        }
        
        // Hitung jumlah log yang akan dihapus
        $dateLimit = date('Y-m-d H:i:s', strtotime("-$days days"));
        $countBefore = $this->model->countLogsOlderThan($dateLimit);
        
        if ($countBefore == 0) {
            session()->setFlashdata('warning', 'Tidak ada log aktivitas yang lebih lama dari ' . $days . ' hari.');
            return redirect()->to(base_url('admin/activities'));
        }
        
        // Hapus log lama
        $deleted = $this->model->clearOldLogs($days);
        
        if ($deleted !== false) {
            // Log activity
            $this->logActivity('membersihkan ' . $deleted . ' log aktivitas yang lebih lama dari ' . $days . ' hari');
            
            session()->setFlashdata('success', 'Berhasil menghapus ' . $deleted . ' log aktivitas yang lebih lama dari ' . $days . ' hari.');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus log aktivitas. Silakan coba lagi.');
        }
        
        return redirect()->to(base_url('admin/activities'));
    }
    
    public function export()
    {
        if (!session()->get('admin_logged_in')) {
            session()->setFlashdata('error', 'Silakan login terlebih dahulu.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super.');
            return redirect()->to(base_url('dashboard'));
        }
        
        $search = $this->request->getVar('search');
        $date_from = $this->request->getVar('date_from');
        $date_to = $this->request->getVar('date_to');
        $user_id = $this->request->getVar('user_id');
        
        $logs = $this->model->getLogsWithFilters($search, $date_from, $date_to, $user_id);
        
        // Log activity
        $this->logActivity('mengekspor data log aktivitas');
        
        $filename = 'log_aktivitas_' . date('Y-m-d_H-i-s') . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // Add BOM for UTF-8
        fputs($output, $bom = (chr(0xEF) . chr(0xBB) . chr(0xBF)));
        
        // Header
        fputcsv($output, ['ID', 'Waktu', 'Pengguna', 'Role', 'Aktivitas']);
        
        // Data
        foreach ($logs as $log) {
            fputcsv($output, [
                $log->id_log,
                $log->waktu,
                $log->nama,
                $log->nama_role,
                $log->aktivitas
            ]);
        }
        
        fclose($output);
        exit;
    }
    
    private function logActivity($activity)
    {
        $this->model->logActivity(
            session()->get('admin_id'),
            $activity
        );
    }
}