<?php

namespace App\Models;

use CodeIgniter\Model;

class Alat_model extends Model
{
    protected $table = 'alat';
    protected $primaryKey = 'id_alat';
    protected $allowedFields = [
        'id_kategori', 
        'nama_alat', 
        'deskripsi',
        'stok', 
        'stok_rusak_ringan',
        'stok_rusak_berat',
        'stok_hilang',
        'kondisi',
        'harga_beli',
        'foto_alat'
    ];
    
    
    public function getAlatByKategori($id_kategori)
    {
        return $this->where('id_kategori', $id_kategori)
                    ->orderBy('nama_alat', 'ASC')
                    ->findAll();
    }
    
    public function getAlatWithKategori()
    {
        return $this->select('alat.*, kategori.nama_kategori')
                    ->join('kategori', 'kategori.id_kategori = alat.id_kategori')
                    ->orderBy('kategori.nama_kategori', 'ASC')
                    ->orderBy('alat.nama_alat', 'ASC')
                    ->findAll();
    }
    
    public function getAvailableTools($limit = null, $search = null, $kategori = null)
    {
        $builder = $this->select('alat.*, kategori.nama_kategori')
                       ->join('kategori', 'kategori.id_kategori = alat.id_kategori')
                       ->where('stok >', 0)
                       ->orderBy('kategori.nama_kategori', 'ASC')
                       ->orderBy('alat.nama_alat', 'ASC');
        
        if ($search) {
            $builder->groupStart()
                   ->like('alat.nama_alat', $search)
                   ->orLike('kategori.nama_kategori', $search)
                   ->orLike('alat.kondisi', $search)
                   ->groupEnd();
        }
        
        if ($kategori && $kategori != 'all') {
            $builder->where('alat.id_kategori', $kategori);
        }
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }
    
    public function getLowStockTools($limit = 5)
    {
        return $this->select('alat.*, kategori.nama_kategori')
                   ->join('kategori', 'kategori.id_kategori = alat.id_kategori')
                   ->where('stok <=', 3)
                   ->where('stok >', 0)
                   ->orderBy('stok', 'ASC')
                   ->limit($limit)
                   ->findAll();
    }
    
    public function getOutOfStockTools()
    {
        return $this->select('alat.*, kategori.nama_kategori')
                   ->join('kategori', 'kategori.id_kategori = alat.id_kategori')
                   ->where('stok', 0)
                   ->orderBy('nama_alat', 'ASC')
                   ->findAll();
    }
    
    public function decreaseStock($id_alat, $quantity = 1)
    {
        return $this->set('stok', 'stok - ' . $quantity, false)
                   ->where('id_alat', $id_alat)
                   ->where('stok >=', $quantity)
                   ->update();
    }
    
    public function increaseStock($id_alat, $quantity = 1)
    {
        return $this->set('stok', 'stok + ' . $quantity, false)
                   ->where('id_alat', $id_alat)
                   ->update();
    }
    
    public function getToolByCategory($id_kategori)
    {
        return $this->where('id_kategori', $id_kategori)
                   ->where('stok >', 0)
                   ->orderBy('nama_alat', 'ASC')
                   ->findAll();
    }
    
    public function searchTools($keyword)
    {
        return $this->select('alat.*, kategori.nama_kategori')
                   ->join('kategori', 'kategori.id_kategori = alat.id_kategori')
                   ->groupStart()
                      ->like('alat.nama_alat', $keyword)
                      ->orLike('kategori.nama_kategori', $keyword)
                      ->orLike('alat.kondisi', $keyword)
                   ->groupEnd()
                   ->where('stok >', 0)
                   ->orderBy('kategori.nama_kategori', 'ASC')
                   ->orderBy('alat.nama_alat', 'ASC')
                   ->findAll();
    }
    
    public function getToolStats()
    {
        $stats = [];
        
        $stats['total_tools'] = $this->countAll();
        $stats['available_tools'] = $this->where('stok >', 0)->countAllResults();
        $stats['low_stock'] = $this->where('stok <=', 3)->where('stok >', 0)->countAllResults();
        $stats['out_of_stock'] = $this->where('stok', 0)->countAllResults();
        
        // Tambahan statistik untuk harga
        $builder = $this->select('SUM(harga_beli * stok) as total_nilai_inventaris');
        $result = $builder->get()->getRow();
        $stats['total_nilai_inventaris'] = $result ? $result->total_nilai_inventaris : 0;
        
        return $stats;
    }
    
    public function getToolsWithFilters($search = null, $kategori = null)
    {
        $builder = $this->select('alat.*, kategori.nama_kategori')
                       ->join('kategori', 'kategori.id_kategori = alat.id_kategori')
                       ->where('stok >', 0);
        
        if ($search) {
            $builder->groupStart()
                   ->like('alat.nama_alat', $search)
                   ->orLike('kategori.nama_kategori', $search)
                   ->orLike('alat.kondisi', $search)
                   ->groupEnd();
        }
        
        if ($kategori && $kategori != 'all') {
            $builder->where('alat.id_kategori', $kategori);
        }
        
        return $builder->orderBy('kategori.nama_kategori', 'ASC')
                      ->orderBy('alat.nama_alat', 'ASC')
                      ->findAll();
    }
    
    /**
     * Mendapatkan alat dengan harga tertinggi
     */
    public function getMostValuableTools($limit = 5)
    {
        return $this->select('alat.*, kategori.nama_kategori, (harga_beli * stok) as total_nilai')
                   ->join('kategori', 'kategori.id_kategori = alat.id_kategori')
                   ->orderBy('harga_beli', 'DESC')
                   ->limit($limit)
                   ->findAll();
    }
    
    /**
     * Mendapatkan total nilai inventaris per kategori
     */
    public function getInventoryValueByCategory()
    {
        return $this->select('kategori.nama_kategori, COUNT(alat.id_alat) as jumlah_alat, SUM(alat.stok) as total_stok, SUM(alat.harga_beli * alat.stok) as total_nilai')
                   ->join('kategori', 'kategori.id_kategori = alat.id_kategori')
                   ->groupBy('kategori.id_kategori')
                   ->orderBy('total_nilai', 'DESC')
                   ->findAll();
    }
    
    /**
     * Update stok rusak berdasarkan kondisi
     */
    public function updateDamageStock($id_alat, $kondisi, $jumlah)
    {
        $field = '';
        switch ($kondisi) {
            case 'rusak ringan':
                $field = 'stok_rusak_ringan';
                break;
            case 'rusak berat':
                $field = 'stok_rusak_berat';
                break;
            default:
                return false;
        }
        
        return $this->set($field, $field . ' + ' . $jumlah, false)
                   ->where('id_alat', $id_alat)
                   ->update();
    }
    
    /**
     * Update stok hilang
     */
    public function updateLostStock($id_alat, $jumlah)
    {
        return $this->set('stok_hilang', 'stok_hilang + ' . $jumlah, false)
                   ->where('id_alat', $id_alat)
                   ->update();
    }
    /**
 * Mendapatkan daftar alat yang rusak (stok rusak > 0)
 */
public function getDamagedTools()
{
    return $this->select('alat.*, kategori.nama_kategori')
                ->join('kategori', 'kategori.id_kategori = alat.id_kategori')
                ->where('(stok_rusak_ringan > 0 OR stok_rusak_berat > 0 OR stok_hilang > 0)')
                ->orderBy('stok_rusak_ringan', 'DESC')
                ->orderBy('stok_rusak_berat', 'DESC')
                ->findAll();
}

/**
 * Mendapatkan detail alat yang rusak berdasarkan ID
 */
public function getDamagedToolDetail($id_alat)
{
    return $this->select('alat.*, kategori.nama_kategori')
                ->join('kategori', 'kategori.id_kategori = alat.id_kategori')
                ->where('alat.id_alat', $id_alat)
                ->first();
}

/**
 * Memindahkan alat dari stok rusak ke stok baik
 */
public function repairTool($id_alat, $jenis_kerusakan, $jumlah)
{
    $db = \Config\Database::connect();
    $db->transStart();
    
    // Ambil data alat
    $alat = $this->find($id_alat);
    if (!$alat) {
        return false;
    }
    
    // Kurangi stok rusak
    $field_rusak = '';
    switch ($jenis_kerusakan) {
        case 'rusak_ringan':
            $field_rusak = 'stok_rusak_ringan';
            break;
        case 'rusak_berat':
            $field_rusak = 'stok_rusak_berat';
            break;
        case 'hilang':
            $field_rusak = 'stok_hilang';
            break;
        default:
            return false;
    }
    
    // Cek apakah jumlah cukup
    if ($alat[$field_rusak] < $jumlah) {
        return false;
    }
    
    // Update stok rusak
    $this->set($field_rusak, $field_rusak . ' - ' . $jumlah, false)
         ->where('id_alat', $id_alat)
         ->update();
    
    // Tambah stok baik
    $this->set('stok', 'stok + ' . $jumlah, false)
         ->where('id_alat', $id_alat)
         ->update();
    
    // Update kondisi alat jika stok rusak sudah habis
    $updatedAlat = $this->find($id_alat);
    if ($updatedAlat['stok_rusak_ringan'] == 0 && 
        $updatedAlat['stok_rusak_berat'] == 0 && 
        $updatedAlat['stok_hilang'] == 0) {
        $this->update($id_alat, ['kondisi' => 'baik']);
    }
    
    $db->transComplete();
    
    return $db->transStatus();
}

/**
 * Mendapatkan total kerusakan per kategori
 */
public function getDamageStats()
{
    return [
        'rusak_ringan' => $this->selectSum('stok_rusak_ringan')->where('stok_rusak_ringan >', 0)->get()->getRow()->stok_rusak_ringan ?? 0,
        'rusak_berat' => $this->selectSum('stok_rusak_berat')->where('stok_rusak_berat >', 0)->get()->getRow()->stok_rusak_berat ?? 0,
        'hilang' => $this->selectSum('stok_hilang')->where('stok_hilang >', 0)->get()->getRow()->stok_hilang ?? 0
    ];
}
}