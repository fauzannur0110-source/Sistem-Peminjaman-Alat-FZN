<?php
namespace App\Models;

use CodeIgniter\Model;

class LogAktivitas_model extends Model
{
    protected $db;
    protected $table = 'log_aktivitas';
    protected $primaryKey = 'id_log';
    protected $allowedFields = ['id_user', 'aktivitas', 'waktu'];
    protected $useTimestamps = false;
    
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }
    
    public function getLogsWithFilters($search = null, $date_from = null, $date_to = null, $user_id = null)
    {
        $builder = $this->db->table('log_aktivitas la')
            ->select('la.*, u.nama, u.username, r.nama_role')
            ->join('users u', 'u.id_user = la.id_user')
            ->join('roles r', 'r.id_role = u.id_role')
            ->orderBy('la.waktu', 'DESC');
        
        // Apply filters
        if (!empty($search)) {
            $builder->groupStart()
                ->like('la.aktivitas', $search)
                ->orLike('u.nama', $search)
                ->orLike('u.username', $search)
                ->groupEnd();
        }
        
        if (!empty($date_from)) {
            $builder->where('DATE(la.waktu) >=', $date_from);
        }
        
        if (!empty($date_to)) {
            $builder->where('DATE(la.waktu) <=', $date_to);
        }
        
        if (!empty($user_id) && $user_id != 'all') {
            $builder->where('la.id_user', $user_id);
        }
        
        return $builder->get()->getResult();
    }
    
    public function getUsersForFilter()
    {
        return $this->db->table('users u')
            ->select('u.id_user, u.nama, r.nama_role')
            ->join('roles r', 'r.id_role = u.id_role')
            ->orderBy('u.nama', 'ASC')
            ->get()
            ->getResult();
    }
    
    public function clearOldLogs($days = 30)
    {
        $dateLimit = date('Y-m-d H:i:s', strtotime("-$days days"));
        
        return $this->db->table('log_aktivitas')
            ->where('waktu <', $dateLimit)
            ->delete();
    }
    
    /**
     * Count logs older than specified date
     */
    public function countLogsOlderThan($dateLimit)
    {
        return $this->db->table('log_aktivitas')
            ->where('waktu <', $dateLimit)
            ->countAllResults();
    }
    
    public function logActivity($user_id, $activity)
    {
        $data = [
            'id_user' => $user_id,
            'aktivitas' => $activity,
            'waktu' => date('Y-m-d H:i:s')
        ];
        
        return $this->db->table('log_aktivitas')->insert($data);
    }
    
    public function getActivitySummary($days = 7)
    {
        $dateLimit = date('Y-m-d', strtotime("-$days days"));
        
        return $this->db->table('log_aktivitas la')
            ->select("DATE(la.waktu) as tanggal, COUNT(*) as jumlah, 
                     COUNT(DISTINCT la.id_user) as user_count,
                     GROUP_CONCAT(DISTINCT u.nama SEPARATOR ', ') as users")
            ->join('users u', 'u.id_user = la.id_user')
            ->where('DATE(la.waktu) >=', $dateLimit)
            ->groupBy('DATE(la.waktu)')
            ->orderBy('tanggal', 'ASC')
            ->get()
            ->getResult();
    }
    
    public function getTopActivities($limit = 10)
    {
        return $this->db->table('log_aktivitas la')
            ->select('la.aktivitas, COUNT(*) as jumlah, 
                     GROUP_CONCAT(DISTINCT u.nama SEPARATOR ", ") as users')
            ->join('users u', 'u.id_user = la.id_user')
            ->groupBy('la.aktivitas')
            ->orderBy('jumlah', 'DESC')
            ->limit($limit)
            ->get()
            ->getResult();
    }
    
    public function getUserActivityStats($user_id = null)
    {
        $builder = $this->db->table('log_aktivitas la')
            ->select('u.id_user, u.nama, u.username, r.nama_role, COUNT(la.id_log) as total_aktivitas,
                     MAX(la.waktu) as terakhir_aktif')
            ->join('users u', 'u.id_user = la.id_user')
            ->join('roles r', 'r.id_role = u.id_role')
            ->groupBy('u.id_user');
        
        if ($user_id) {
            $builder->where('u.id_user', $user_id);
        }
        
        return $builder->get()->getResult();
    }
}