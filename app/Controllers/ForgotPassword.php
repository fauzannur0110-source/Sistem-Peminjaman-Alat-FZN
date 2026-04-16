<?php
namespace App\Controllers;

use App\Models\ResetPasswordModel;

class ForgotPassword extends BaseController
{
    protected $resetModel;
    
    public function __construct()
    {
        $this->resetModel = new ResetPasswordModel();
    }
    
    /**
     * Halaman lupa password
     */
    public function index()
    {
        // Jika sudah login, redirect ke dashboard
        if (session()->get('admin_logged_in') || 
            session()->get('petugas_logged_in') || 
            session()->get('peminjam_logged_in')) {
            return redirect()->to(base_url());
        }
        
        return view('forgot_password_view');
    }
    
    /**
     * Proses request reset password
     */
    public function processRequest()
    {
        $email = $this->request->getPost('email');
        
        if (empty($email)) {
            return redirect()->back()->with('error', 'Email harus diisi!');
        }
        
        // Generate reset token
        $result = $this->resetModel->generateResetToken($email);
        
        if (!$result) {
            // Untuk keamanan, tetap tampilkan pesan sukses meskipun email tidak terdaftar
            return redirect()->back()->with('success', 'Jika email terdaftar, link reset password akan dikirim ke email Anda.');
        }
        
        // Kirim email reset password
        $emailSent = $this->sendResetEmail($result['user'], $result['token']);
        
        if ($emailSent) {
            return redirect()->back()->with('success', 'Link reset password telah dikirim ke email ' . $email);
        } else {
            return redirect()->back()->with('error', 'Gagal mengirim email. Silakan coba lagi nanti.');
        }
    }
    
    /**
     * Kirim email reset password
     */
    private function sendResetEmail($user, $token)
    {
        $email = \Config\Services::email();
        
        $resetLink = base_url('reset-password/' . $token);
        
        // Konfigurasi email (sesuaikan dengan setting server Anda)
        $email->setFrom('noreply@yourdomain.com', 'Sistem Peminjaman Alat');
        $email->setTo($user['email']);
        $email->setSubject('Reset Password - Sistem Peminjaman Alat');
        
        // Load view untuk template email
        $message = view('email/reset_password_template', [
            'nama' => $user['nama'],
            'resetLink' => $resetLink,
            'expiryHour' => 1
        ]);
        
        $email->setMessage($message);
        
        // Jika ingin menggunakan HTML
        $email->setMailType('html');
        
        // Kirim email
        if ($email->send()) {
            // Log aktivitas
            $this->logActivity($user['id_user'], 'Meminta reset password');
            return true;
        }
        
        // Log error
        log_message('error', 'Gagal mengirim email reset password: ' . $email->printDebugger(['headers']));
        return false;
    }
    
    /**
     * Halaman reset password dengan token
     */
    public function resetForm($token)
    {
        // Cek token valid
        $user = $this->resetModel->verifyResetToken($token);
        
        if (!$user) {
            return redirect()->to('forgot-password')
                           ->with('error', 'Token reset password tidak valid atau sudah kadaluarsa.');
        }
        
        return view('reset_password_view', ['token' => $token]);
    }
    
    /**
     * Proses reset password
     */
    public function processReset($token)
    {
        $password = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirm_password');
        
        // Validasi
        if (empty($password) || empty($confirmPassword)) {
            return redirect()->back()->with('error', 'Password harus diisi!');
        }
        
        if ($password !== $confirmPassword) {
            return redirect()->back()->with('error', 'Konfirmasi password tidak cocok!');
        }
        
        if (strlen($password) < 6) {
            return redirect()->back()->with('error', 'Password minimal 6 karakter!');
        }
        
        // Cek apakah password sama dengan yang lama SEBELUM reset
        if ($this->resetModel->isPasswordSame($token, $password)) {
            return redirect()->back()->with('error', 'Password baru tidak boleh sama dengan password lama! Silakan gunakan password yang berbeda.');
        }
        
        // Reset password
        $result = $this->resetModel->resetPassword($token, $password);
        
        if ($result === 'same_as_old') {
            return redirect()->back()->with('error', 'Password baru tidak boleh sama dengan password lama! Silakan gunakan password yang berbeda.');
        } elseif ($result) {
            // Log aktivitas
            $this->logActivity($result, 'Berhasil reset password');
            
            // Hapus semua session yang mungkin masih tersimpan
            session()->destroy();
            
            return redirect()->to('login')->with('success', 'Password berhasil direset. Silakan login dengan password baru Anda.');
        } else {
            return redirect()->back()->with('error', 'Gagal mereset password. Token tidak valid atau sudah kadaluarsa.');
        }
    }
    
    /**
     * Log aktivitas
     */
    private function logActivity($userId, $activity)
    {
        if ($userId) {
            // Gunakan db_connect() atau \Config\Database::connect()
            $db = \Config\Database::connect();
            $db->table('log_aktivitas')->insert([
                'id_user' => $userId,
                'aktivitas' => $activity,
                'waktu' => date('Y-m-d H:i:s')
            ]);
        }
    }
}