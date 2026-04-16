<?php
namespace App\Controllers\Petugas;

use App\Controllers\BaseController;
use App\Models\Petugas\Dashboard_model;

class Home extends BaseController
{
    protected $model;
    
    public function __construct()
    {
        $this->model = new Dashboard_model();
        
        // Cek apakah user sudah login dan role petugas
        if (!session()->get('petugas_logged_in') || session()->get('petugas_role_id') != 2) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai petugas!');
        }
    }
    
    public function index()
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        $data = [
            'title' => 'Dashboard Petugas',
            'user' => [
                'name' => session()->get('petugas_name'),
                'username' => session()->get('petugas_username')
            ],
            'stats' => $this->model->getDashboardStats(),
            'pending_requests' => $this->model->getPendingRequests(10),
            'active_loans' => $this->model->getActiveLoans(10),
            'upcoming_returns' => $this->model->getUpcomingReturns(5),
            'low_stock_items' => $this->model->getLowStockItems(5)
        ];
        
        return view('petugas/dashboard_view', $data);
    }
    
    public function approveLoan($id)
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        // Update status peminjaman menjadi disetujui
        $this->model->updateLoanStatus($id, 'disetujui');
        
        // Log aktivitas
        $this->model->logActivity(session()->get('petugas_id'), 
            "Menyetujui peminjaman ID: $id");
        
        return redirect()->to(base_url('petugas/home'))
            ->with('success', 'Peminjaman berhasil disetujui');
    }
    
    public function returnItem($id)
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        // Proses pengembalian alat
        $loan = $this->model->getLoanDetail($id);
        
        $data = [
            'title' => 'Pengembalian Alat',
            'loan' => $loan,
            'denda' => $this->calculateFine($loan)
        ];
        
        return view('petugas/return_view', $data);
    }
    
    public function processReturn($id)
    {
        if (!session()->get('petugas_logged_in')) {
            // Belum login
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman petugas!');
        } elseif (session()->get('petugas_role_id') != 2) {
            // Sudah login tapi role-nya bukan petugas
            return redirect()->to(base_url('dashboard'))->with('error', 'Akses ditolak! Halaman ini khusus untuk petugas.');
        }
        // Proses pengembalian
        $tanggal_dikembalikan = $this->request->getPost('tanggal_dikembalikan');
        $denda = $this->request->getPost('denda');
        
        // Simpan ke tabel pengembalian
        $this->model->processReturn($id, $tanggal_dikembalikan, $denda);
        
        // Update status peminjaman
        $this->model->updateLoanStatus($id, 'selesai');
        
        // Log aktivitas
        $this->model->logActivity(session()->get('petugas_id'),
            "Memproses pengembalian ID peminjaman: $id");
        
        return redirect()->to(base_url('petugas/home'))
            ->with('success', 'Pengembalian berhasil diproses');
    }
    
    private function calculateFine($loan)
    {
        $tanggal_kembali = new \DateTime($loan->tanggal_kembali);
        $today = new \DateTime();
        
        if ($today > $tanggal_kembali) {
            $interval = $today->diff($tanggal_kembali);
            $days_late = $interval->days;
            return $days_late * 5000; // Denda Rp 5.000/hari
        }
        
        return 0;
    }
}