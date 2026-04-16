<?php
namespace App\Models;

use CodeIgniter\Model;

class Log_model extends Model
{
    protected $db;
    protected $table = 'log_aktivitas';
    protected $primaryKey = 'id_log';
    protected $allowedFields = ['id_user', 'aktivitas', 'waktu'];
    public $pager;
    
    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }
    
    /**
     * PERBAIKAN UTAMA: Method untuk mengambil data log dengan filter
     */
    public function getLogs($search = null, $dateFrom = null, $dateTo = null, $userId = null, $activityType = null, $perPage = 15, $page = 1)
    {
        try {
            log_message('debug', '=== MODEL getLogs CALLED ===');
            log_message('debug', 'search: ' . ($search ?? 'NULL'));
            log_message('debug', 'dateFrom: ' . ($dateFrom ?? 'NULL'));
            log_message('debug', 'dateTo: ' . ($dateTo ?? 'NULL'));
            log_message('debug', 'userId: ' . ($userId ?? 'NULL'));
            log_message('debug', 'activityType: ' . ($activityType ?? 'NULL'));
            
            // BUILDER untuk data utama
            $dataBuilder = $this->db->table('log_aktivitas la')
                ->select('la.*, u.nama, u.username, r.nama_role')
                ->join('users u', 'u.id_user = la.id_user', 'left')
                ->join('roles r', 'r.id_role = u.id_role', 'left')
                ->orderBy('la.waktu', 'DESC');
            
            // Terapkan filter
            $this->applyFilters($dataBuilder, $search, $dateFrom, $dateTo, $userId, $activityType);
            
            // BUILDER TERPISAH untuk count - PERBAIKAN PENTING
            $countBuilder = $this->db->table('log_aktivitas la')
                ->select('COUNT(la.id_log) as total', false)
                ->join('users u', 'u.id_user = la.id_user', 'left')
                ->join('roles r', 'r.id_role = u.id_role', 'left');
            
            // Terapkan filter yang sama ke builder count
            $this->applyFilters($countBuilder, $search, $dateFrom, $dateTo, $userId, $activityType);
            
            // Eksekusi count
            $countResult = $countBuilder->get()->getRow();
            $total = $countResult ? (int)$countResult->total : 0;
            
            log_message('debug', 'Total results after filter: ' . $total);
            
            // Apply pagination ke builder data
            $offset = ($page - 1) * $perPage;
            $dataBuilder->limit($perPage, $offset);
            
            // Execute query data
            $result = $dataBuilder->get()->getResult();
            
            log_message('debug', 'Query result count: ' . count($result));
            
            // Log SQL query untuk debugging
            $lastQuery = $this->db->getLastQuery();
            log_message('debug', 'SQL Query: ' . $lastQuery);
            
            // Initialize pagination
            $pager = service('pager');
            $this->pager = $pager->makeLinks($page, $perPage, $total, 'default');
            
            return $result;
            
        } catch (\Exception $e) {
            log_message('error', 'Error in getLogs: ' . $e->getMessage());
            log_message('error', 'Error trace: ' . $e->getTraceAsString());
            return [];
        }
    }
    
    /**
     * PERBAIKAN UTAMA: Method untuk menerapkan filter ke query
     */
    private function applyFilters($builder, $search, $dateFrom, $dateTo, $userId, $activityType = null)
    {
        // Debug filter values
        log_message('debug', '=== APPLYING FILTERS ===');
        log_message('debug', 'search: ' . ($search ?? 'NULL'));
        log_message('debug', 'dateFrom: ' . ($dateFrom ?? 'NULL'));
        log_message('debug', 'dateTo: ' . ($dateTo ?? 'NULL'));
        log_message('debug', 'userId: ' . ($userId ?? 'NULL'));
        log_message('debug', 'activityType: ' . ($activityType ?? 'NULL'));
        
        // Filter pencarian
        if (!empty($search) && $search !== 'null' && $search !== 'all') {
            log_message('debug', 'Applying search filter: ' . $search);
            $builder->groupStart()
                ->like('u.nama', $search, 'both')
                ->orLike('u.username', $search, 'both')
                ->orLike('la.aktivitas', $search, 'both')
                ->orLike('r.nama_role', $search, 'both')
                ->groupEnd();
        }
        
        // PERBAIKAN UTAMA: Filter tanggal dari dengan timestamp
        if (!empty($dateFrom) && $dateFrom !== 'null' && $dateFrom !== 'all') {
            log_message('debug', 'Applying dateFrom filter: ' . $dateFrom);
            
            // Cek apakah format sudah lengkap timestamp
            if (preg_match('/^\d{4}-\d{2}-\d{2}\s\d{2}:\d{2}:\d{2}$/', $dateFrom)) {
                // Format lengkap: YYYY-MM-DD HH:MM:SS
                $builder->where('la.waktu >=', $dateFrom);
            } else if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
                // Format hanya tanggal: YYYY-MM-DD
                $builder->where('DATE(la.waktu) >=', $dateFrom);
            }
        }
        
        // PERBAIKAN UTAMA: Filter tanggal sampai dengan timestamp
        if (!empty($dateTo) && $dateTo !== 'null' && $dateTo !== 'all') {
            log_message('debug', 'Applying dateTo filter: ' . $dateTo);
            
            if (preg_match('/^\d{4}-\d{2}-\d{2}\s\d{2}:\d{2}:\d{2}$/', $dateTo)) {
                $builder->where('la.waktu <=', $dateTo);
            } else if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
                $builder->where('DATE(la.waktu) <=', $dateTo);
            }
        }
        
        // Filter user
        if (!empty($userId) && $userId !== 'null' && $userId !== 'all') {
            log_message('debug', 'Applying userId filter: ' . $userId);
            if (is_numeric($userId)) {
                $builder->where('la.id_user', (int)$userId);
            }
        }
        
        // PERBAIKAN UTAMA: Filter tipe aktivitas dengan keyword mapping
        if (!empty($activityType) && $activityType !== 'null' && $activityType !== 'all') {
            log_message('debug', 'Applying activityType filter: ' . $activityType);
            $activityType = strtolower(trim($activityType));
            
            // Mapping keyword yang lebih spesifik
            $keywordMap = [
                'pinjam' => ['pinjam', 'meminjam', 'peminjaman', 'loan', 'borrow'],
                'kembali' => ['kembali', 'pengembalian', 'return', 'dikembalikan'],
                'tambah' => ['tambah', 'buat', 'create', 'insert', 'menambah', 'membuat'],
                'hapus' => ['hapus', 'delete', 'remove', 'menghapus'],
                'ubah' => ['ubah', 'edit', 'update', 'modify', 'mengubah'],
                'login' => ['login', 'sign in', 'masuk', 'log in', 'logged in']
            ];
            
            if (isset($keywordMap[$activityType])) {
                $builder->groupStart();
                foreach ($keywordMap[$activityType] as $keyword) {
                    $builder->orLike('la.aktivitas', $keyword, 'both');
                }
                $builder->groupEnd();
            } else {
                // Jika tipe tidak dikenal, cari langsung
                $builder->like('la.aktivitas', $activityType, 'both');
            }
        }
        
        // Debug query yang dihasilkan
        $query = $builder->getCompiledSelect(false);
        log_message('debug', 'Generated SQL Query: ' . $query);
        
        return $builder;
    }
    
    /**
     * Method untuk mengambil semua log tanpa pagination (untuk export)
     */
    public function getAllLogs($search = null, $dateFrom = null, $dateTo = null, $userId = null, $activityType = null)
    {
        try {
            $builder = $this->db->table('log_aktivitas la')
                ->select('la.*, u.nama, u.username, r.nama_role')
                ->join('users u', 'u.id_user = la.id_user', 'left')
                ->join('roles r', 'r.id_role = u.id_role', 'left')
                ->orderBy('la.waktu', 'DESC');
            
            $this->applyFilters($builder, $search, $dateFrom, $dateTo, $userId, $activityType);
            
            return $builder->get()->getResult();
        } catch (\Exception $e) {
            log_message('error', 'Error in getAllLogs: ' . $e->getMessage());
            return [];
        }
    }
    
    /**
     * PERBAIKAN: Method untuk count log dengan filter
     */
    public function countLogs($search = null, $dateFrom = null, $dateTo = null, $userId = null, $activityType = null)
    {
        try {
            $builder = $this->db->table('log_aktivitas la')
                ->select('COUNT(la.id_log) as total', false)
                ->join('users u', 'u.id_user = la.id_user', 'left')
                ->join('roles r', 'r.id_role = u.id_role', 'left');
            
            $this->applyFilters($builder, $search, $dateFrom, $dateTo, $userId, $activityType);
            
            $result = $builder->get()->getRow();
            return $result ? (int)$result->total : 0;
        } catch (\Exception $e) {
            log_message('error', 'Error in countLogs: ' . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Method untuk mengambil user untuk filter dropdown
     */
    public function getUsersForFilter()
    {
        try {
            return $this->db->table('users u')
                ->select('u.id_user, u.nama, u.username, r.nama_role')
                ->join('roles r', 'r.id_role = u.id_role', 'left')
                ->where('u.status', 'aktif')
                ->orderBy('u.nama', 'ASC')
                ->get()
                ->getResult();
        } catch (\Exception $e) {
            log_message('error', 'Error in getUsersForFilter: ' . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Method untuk menghitung log hari ini
     */
    public function getTodayLogsCount()
    {
        try {
            $today = date('Y-m-d');
            return $this->db->table('log_aktivitas')
                ->where('DATE(waktu)', $today)
                ->countAllResults();
        } catch (\Exception $e) {
            log_message('error', 'Error in getTodayLogsCount: ' . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Method untuk mendapatkan statistik aktivitas
     */
    public function getActivityStats($dateFrom = null, $dateTo = null, $userId = null)
    {
        try {
            // Buat builder dasar
            $baseBuilder = $this->db->table('log_aktivitas la')
                ->join('users u', 'u.id_user = la.id_user', 'left');
            
            // Terapkan filter yang sama
            if (!empty($dateFrom) && $dateFrom !== 'null') {
                if (preg_match('/^\d{4}-\d{2}-\d{2}\s\d{2}:\d{2}:\d{2}$/', $dateFrom)) {
                    $baseBuilder->where('la.waktu >=', $dateFrom);
                } else if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
                    $baseBuilder->where('DATE(la.waktu) >=', $dateFrom);
                }
            }
            
            if (!empty($dateTo) && $dateTo !== 'null') {
                if (preg_match('/^\d{4}-\d{2}-\d{2}\s\d{2}:\d{2}:\d{2}$/', $dateTo)) {
                    $baseBuilder->where('la.waktu <=', $dateTo);
                } else if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
                    $baseBuilder->where('DATE(la.waktu) <=', $dateTo);
                }
            }
            
            if (!empty($userId) && $userId !== 'null' && $userId !== 'all') {
                if (is_numeric($userId)) {
                    $baseBuilder->where('la.id_user', (int)$userId);
                }
            }
            
            // Clone builder untuk total
            $totalBuilder = clone $baseBuilder;
            $total = $totalBuilder->countAllResults();
            
            // Inisialisasi statistik
            $stats = [
                'total' => $total,
                'pinjam' => 0,
                'kembali' => 0,
                'tambah' => 0,
                'hapus' => 0,
                'ubah' => 0,
                'login' => 0,
                'lainnya' => 0
            ];
            
            // Keyword mapping untuk statistik
            $keywordStats = [
                'pinjam' => ['pinjam', 'meminjam', 'peminjaman'],
                'kembali' => ['kembali', 'pengembalian', 'dikembalikan'],
                'tambah' => ['tambah', 'buat', 'create', 'menambah', 'membuat'],
                'hapus' => ['hapus', 'delete', 'menghapus'],
                'ubah' => ['ubah', 'edit', 'update', 'mengubah'],
                'login' => ['login', 'masuk', 'logged']
            ];
            
            // Hitung per tipe
            foreach ($keywordStats as $type => $keywords) {
                $typeBuilder = $this->db->table('log_aktivitas la')
                    ->join('users u', 'u.id_user = la.id_user', 'left');
                
                // Terapkan filter yang sama
                if (!empty($dateFrom) && $dateFrom !== 'null') {
                    if (preg_match('/^\d{4}-\d{2}-\d{2}\s\d{2}:\d{2}:\d{2}$/', $dateFrom)) {
                        $typeBuilder->where('la.waktu >=', $dateFrom);
                    } else if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
                        $typeBuilder->where('DATE(la.waktu) >=', $dateFrom);
                    }
                }
                
                if (!empty($dateTo) && $dateTo !== 'null') {
                    if (preg_match('/^\d{4}-\d{2}-\d{2}\s\d{2}:\d{2}:\d{2}$/', $dateTo)) {
                        $typeBuilder->where('la.waktu <=', $dateTo);
                    } else if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
                        $typeBuilder->where('DATE(la.waktu) <=', $dateTo);
                    }
                }
                
                if (!empty($userId) && $userId !== 'null' && $userId !== 'all') {
                    if (is_numeric($userId)) {
                        $typeBuilder->where('la.id_user', (int)$userId);
                    }
                }
                
                // Terapkan keyword filter
                $typeBuilder->groupStart();
                foreach ($keywords as $keyword) {
                    $typeBuilder->orLike('la.aktivitas', $keyword, 'both');
                }
                $typeBuilder->groupEnd();
                
                $stats[$type] = $typeBuilder->countAllResults();
            }
            
            // Hitung lainnya
            $sumTypes = $stats['pinjam'] + $stats['kembali'] + $stats['tambah'] + 
                       $stats['hapus'] + $stats['ubah'] + $stats['login'];
            $stats['lainnya'] = max(0, $total - $sumTypes);
            
            return $stats;
            
        } catch (\Exception $e) {
            log_message('error', 'Error in getActivityStats: ' . $e->getMessage());
            return [
                'total' => 0,
                'pinjam' => 0,
                'kembali' => 0,
                'tambah' => 0,
                'hapus' => 0,
                'ubah' => 0,
                'login' => 0,
                'lainnya' => 0
            ];
        }
    }
    
    /**
     * Method untuk menghapus semua log
     */
    public function clearLogs()
    {
        try {
            return $this->db->table($this->table)->truncate();
        } catch (\Exception $e) {
            log_message('error', 'Error in clearLogs: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Method untuk menambahkan log baru
     */
    public function addLog($userId, $activity)
    {
        try {
            $data = [
                'id_user' => $userId,
                'aktivitas' => $activity,
                'waktu' => date('Y-m-d H:i:s')
            ];
            
            return $this->db->table('log_aktivitas')->insert($data);
        } catch (\Exception $e) {
            log_message('error', 'Error in addLog: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * PERBAIKAN: Method untuk debugging query (development only)
     */
    public function debugQuery($search = null, $dateFrom = null, $dateTo = null, $userId = null, $activityType = null)
    {
        $builder = $this->db->table('log_aktivitas la')
            ->select('la.*, u.nama, u.username, r.nama_role')
            ->join('users u', 'u.id_user = la.id_user', 'left')
            ->join('roles r', 'r.id_role = u.id_role', 'left');
        
        $this->applyFilters($builder, $search, $dateFrom, $dateTo, $userId, $activityType);
        
        return $builder->get()->getResult();
    }
    
    /**
     * PERBAIKAN TAMBAHAN: Method untuk DataTables server-side processing
     */
    public function getLogsForDataTables($start, $length, $searchValue, $orderColumn, $orderDir, 
                                         $dateFrom = null, $dateTo = null, $userId = null, $activityType = null)
    {
        // Mapping kolom untuk sorting
        $columnMap = [
            0 => 'la.id_log',
            1 => 'u.nama',
            2 => 'la.aktivitas',
            3 => 'la.waktu'
        ];
        
        $orderColumnName = $columnMap[$orderColumn] ?? 'la.waktu';
        
        $builder = $this->db->table('log_aktivitas la')
            ->select('la.*, u.nama, u.username, r.nama_role')
            ->join('users u', 'u.id_user = la.id_user', 'left')
            ->join('roles r', 'r.id_role = u.id_role', 'left');
        
        // Filter utama (date, user, activity type)
        $this->applyFilters($builder, null, $dateFrom, $dateTo, $userId, $activityType);
        
        // Filter pencarian dari DataTables
        if (!empty($searchValue)) {
            $builder->groupStart()
                ->like('u.nama', $searchValue, 'both')
                ->orLike('u.username', $searchValue, 'both')
                ->orLike('la.aktivitas', $searchValue, 'both')
                ->orLike('r.nama_role', $searchValue, 'both')
                ->groupEnd();
        }
        
        // Hitung total filtered
        $filteredQuery = $this->db->table('log_aktivitas la')
            ->select('COUNT(la.id_log) as total', false)
            ->join('users u', 'u.id_user = la.id_user', 'left')
            ->join('roles r', 'r.id_role = u.id_role', 'left');
        
        $this->applyFilters($filteredQuery, null, $dateFrom, $dateTo, $userId, $activityType);
        
        if (!empty($searchValue)) {
            $filteredQuery->groupStart()
                ->like('u.nama', $searchValue, 'both')
                ->orLike('u.username', $searchValue, 'both')
                ->orLike('la.aktivitas', $searchValue, 'both')
                ->orLike('r.nama_role', $searchValue, 'both')
                ->groupEnd();
        }
        
        $filteredResult = $filteredQuery->get()->getRow();
        $filteredTotal = $filteredResult ? (int)$filteredResult->total : 0;
        
        // Apply sorting
        $builder->orderBy($orderColumnName, $orderDir);
        
        // Apply pagination
        $builder->limit($length, $start);
        
        // Eksekusi query
        $data = $builder->get()->getResult();
        
        // Hitung total tanpa filter
        $totalBuilder = $this->db->table('log_aktivitas la')
            ->select('COUNT(la.id_log) as total', false)
            ->join('users u', 'u.id_user = la.id_user', 'left')
            ->join('roles r', 'r.id_role = u.id_role', 'left');
        
        $this->applyFilters($totalBuilder, null, $dateFrom, $dateTo, $userId, $activityType);
        $totalResult = $totalBuilder->get()->getRow();
        $totalRecords = $totalResult ? (int)$totalResult->total : 0;
        
        return [
            'data' => $data,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredTotal
        ];
    }
}