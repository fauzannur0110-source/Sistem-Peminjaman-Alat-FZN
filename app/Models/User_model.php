<?php
namespace App\Models;

use CodeIgniter\Model;

class User_model extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';
    // Pada User_model.php ubah bagian ini:
    protected $allowedFields = [
        'id_role', 'nama', 'username', 'password', 'nisn', 'kelas', 
        'foto_profil', 'no_hp', 'alamat', 'status', 'email' // <-- tambahkan email
    ];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    public function getAllUsers()
    {
        return $this->select('users.*, roles.nama_role')
                    ->join('roles', 'roles.id_role = users.id_role')
                    ->orderBy('users.created_at', 'DESC')
                    ->findAll();
    }
    
    public function getUsersByRole($roleId)
    {
        return $this->where('id_role', $roleId)
                    ->where('status', 'aktif')
                    ->findAll();
    }
    
    public function getUserWithRole($userId)
    {
        return $this->select('users.*, roles.nama_role')
                    ->join('roles', 'roles.id_role = users.id_role')
                    ->where('users.id_user', $userId)
                    ->first();
    }
    
    public function toggleStatus($userId)
    {
        $user = $this->find($userId);
        if ($user) {
            $newStatus = $user['status'] == 'aktif' ? 'nonaktif' : 'aktif';
            return $this->update($userId, ['status' => $newStatus]);
        }
        return false;
    }
    
}