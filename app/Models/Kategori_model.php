<?php
namespace App\Models;

use CodeIgniter\Model;

class Kategori_model extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'id_kategori';
    protected $allowedFields = ['nama_kategori'];
    
    public function getAllWithStats()
    {
        $db = \Config\Database::connect();
        
        $builder = $db->table($this->table);
        $builder->select('kategori.*, COUNT(alat.id_alat) as jumlah_alat');
        $builder->join('alat', 'alat.id_kategori = kategori.id_kategori', 'left');
        $builder->groupBy('kategori.id_kategori');
        $builder->orderBy('kategori.nama_kategori', 'ASC');
        
        return $builder->get()->getResultArray();
    }
    
    public function getCategoriesForSelect()
    {
        return $this->orderBy('nama_kategori', 'ASC')->findAll();
    }
    
    public function getCategoriesWithToolsCount()
    {
        return $this->select('kategori.*, COUNT(alat.id_alat) as tool_count')
                   ->join('alat', 'alat.id_kategori = kategori.id_kategori AND alat.stok > 0', 'left')
                   ->groupBy('kategori.id_kategori')
                   ->orderBy('kategori.nama_kategori', 'ASC')
                   ->findAll();
    }
}