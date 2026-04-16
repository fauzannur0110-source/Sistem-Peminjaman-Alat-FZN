<?php

namespace App\Models\Peminjam;

use CodeIgniter\Model;

class Profile_model extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // Get user data by ID
    public function getUserData($userId)
    {
        $builder = $this->db->table('users u');
        $builder->select('u.*, r.nama_role')
                ->join('roles r', 'u.id_role = r.id_role')
                ->where('u.id_user', $userId);
        return $builder->get()->getRowArray();
    }

    // Update user profile
    public function updateProfile($userId, $data)
    {
        $builder = $this->db->table('users');
        $builder->where('id_user', $userId);
        return $builder->update($data);
    }

    // Check if username exists (excluding current user)
    public function checkUsername($username, $excludeId = null)
    {
        $builder = $this->db->table('users');
        $builder->where('username', $username);
        if ($excludeId) {
            $builder->where('id_user !=', $excludeId);
        }
        return $builder->countAllResults() > 0;
    }

    // Check if NISN exists (excluding current user)
    public function checkNisn($nisn, $excludeId = null)
    {
        $builder = $this->db->table('users');
        $builder->where('nisn', $nisn);
        if ($excludeId) {
            $builder->where('id_user !=', $excludeId);
        }
        return $builder->countAllResults() > 0;
    }

    // Update password
    public function updatePassword($userId, $newPassword)
    {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $builder = $this->db->table('users');
        $builder->where('id_user', $userId);
        return $builder->update(['password' => $hashedPassword]);
    }

    // Verify current password
    public function verifyPassword($userId, $password)
    {
        $builder = $this->db->table('users');
        $builder->select('password')
                ->where('id_user', $userId);
        $user = $builder->get()->getRowArray();
        
        if (!$user) return false;
        
        return password_verify($password, $user['password']);
    }

    // ========== TAMBAHKAN METHOD INI ==========
    // Get user's current password hash (untuk validasi tambahan)
    public function getPasswordHash($userId)
    {
        $builder = $this->db->table('users');
        $builder->select('password')
                ->where('id_user', $userId);
        $result = $builder->get()->getRowArray();
        return $result['password'] ?? null;
    }
    // =========================================

    // Update profile photo
    public function updatePhoto($userId, $photoPath)
    {
        $builder = $this->db->table('users');
        $builder->where('id_user', $userId);
        return $builder->update(['foto_profil' => $photoPath]);
    }

    // Get current photo
    public function getCurrentPhoto($userId)
    {
        $builder = $this->db->table('users');
        $builder->select('foto_profil')
                ->where('id_user', $userId);
        $result = $builder->get()->getRowArray();
        return $result['foto_profil'] ?? null;
    }

    // Delete photo
    public function deletePhoto($userId)
    {
        $builder = $this->db->table('users');
        $builder->where('id_user', $userId);
        return $builder->update(['foto_profil' => null]);
    }
}