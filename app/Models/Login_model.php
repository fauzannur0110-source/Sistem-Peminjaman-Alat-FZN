<?php
namespace App\Models;

use CodeIgniter\Model;

class Login_model extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';
    protected $allowedFields = ['username', 'password', 'id_role', 'status'];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function cekLogin($username, $password)
    {
        $query = $this->db->table($this->table)
            ->select('users.*, roles.nama_role')
            ->join('roles', 'roles.id_role = users.id_role')
            ->where('users.username', $username)
            ->where('users.status', 'aktif')
            ->get();
        
        $user = $query->getRow();
        
        if ($user) {
            // Verifikasi password
            if (password_verify($password, $user->password)) {
                return $user;
            }
        }
        return false;
    }
    
    public function getUserRole($user_id)
    {
        $query = $this->db->table($this->table)
            ->select('roles.nama_role')
            ->join('roles', 'roles.id_role = users.id_role')
            ->where('users.id_user', $user_id)
            ->get();
        
        return $query->getRow();
    }
    
    public function logActivity($user_id, $activity)
    {
        return $this->db->table('log_aktivitas')
            ->insert([
                'id_user' => $user_id,
                'aktivitas' => $activity,
                'waktu' => date('Y-m-d H:i:s')
            ]);
    }
    
    // Validasi hak akses
    public function checkAccess($user_id, $required_role_id)
    {
        $query = $this->db->table($this->table)
            ->select('id_role')
            ->where('id_user', $user_id)
            ->where('status', 'aktif')
            ->get();
        
        $user = $query->getRow();
        return ($user && $user->id_role == $required_role_id);
    }
}