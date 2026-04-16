<?php

namespace App\Controllers\Peminjam;

use App\Controllers\BaseController;
use App\Models\Peminjam\Denda_model;

class Denda extends BaseController
{
    protected $dendaModel;
    protected $session;

    public function __construct()
    {
        $this->dendaModel = new Denda_model();
        $this->session = session();

        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'));
        }
    }

    public function index()
    {
        $userId = $this->session->get('peminjam_id_user');
        
        $data = [
            'title' => 'Denda Saya',
            'denda_belum_bayar' => $this->dendaModel->getUnpaidDenda($userId),
            'denda_lunas' => $this->dendaModel->getAllDenda($userId, 'lunas'),
            'stats' => $this->dendaModel->getDendaStats($userId),
            'riwayat_pembayaran' => $this->dendaModel->getPaymentHistory($userId),
            'breadcrumb' => 'Denda Saya'
        ];
        
        return view('Peminjam/denda_view', $data);
    }
    
    public function detail($id)
    {
        $userId = $this->session->get('peminjam_id_user');
        
        $denda = $this->dendaModel->getDendaDetail($id, $userId);
        
        if (!$denda) {
            session()->setFlashdata('error', 'Data denda tidak ditemukan');
            return redirect()->to(base_url('peminjam/denda'));
        }
        
        $data = [
            'title' => 'Detail Denda',
            'denda' => $denda,
            'breadcrumb' => 'Detail Denda'
        ];
        
        return view('Peminjam/denda_detail_view', $data);
    }
    
    public function bayar($id)
    {
        $userId = $this->session->get('peminjam_id_user');
        
        // Cek data denda
        $denda = $this->dendaModel->getDendaDetail($id, $userId);
        
        if (!$denda) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Data denda tidak ditemukan'
            ]);
        }
        
        if ($denda['status_pembayaran'] == 'lunas') {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Denda sudah lunas'
            ]);
        }
        
        $jumlahBayar = $this->request->getPost('jumlah_bayar');
        $metode = $this->request->getPost('metode_pembayaran');
        
        if (!$jumlahBayar || $jumlahBayar <= 0) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Jumlah pembayaran tidak valid'
            ]);
        }
        
        $result = $this->dendaModel->processPayment($id, $userId, $jumlahBayar, $metode, $this->session->get('peminjam_nama'));
        
        return $this->response->setJSON($result);
    }
    
    public function riwayat()
    {
        $userId = $this->session->get('peminjam_id_user');
        
        $data = [
            'title' => 'Riwayat Pembayaran Denda',
            'riwayat' => $this->dendaModel->getPaymentHistory($userId, 50),
            'breadcrumb' => 'Riwayat Pembayaran Denda'
        ];
        
        return view('Peminjam/riwayat_pembayaran_view', $data);
    }
}