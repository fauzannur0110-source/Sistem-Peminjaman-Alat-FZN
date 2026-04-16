<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Login_model;

class Login extends BaseController
{
    protected $model;
    
    public function __construct()
    {
        $this->model = new Login_model();
    }
    
    public function index()
    {
        // Jika sudah login, redirect ke halaman sesuai role
        if (session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/home'));
        }
        if (session()->get('petugas_logged_in')) {
            return redirect()->to(base_url('petugas/home'));
        }
        if (session()->get('peminjam_logged_in')) {
            return redirect()->to(base_url('peminjam/dashboard'));
        }
        
        return view('login_view');
    }
    
    public function process()
{
    $username = $this->request->getPost('username');
    $password = $this->request->getPost('password');
    
    $user = $this->model->cekLogin($username, $password);
     
    if ($user) {
        // Clear semua session sebelumnya
        session()->remove([
            'admin_logged_in', 'petugas_logged_in', 'peminjam_logged_in',
            'admin_id', 'petugas_id', 'id_user', 'peminjam_id_user' // Clear semua ID
        ]);
        
        // Set session berdasarkan role
        switch($user->id_role) {
            case 1: // Admin
                $sessionData = [
                    'admin_id'          => $user->id_user,
                    'admin_name'        => $user->nama,
                    'admin_username'    => $user->username,
                    'admin_role_id'     => $user->id_role,
                    'admin_role_name'   => $user->nama_role,
                    'admin_logged_in'   => true
                ];
                session()->set($sessionData);
                $redirectUrl = 'admin/home';
                break;
                
            case 2: // Petugas
                $sessionData = [
                    'petugas_id'          => $user->id_user,
                    'petugas_name'        => $user->nama,
                    'petugas_username'    => $user->username,
                    'petugas_role_id'     => $user->id_role,
                    'petugas_role_name'   => $user->nama_role,
                    'petugas_logged_in'   => true
                ];
                session()->set($sessionData);
                $redirectUrl = 'petugas/home';
                break;
                
            case 3: // Peminjam - REVISI DI SINI
                $sessionData = [
                    'peminjam_id_user'  => $user->id_user,     // Ubah dari 'id_user'
                    'peminjam_nama'     => $user->nama,        // Ubah dari 'nama'
                    'peminjam_username' => $user->username,
                    'peminjam_role_id'  => $user->id_role,     // Ubah dari 'role_id'
                    'peminjam_role_name'=> $user->nama_role,
                    'peminjam_logged_in'=> true
                ];
                session()->set($sessionData);
                $redirectUrl = 'peminjam/dashboard';
                break;
                
            default:
                return redirect()->back()->with('error', 'Role tidak dikenali!');
        }
        
        // Log aktivitas login
        $this->model->logActivity($user->id_user, 'Login ke sistem');
        
        // Redirect ke dashboard sesuai role
        return redirect()->to(base_url($redirectUrl))->with('success', 'Login berhasil!');
    } else {
        return redirect()->back()->with('error', 'Username atau password salah!');
    }
}
    
    public function logout()
    {
        // Log aktivitas logout
        $user_id = session()->get('admin_id') ?? session()->get('petugas_id') ?? session()->get('id_user');
        if ($user_id) {
            $this->model->logActivity($user_id, 'Logout dari sistem');
        }
        
        session()->destroy();
        return redirect()->to(base_url('login'))->with('success', 'Logout berhasil!');
    }
}