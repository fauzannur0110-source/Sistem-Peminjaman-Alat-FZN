<?php
namespace App\Models;

use CodeIgniter\Model;

class ResetPasswordModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';
    protected $allowedFields = ['reset_token', 'reset_token_expiry', 'password'];
    
    protected $useTimestamps = false;
    
    /**
     * Generate reset token untuk user
     */
    public function generateResetToken($email)
    {
        $user = $this->where('email', $email)->first();
        
        if (!$user) {
            return false;
        }
        
        // Generate token unik
        $token = bin2hex(random_bytes(32));
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour')); // Token berlaku 1 jam
        
        // Update token
        $updated = $this->update($user['id_user'], [
            'reset_token' => $token,
            'reset_token_expiry' => $expiry
        ]);
        
        if (!$updated) {
            return false;
        }
        
        return [
            'user' => $user,
            'token' => $token
        ];
    }
    
    /**
     * Verifikasi token reset password
     */
    public function verifyResetToken($token)
    {
        return $this->where('reset_token', $token)
                    ->where('reset_token_expiry >', date('Y-m-d H:i:s'))
                    ->first();
    }
    
    /**
     * Cek apakah password baru sama dengan password lama
     */
    public function isPasswordSame($token, $newPassword)
    {
        $user = $this->where('reset_token', $token)->first();
        
        if (!$user) {
            return false;
        }
        
        // Verifikasi password lama dengan password baru
        if (password_verify($newPassword, $user['password'])) {
            return true; // Password sama dengan yang lama
        }
        
        return false; // Password berbeda
    }
    
    /**
     * Reset password
     */
    public function resetPassword($token, $newPassword)
    {
        $user = $this->where('reset_token', $token)->first();
        
        if (!$user) {
            return false;
        }
        
        // Cek apakah password baru sama dengan password lama
        if (password_verify($newPassword, $user['password'])) {
            return 'same_as_old'; // Password sama dengan yang lama
        }
        
        // Hash password baru
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        // Update password dan hapus token
        $result = $this->update($user['id_user'], [
            'password' => $hashedPassword,
            'reset_token' => null,
            'reset_token_expiry' => null
        ]);
        
        if (!$result) {
            log_message('error', 'Gagal update password untuk user ID: ' . $user['id_user']);
            return false;
        }
        
        // Verifikasi apakah password benar-benar tersimpan
        $updatedUser = $this->find($user['id_user']);
        if (password_verify($newPassword, $updatedUser['password'])) {
            return $user['id_user'];
        }
        
        return false;
    }
    
    /**
     * Hapus token expired
     */
    public function cleanupExpiredTokens()
    {
        return $this->where('reset_token_expiry <', date('Y-m-d H:i:s'))
                    ->set(['reset_token' => null, 'reset_token_expiry' => null])
                    ->update();
    }
}