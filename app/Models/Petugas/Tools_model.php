<?php

namespace App\Models\Petugas;

use CodeIgniter\Model;

class Tools_model extends Model
{
    protected $db;
    protected $table = 'alat';
    protected $primaryKey = 'id_alat';

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    /**
     * Mendapatkan semua alat dengan filter (lengkap dengan kategori)
     */
    public function getAllTools($search = '', $kategori = '', $kondisi = '')
    {
        $builder = $this->db->table('alat a');
        $builder->select('a.*, k.nama_kategori');
        $builder->join('kategori k', 'k.id_kategori = a.id_kategori', 'left');
        
        // Apply search filter
        if (!empty($search)) {
            $builder->groupStart();
            $builder->like('a.nama_alat', $search);
            $builder->orLike('k.nama_kategori', $search);
            $builder->orLike('a.kondisi', $search);
            $builder->groupEnd();
        }
        
        // Apply category filter
        if (!empty($kategori) && $kategori != 'all') {
            $builder->where('a.id_kategori', $kategori);
        }
        
        // Apply condition filter
        if (!empty($kondisi) && $kondisi != 'all') {
            $builder->where('a.kondisi', $kondisi);
        }
        
        $builder->orderBy('a.nama_alat', 'ASC');
        
        return $builder->get()->getResultArray(); // Gunakan getResultArray() untuk konsistensi
    }
    
    /**
     * Mendapatkan semua kategori
     */
    public function getAllCategories()
    {
        $builder = $this->db->table('kategori');
        $builder->orderBy('nama_kategori', 'ASC');
        
        return $builder->get()->getResult();
    }
    
    /**
     * Mendapatkan detail alat berdasarkan ID (untuk modal)
     */
    public function getToolDetail($id_alat)
    {
        $builder = $this->db->table('alat a');
        $builder->select('a.*, k.nama_kategori');
        $builder->join('kategori k', 'k.id_kategori = a.id_kategori', 'left');
        $builder->where('a.id_alat', $id_alat);
        
        return $builder->get()->getRowArray();
    }
    
    /**
     * Mendapatkan alat dengan stok rendah
     */
    public function getLowStockTools($limit = 10)
    {
        $builder = $this->db->table('alat a');
        $builder->select('a.*, k.nama_kategori');
        $builder->join('kategori k', 'k.id_kategori = a.id_kategori', 'left');
        $builder->where('a.stok <=', 3);
        $builder->orderBy('a.stok', 'ASC');
        $builder->limit($limit);
        
        return $builder->get()->getResultArray();
    }
    
    /**
     * Mendapatkan statistik alat (untuk dashboard)
     */
    public function getToolStats()
    {
        $stats = [];
        
        // Total alat
        $stats['total_tools'] = $this->db->table('alat')->countAll();
        
        // Alat tersedia (stok > 0)
        $stats['available_tools'] = $this->db->table('alat')->where('stok >', 0)->countAllResults();
        
        // Stok menipis (stok <= 3 dan > 0)
        $stats['low_stock'] = $this->db->table('alat')->where('stok <=', 3)->where('stok >', 0)->countAllResults();
        
        // Stok habis
        $stats['out_of_stock'] = $this->db->table('alat')->where('stok', 0)->countAllResults();
        
        // Statistik kerusakan
        $stats['rusak_ringan'] = $this->db->table('alat')->selectSum('stok_rusak_ringan')->where('stok_rusak_ringan >', 0)->get()->getRow()->stok_rusak_ringan ?? 0;
        $stats['rusak_berat'] = $this->db->table('alat')->selectSum('stok_rusak_berat')->where('stok_rusak_berat >', 0)->get()->getRow()->stok_rusak_berat ?? 0;
        $stats['hilang'] = $this->db->table('alat')->selectSum('stok_hilang')->where('stok_hilang >', 0)->get()->getRow()->stok_hilang ?? 0;
        
        return $stats;
    }
    
    /**
     * Mencari alat (untuk autocomplete)
     */
    public function searchTools($keyword)
    {
        $builder = $this->db->table('alat a');
        $builder->select('a.*, k.nama_kategori');
        $builder->join('kategori k', 'k.id_kategori = a.id_kategori', 'left');
        
        if (!empty($keyword)) {
            $builder->groupStart();
            $builder->like('a.nama_alat', $keyword);
            $builder->orLike('k.nama_kategori', $keyword);
            $builder->groupEnd();
        }
        
        $builder->where('a.stok >', 0);
        $builder->orderBy('a.nama_alat', 'ASC');
        $builder->limit(10);
        
        return $builder->get()->getResult();
    }
    
    /**
     * Mendapatkan alat dengan kondisi tertentu
     */
    public function getToolsByCondition($kondisi)
    {
        $builder = $this->db->table('alat a');
        $builder->select('a.*, k.nama_kategori');
        $builder->join('kategori k', 'k.id_kategori = a.id_kategori', 'left');
        $builder->where('a.kondisi', $kondisi);
        $builder->orderBy('a.nama_alat', 'ASC');
        
        return $builder->get()->getResultArray();
    }
}