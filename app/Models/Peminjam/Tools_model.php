<?php

namespace App\Models\Peminjam;

use CodeIgniter\Model;

class Tools_model extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function getUserData($userId)
    {
        $builder = $this->db->table('users u');
        $builder->select('u.*, r.nama_role')
                ->join('roles r', 'u.id_role = r.id_role')
                ->where('u.id_user', $userId);
        return $builder->get()->getRowArray();
    }

    public function searchTools($keyword = null, $kategori = null, $sort = 'nama_asc', $limit = 12)
    {
        $builder = $this->db->table('alat a');
        $builder->select('a.*, k.nama_kategori, 
                         COALESCE((
                             SELECT SUM(dp.jumlah) 
                             FROM detail_peminjaman dp 
                             JOIN peminjaman p ON dp.id_peminjaman = p.id_peminjaman 
                             WHERE dp.id_alat = a.id_alat 
                             AND p.status IN ("disetujui", "dipinjam")
                         ), 0) as total_quantity_dipinjam')
                ->join('kategori k', 'a.id_kategori = k.id_kategori', 'left')
                ->where('a.stok >', 0);

        // Filter keyword
        if (!empty($keyword)) {
            $builder->groupStart()
                    ->like('a.nama_alat', $keyword)
                    ->orLike('k.nama_kategori', $keyword)
                    ->groupEnd();
        }

        // Filter kategori
        if (!empty($kategori) && $kategori != 'all') {
            $builder->where('a.id_kategori', $kategori);
        }

        // Sorting
        switch ($sort) {
            case 'nama_desc':
                $builder->orderBy('a.nama_alat', 'DESC');
                break;
            case 'kategori':
                $builder->orderBy('k.nama_kategori', 'ASC');
                break;
            case 'stok_desc':
                $builder->orderBy('a.stok', 'DESC');
                break;
            case 'stok_asc':
                $builder->orderBy('a.stok', 'ASC');
                break;
            default:
                $builder->orderBy('a.nama_alat', 'ASC');
                break;
        }

        // Limit
        if ($limit > 0) {
            $builder->limit($limit);
        }

        return $builder->get()->getResultArray();
    }

    public function countTools($keyword = null, $kategori = null)
    {
        $builder = $this->db->table('alat a');
        $builder->join('kategori k', 'a.id_kategori = k.id_kategori', 'left')
                ->where('a.stok >', 0);

        if (!empty($keyword)) {
            $builder->groupStart()
                    ->like('a.nama_alat', $keyword)
                    ->orLike('k.nama_kategori', $keyword)
                    ->groupEnd();
        }

        if (!empty($kategori) && $kategori != 'all') {
            $builder->where('a.id_kategori', $kategori);
        }

        return $builder->countAllResults();
    }

    public function getAllCategories()
    {
        $builder = $this->db->table('kategori');
        $builder->select('*')
                ->orderBy('nama_kategori', 'ASC');
        return $builder->get()->getResultArray();
    }

    public function getToolDetail($id)
    {
        $builder = $this->db->table('alat a');
        $builder->select('a.*, k.nama_kategori, 
                         COALESCE((
                             SELECT SUM(dp.jumlah) 
                             FROM detail_peminjaman dp 
                             JOIN peminjaman p ON dp.id_peminjaman = p.id_peminjaman 
                             WHERE dp.id_alat = a.id_alat 
                             AND p.status IN ("disetujui", "dipinjam")
                         ), 0) as total_quantity_dipinjam')
                ->join('kategori k', 'a.id_kategori = k.id_kategori', 'left')
                ->where('a.id_alat', $id);
        
        return $builder->get()->getRowArray();
    }

    public function getPopularTools($limit = 6)
    {
        $builder = $this->db->table('detail_peminjaman dp');
        $builder->select('a.id_alat, a.nama_alat, a.foto_alat, k.nama_kategori, a.stok,
                         SUM(dp.jumlah) as total_quantity_pinjam,
                         COALESCE((
                             SELECT SUM(dp2.jumlah) 
                             FROM detail_peminjaman dp2 
                             JOIN peminjaman p2 ON dp2.id_peminjaman = p2.id_peminjaman 
                             WHERE dp2.id_alat = a.id_alat 
                             AND p2.status IN ("disetujui", "dipinjam")
                         ), 0) as total_quantity_dipinjam')
                ->join('alat a', 'dp.id_alat = a.id_alat')
                ->join('kategori k', 'a.id_kategori = k.id_kategori')
                ->join('peminjaman p', 'dp.id_peminjaman = p.id_peminjaman')
                ->where('p.status', 'selesai')
                ->groupBy('dp.id_alat')
                ->orderBy('total_quantity_pinjam', 'DESC')
                ->limit($limit);
        
        return $builder->get()->getResultArray();
    }

    /**
     * Cek stok tersedia untuk suatu alat
     * Stok tersedia = stok - total_quantity_dipinjam
     */
    public function getAvailableStock($alatId)
    {
        $builder = $this->db->table('alat a');
        $builder->select('a.stok, 
                         COALESCE((
                             SELECT SUM(dp.jumlah) 
                             FROM detail_peminjaman dp 
                             JOIN peminjaman p ON dp.id_peminjaman = p.id_peminjaman 
                             WHERE dp.id_alat = a.id_alat 
                             AND p.status IN ("disetujui", "dipinjam")
                         ), 0) as total_dipinjam')
                ->where('a.id_alat', $alatId);
        
        $result = $builder->get()->getRowArray();
        
        if ($result) {
            return [
                'stok' => $result['stok'],
                'dipinjam' => $result['total_dipinjam'],
                'tersedia' => $result['stok'] - $result['total_dipinjam']
            ];
        }
        
        return ['stok' => 0, 'dipinjam' => 0, 'tersedia' => 0];
    }

    /**
 * Validasi durasi peminjaman berdasarkan harga alat
 * Maksimal 3 hari untuk semua alat
 */
public function validateLoanDuration($tanggalPinjam, $tanggalKembali, $cart)
{
    // Hitung durasi dalam hari
    $start = new \DateTime($tanggalPinjam);
    $end = new \DateTime($tanggalKembali);
    $diff = $start->diff($end);
    $duration = $diff->days;
    
    // Maksimal durasi = 3 hari untuk semua alat
    $maxDuration = 3;
    
    if ($duration > $maxDuration) {
        return [
            'valid' => false,
            'message' => 'Maksimal durasi peminjaman adalah ' . $maxDuration . ' hari',
            'max_allowed' => $maxDuration,
            'duration_requested' => $duration
        ];
    }
    
    return [
        'valid' => true,
        'duration' => $duration,
        'max_allowed' => $maxDuration,
        'message' => 'Durasi peminjaman valid (' . $duration . ' hari)'
    ];
}

/**
 * Get max loan duration for a specific tool
 */
public function getToolMaxLoanDuration($id)
{
    $tool = $this->getToolDetail($id);
    
    if (!$tool) {
        return ['max_days' => 3, 'message' => 'Alat tidak ditemukan'];
    }
    
    // Maksimal 3 hari untuk semua alat
    return [
        'max_days' => 3,
        'tool_name' => $tool['nama_alat'],
        'message' => 'Maksimal peminjaman 3 hari'
    ];
}

/**
 * Search tools with stock filter
 */
public function searchToolsWithStockFilter($keyword = null, $kategori = null, $sort = 'nama_asc', $limit = 12, $stock_status = 'all', $popularity = 'all')
{
    $builder = $this->db->table('alat a');
    $builder->select('a.*, k.nama_kategori, 
                     COALESCE((
                         SELECT SUM(dp.jumlah) 
                         FROM detail_peminjaman dp 
                         JOIN peminjaman p ON dp.id_peminjaman = p.id_peminjaman 
                         WHERE dp.id_alat = a.id_alat 
                         AND p.status IN ("disetujui", "dipinjam")
                     ), 0) as total_quantity_dipinjam,
                     COALESCE((
                         SELECT SUM(dp.jumlah) 
                         FROM detail_peminjaman dp 
                         JOIN peminjaman p ON dp.id_peminjaman = p.id_peminjaman 
                         WHERE dp.id_alat = a.id_alat 
                         AND p.status = "selesai"
                     ), 0) as total_pernah_dipinjam')
            ->join('kategori k', 'a.id_kategori = k.id_kategori', 'left');

    // Filter keyword
    if (!empty($keyword)) {
        $builder->groupStart()
                ->like('a.nama_alat', $keyword)
                ->orLike('k.nama_kategori', $keyword)
                ->groupEnd();
    }

    // Filter kategori
    if (!empty($kategori) && $kategori != 'all') {
        $builder->where('a.id_kategori', $kategori);
    }
    
    // Filter stock status (menggunakan subquery untuk stok tersedia)
    if ($stock_status != 'all') {
        $availableStockSubquery = "(a.stok - COALESCE((
            SELECT SUM(dp.jumlah) 
            FROM detail_peminjaman dp 
            JOIN peminjaman p ON dp.id_peminjaman = p.id_peminjaman 
            WHERE dp.id_alat = a.id_alat 
            AND p.status IN ('disetujui', 'dipinjam')
        ), 0))";
        
        if ($stock_status == 'available') {
            $builder->having("$availableStockSubquery > 0");
        } elseif ($stock_status == 'limited') {
            $builder->having("$availableStockSubquery BETWEEN 1 AND 3");
        } elseif ($stock_status == 'out') {
            $builder->having("$availableStockSubquery = 0");
        }
    }

    // Sorting
    switch ($sort) {
        case 'nama_desc':
            $builder->orderBy('a.nama_alat', 'DESC');
            break;
        case 'kategori':
            $builder->orderBy('k.nama_kategori', 'ASC');
            break;
        case 'stok_desc':
            $builder->orderBy('a.stok', 'DESC');
            break;
        case 'stok_asc':
            $builder->orderBy('a.stok', 'ASC');
            break;
        case 'popular':
            $builder->orderBy('total_pernah_dipinjam', 'DESC');
            break;
        case 'least_popular':
            $builder->orderBy('total_pernah_dipinjam', 'ASC');
            break;
        default:
            $builder->orderBy('a.nama_alat', 'ASC');
            break;
    }
    
    // Filter popularity
    if ($popularity == 'popular') {
        $builder->orderBy('total_pernah_dipinjam', 'DESC');
        $builder->having('total_pernah_dipinjam > 0');
    } elseif ($popularity == 'least') {
        $builder->orderBy('total_pernah_dipinjam', 'ASC');
    }

    // Limit
    if ($limit > 0) {
        $builder->limit($limit);
    }

    return $builder->get()->getResultArray();
}
}