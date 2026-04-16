<?php

namespace App\Controllers\Peminjam;

use App\Controllers\BaseController;
use App\Models\Peminjam\Tools_model;

class Cart extends BaseController
{
    protected $toolsModel;
    protected $session;
    protected $user_id;
    protected $user_nama;

    public function __construct()
    {
        $this->toolsModel = new Tools_model();
        $this->session = session();

        // Cek login peminjam
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'));
        }
        
        // Ambil data user dari session
        $this->user_id = session()->get('peminjam_id_user');
        $this->user_nama = session()->get('peminjam_nama');
    }

    public function index()
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        $cart = $this->session->get('cart') ?? [];
        $cartItems = [];
        $totalItems = 0;
        $totalQuantity = 0;

        if (!empty($cart)) {
            foreach ($cart as $toolId => $quantity) {
                $tool = $this->toolsModel->getToolDetail($toolId);
                if ($tool) {
                    $availableStock = $tool['stok'] - ($tool['total_quantity_dipinjam'] ?? 0);
                    
                    // PERBAIKAN: Pastikan quantity tidak melebihi stok tersedia
                    $safeQuantity = min($quantity, $availableStock);
                    
                    $cartItems[] = [
                        'id_alat' => $toolId,
                        'nama_alat' => $tool['nama_alat'],
                        'kode_alat' => 'ALT' . str_pad($toolId, 4, '0', STR_PAD_LEFT),
                        'kategori' => $tool['nama_kategori'],
                        'foto_alat' => $tool['foto_alat'],
                        'stok' => $tool['stok'],
                        'dipinjam' => $tool['total_quantity_dipinjam'] ?? 0,
                        'available' => $availableStock,
                        'quantity' => $safeQuantity,
                        'max_quantity' => $availableStock
                    ];
                    
                    $totalItems++;
                    $totalQuantity += $safeQuantity;
                }
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'items' => $cartItems,
                'total_items' => $totalItems,
                'total_quantity' => $totalQuantity
            ]
        ]);
    }

    public function add()
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        
        $toolId = $this->request->getPost('tool_id');
        // PERBAIKAN: Default quantity = 1, bukan dari POST jika tidak ada
        $quantity = $this->request->getPost('quantity');
        $quantity = ($quantity && is_numeric($quantity)) ? (int)$quantity : 1;
        
        // Pastikan quantity minimal 1
        if ($quantity < 1) {
            $quantity = 1;
        }

        if (!$toolId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data tidak valid'
            ]);
        }

        // Cek ketersediaan alat
        $tool = $this->toolsModel->getToolDetail($toolId);
        if (!$tool) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Alat tidak ditemukan'
            ]);
        }

        // Hitung stok tersedia
        $availableStock = $tool['stok'] - ($tool['total_quantity_dipinjam'] ?? 0);
        
        if ($availableStock <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Stok alat tidak tersedia'
            ]);
        }

        // Ambil keranjang dari session
        $cart = $this->session->get('cart') ?? [];

        // PERBAIKAN: Hitung total quantity yang sudah ada di keranjang
        $currentQuantity = $cart[$toolId] ?? 0;
        
        // PERBAIKAN: Jika quantity yang diminta melebihi stok, batasi
        if ($quantity > $availableStock) {
            $quantity = $availableStock;
        }
        
        // PERBAIKAN: Jumlahkan dengan yang sudah ada, tapi jangan melebihi stok
        $newTotal = $currentQuantity + $quantity;
        if ($newTotal > $availableStock) {
            $newTotal = $availableStock;
        }

        // Update keranjang
        $cart[$toolId] = $newTotal;
        $this->session->set('cart', $cart);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Alat berhasil ditambahkan ke keranjang',
            'data' => [
                'items_count' => count($cart),
                'total_quantity' => array_sum($cart),
                'max_quantity' => $availableStock,
                'current_quantity' => $newTotal
            ]
        ]);
    }

    public function update()
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        $toolId = $this->request->getPost('tool_id');
        $quantity = $this->request->getPost('quantity');

        if (!$toolId || $quantity < 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data tidak valid'
            ]);
        }

        // Cek stok tersedia
        $tool = $this->toolsModel->getToolDetail($toolId);
        $availableStock = $tool ? ($tool['stok'] - ($tool['total_quantity_dipinjam'] ?? 0)) : 0;

        // Update keranjang
        $cart = $this->session->get('cart') ?? [];
        
        if ($quantity == 0) {
            unset($cart[$toolId]);
        } else {
            // Batasi dengan stok tersedia
            $cart[$toolId] = min($quantity, $availableStock);
        }
        
        $this->session->set('cart', $cart);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Keranjang berhasil diperbarui',
            'data' => [
                'items_count' => count($cart),
                'total_quantity' => array_sum($cart)
            ]
        ]);
    }

    public function remove($toolId = null)
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        if (!$toolId) {
            $toolId = $this->request->getPost('tool_id');
        }

        if (!$toolId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID alat tidak valid'
            ]);
        }

        // Hapus dari keranjang
        $cart = $this->session->get('cart') ?? [];
        
        if (isset($cart[$toolId])) {
            unset($cart[$toolId]);
            $this->session->set('cart', $cart);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Alat berhasil dihapus dari keranjang',
            'data' => [
                'items_count' => count($cart),
                'total_quantity' => array_sum($cart)
            ]
        ]);
    }

    public function clear()
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        $this->session->remove('cart');
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Keranjang berhasil dikosongkan'
        ]);
    }

    public function getCartCount()
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        $cart = $this->session->get('cart') ?? [];
        $count = count($cart);
        $total = array_sum($cart);

        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'items_count' => $count,
                'total_quantity' => $total
            ]
        ]);
    }
}