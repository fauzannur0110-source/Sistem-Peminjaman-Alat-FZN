<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\User_model;
use App\Models\DetailPeminjam_model;
use App\Models\Role_model;
use Dompdf\Dompdf;
use Dompdf\Options;

class Peminjam extends BaseController
{
    protected $userModel;
    protected $detailPeminjamModel;
    protected $roleModel;
    
    public function __construct()
    {
        $this->userModel = new User_model();
        $this->detailPeminjamModel = new DetailPeminjam_model();
        $this->roleModel = new Role_model();
        
        // Cek apakah user sudah login dan role admin
        if (!session()->get('admin_logged_in') || session()->get('admin_role_id') != 1) {
            return redirect()->to(base_url('login'));
        }
    }
    
    /**
     * Index - Daftar Peminjam
     */
    public function index()
    {
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        $data = [
            'title' => 'Data Peminjam',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'peminjam' => $this->detailPeminjamModel->getPeminjamLengkap(),
            'stats' => $this->detailPeminjamModel->getStats()
        ];
        
        return view('admin/peminjam_view', $data);
    }
    
    /**
     * Detail Peminjam
     */
    public function detail($id)
    {
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        $peminjam = $this->detailPeminjamModel->getPeminjamDetail($id);
        
        if (!$peminjam) {
            return redirect()->to(base_url('admin/peminjam'))->with('error', 'Data peminjam tidak ditemukan!');
        }
        
        // Ambil riwayat peminjaman
        $db = \Config\Database::connect();
        $riwayat = $db->table('peminjaman p')
            ->select('p.*, COUNT(dp.id_alat) as jumlah_alat')
            ->join('detail_peminjaman dp', 'p.id_peminjaman = dp.id_peminjaman')
            ->where('p.id_user', $id)
            ->groupBy('p.id_peminjaman')
            ->orderBy('p.tanggal_pinjam', 'DESC')
            ->get()
            ->getResultArray();
        
        $data = [
            'title' => 'Detail Peminjam',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'peminjam' => $peminjam,
            'riwayat' => $riwayat
        ];
        
        return view('admin/peminjam_detail_view', $data);
    }
    
    /**
     * Edit Peminjam
     */
    public function edit($id)
    {
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        // Cek apakah user adalah peminjam (role_id = 3)
        $user = $this->userModel->find($id);
        
        if (!$user || $user['id_role'] != 3) {
            return redirect()->to(base_url('admin/peminjam'))->with('error', 'Data peminjam tidak ditemukan!');
        }
        
        // Dapatkan detail peminjam dengan statistik menggunakan model
        $peminjam = $this->detailPeminjamModel->getPeminjamDetail($id);
        
        if (!$peminjam) {
            return redirect()->to(base_url('admin/peminjam'))->with('error', 'Data peminjam tidak ditemukan!');
        }
        
        $data = [
            'title' => 'Edit Data Peminjam',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'peminjam' => $peminjam
        ];
        
        return view('admin/peminjam_edit_view', $data);
    }
    
    /**
     * Update Peminjam
     */
    public function update($id)
    {
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        // Validasi input
        $rules = [
            'nama' => 'required|max_length[100]',
            'username' => 'required|max_length[50]',
            'status' => 'required|in_list[aktif,nonaktif]',
            'nisn' => 'permit_empty|max_length[20]',
            'kelas' => 'permit_empty|max_length[50]',
            'no_hp' => 'required|max_length[20]',
            'alamat' => 'required'
        ];
        
        // Validasi password jika diisi
        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
            $rules['confirm_password'] = 'matches[password]';
        }
        
        // Validasi foto
        $foto = $this->request->getFile('foto_profil');
        if ($foto && $foto->isValid()) {
            $rules['foto_profil'] = 'max_size[foto_profil,2048]|is_image[foto_profil]|mime_in[foto_profil,image/jpg,image/jpeg,image/png,image/gif]';
        }
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        try {
            // Update data user
            $userData = [
                'nama' => $this->request->getPost('nama'),
                'username' => $this->request->getPost('username'),
                'status' => $this->request->getPost('status'),
                'nisn' => $this->request->getPost('nisn') ?: null,
                'kelas' => $this->request->getPost('kelas') ?: null,
                'no_hp' => $this->request->getPost('no_hp'),
                'alamat' => $this->request->getPost('alamat')
            ];
            
            // Update password jika diisi
            if ($this->request->getPost('password')) {
                $userData['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
            }
            
            // Handle upload foto
            if ($foto && $foto->isValid() && !$foto->hasMoved()) {
                // Hapus foto lama jika ada
                $existingUser = $this->userModel->find($id);
                if ($existingUser && $existingUser['foto_profil']) {
                    $oldPhotoPath = ROOTPATH . 'public/uploads/foto_peminjam/' . $existingUser['foto_profil'];
                    if (file_exists($oldPhotoPath)) {
                        unlink($oldPhotoPath);
                    }
                }
                
                // Buat folder jika belum ada
                $uploadPath = ROOTPATH . 'public/uploads/foto_peminjam/';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                
                // Generate nama file unik
                $newName = 'peminjam_' . $id . '_' . time() . '.' . $foto->getExtension();
                $foto->move($uploadPath, $newName);
                $userData['foto_profil'] = $newName;
            }
            
            // Handle hapus foto
            if ($this->request->getPost('remove_photo') == '1') {
                $existingUser = $this->userModel->find($id);
                if ($existingUser && $existingUser['foto_profil']) {
                    $oldPhotoPath = ROOTPATH . 'public/uploads/foto_peminjam/' . $existingUser['foto_profil'];
                    if (file_exists($oldPhotoPath)) {
                        unlink($oldPhotoPath);
                    }
                }
                $userData['foto_profil'] = null;
            }
            
            // Simpan data
            $success = $this->userModel->update($id, $userData);
            
            if (!$success) {
                throw new \Exception('Gagal mengupdate data di database');
            }
            
            // Log aktivitas
            $logModel = new \App\Models\Log_model();
            $logModel->insert([
                'id_user' => session()->get('admin_id'),
                'aktivitas' => 'Mengupdate data peminjam: ' . $this->request->getPost('nama') . ' (ID: ' . $id . ')',
                'waktu' => date('Y-m-d H:i:s')
            ]);
            
            return redirect()->to(base_url('admin/peminjam/'))->with('success', 'Data peminjam berhasil diupdate!');
            
        } catch (\Exception $e) {
            log_message('error', 'Error updating peminjam: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    
/**
 * Upload Foto
 */
public function uploadPhoto($id)
{
    if (!session()->get('admin_logged_in')) {
        // Belum login
        session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        return redirect()->to(base_url('login'));
    } elseif (session()->get('admin_role_id') != 1) {
        // Sudah login tapi bukan admin dengan role ID 1
        session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
        return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
    }
    $foto = $this->request->getFile('foto_profil');
    
    if ($foto && $foto->isValid() && !$foto->hasMoved()) {
        // Validasi
        $maxSize = 2 * 1024 * 1024; // 2MB
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        
        if ($foto->getSize() > $maxSize) {
            return redirect()->back()->with('error', 'Ukuran file maksimal 2MB!');
        }
        
        if (!in_array($foto->getMimeType(), $allowedTypes)) {
            return redirect()->back()->with('error', 'Format file harus JPG, PNG, atau GIF!');
        }
        
        // **PERBAIKAN: Path yang konsisten dengan peminjam**
        $uploadPath = ROOTPATH . 'public/uploads/foto_peminjam/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }
        
        // Hapus foto lama
        $existing = $this->userModel->find($id);
        if ($existing && $existing['foto_profil']) {
            $oldPhotoPath = ROOTPATH . 'public/' . $existing['foto_profil'];
            if (file_exists($oldPhotoPath)) {
                unlink($oldPhotoPath);
            }
        }
        
        // Upload foto baru
        $newName = 'peminjam_' . $id . '_' . time() . '.' . $foto->getExtension();
        $foto->move($uploadPath, $newName);
        
        // **PERBAIKAN: Update database dengan path relatif**
        $relativePath = 'uploads/foto_peminjam/' . $newName;
        $this->userModel->update($id, ['foto_profil' => $relativePath]);
        
        $this->logActivity('Upload foto profil untuk peminjam ID: ' . $id);
        
        return redirect()->back()->with('success', 'Foto profil berhasil diupload!');
    }
    
    return redirect()->back()->with('error', 'Gagal mengupload foto!');
}

/**
 * Hapus Foto
 */
public function deletePhoto($id)
{
    if (!session()->get('admin_logged_in')) {
        // Belum login
        session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        return redirect()->to(base_url('login'));
    } elseif (session()->get('admin_role_id') != 1) {
        // Sudah login tapi bukan admin dengan role ID 1
        session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
        return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
    }
    $existing = $this->userModel->find($id);
    
    if ($existing && $existing['foto_profil']) {
        $photoPath = ROOTPATH . 'public/' . $existing['foto_profil'];
        
        if (file_exists($photoPath)) {
            unlink($photoPath);
        }
        
        $this->userModel->update($id, ['foto_profil' => null]);
        
        $this->logActivity('Menghapus foto profil untuk peminjam ID: ' . $id);
        
        return redirect()->back()->with('success', 'Foto profil berhasil dihapus!');
    }
    
    return redirect()->back()->with('error', 'Tidak ada foto untuk dihapus!');
}
    
    /**
     * Export Excel
     */
    public function exportExcel()
    {
        if (!session()->get('admin_logged_in')) {
            // Belum login
            session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        } elseif (session()->get('admin_role_id') != 1) {
            // Sudah login tapi bukan admin dengan role ID 1
            session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
            return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
        }
        $peminjam = $this->detailPeminjamModel->getPeminjamLengkap();
        
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="data_peminjam_' . date('Y-m-d') . '.xls"');
        
        echo '<table border="1">';
        echo '<tr>
                <th>No</th>
                <th>NISN</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>No. HP</th>
                <th>Alamat</th>
                <th>Total Pinjam</th>
                <th>Pinjam Aktif</th>
                <th>Total Denda</th>
                <th>Status</th>
                <th>Tanggal Bergabung</th>
              </tr>';
        
        $no = 1;
        foreach ($peminjam as $p) {
            echo '<tr>';
            echo '<td>' . $no++ . '</td>';
            echo '<td>' . ($p['nisn'] ?? '-') . '</td>';
            echo '<td>' . $p['nama'] . '</td>';
            echo '<td>' . ($p['kelas'] ?? '-') . '</td>';
            echo '<td>' . ($p['no_hp'] ?? '-') . '</td>';
            echo '<td>' . ($p['alamat'] ?? '-') . '</td>';
            echo '<td>' . ($p['total_peminjaman'] ?? 0) . '</td>';
            echo '<td>' . ($p['peminjaman_aktif'] ?? 0) . '</td>';
            echo '<td>' . ($p['total_denda'] ?? 0) . '</td>';
            echo '<td>' . ($p['status'] ?? '-') . '</td>';
            echo '<td>' . date('d/m/Y', strtotime($p['created_at'] ?? date('Y-m-d'))) . '</td>';
            echo '</tr>';
        }
        
        echo '</table>';
        exit;
    }
    
    /**
     * Log Aktivitas
     */
    private function logActivity($activity)
    {
        $logModel = new \App\Models\Log_model();
        $logModel->insert([
            'id_user' => session()->get('admin_id'),
            'aktivitas' => $activity,
            'waktu' => date('Y-m-d H:i:s')
        ]);
    }
   
/**
 * Export PDF dengan format rapih
 */
public function exportPDF()
{
    if (!session()->get('admin_logged_in')) {
        // Belum login
        session()->setFlashdata('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        return redirect()->to(base_url('login'));
    } elseif (session()->get('admin_role_id') != 1) {
        // Sudah login tapi bukan admin dengan role ID 1
        session()->setFlashdata('error', 'Akses ditolak! Hanya administrator super yang dapat mengakses halaman ini.');
        return redirect()->to(base_url('dashboard')); // Redirect ke halaman lain
    }
    
    try {
        // Get filter parameter
        $filter = $this->request->getGet('filter');
        
        // Load data berdasarkan filter
        $allPeminjam = $this->detailPeminjamModel->getPeminjamLengkap();
        $filteredPeminjam = [];
        
        // Apply filters
         foreach ($allPeminjam as $p) {
            switch ($filter) {
                case 'active':
                    if ($p['status'] == 'aktif') {
                        $filteredPeminjam[] = $p;
                    }
                    break;
                case 'withDenda':
                    if (isset($p['total_denda']) && $p['total_denda'] > 0) {
                        $filteredPeminjam[] = $p;
                    }
                    break;
                case 'all':
                default:
                    $filteredPeminjam[] = $p;
                    break;
            }
        }
        
        // Tentukan filter type untuk display
        $filterTypeMap = [
            'all' => 'Semua Data',
            'active' => 'Hanya Aktif',
            'withDenda' => 'Dengan Denda'
        ];
        $filter_type = $filterTypeMap[$filter] ?? 'Semua Data';
        
        // Data untuk view PDF
        $data = [
            'title' => 'Data Peminjam',
            'peminjam' => $filteredPeminjam,
            'stats' => $this->detailPeminjamModel->getStats(),
            'tanggal_cetak' => date('d F Y H:i:s'),
            'total_peminjam' => count($filteredPeminjam),
            'filter_type' => $filter_type
        ];
        
        // **PERBAIKAN 1: Gunakan view yang benar**
        // Coba beberapa kemungkinan path view
        $viewPath = 'admin/export/peminjam_pdf';
        
        // Cek apakah view ada, jika tidak gunakan view inline
        if (!file_exists(APPPATH . 'Views/' . str_replace('/', DIRECTORY_SEPARATOR, $viewPath) . '.php')) {
            // Jika view tidak ditemukan, buat HTML langsung
            $html = $this->generatePDFHtml($data);
        } else {
            $html = view($viewPath, $data);
        }
        
        // **PERBAIKAN 2: Setup DOMPDF yang lebih sederhana**
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Helvetica');
        
        // Untuk menghindari masalah chroot, bisa di-comment
        // $options->set('chroot', ROOTPATH);
        
        $dompdf = new Dompdf($options);
        
        // Set paper size
        $dompdf->setPaper('A4', 'landscape');
        
        // Load HTML
        $dompdf->loadHtml($html);
        
        // Render PDF
        $dompdf->render();
        
        // Log aktivitas
        $this->logActivity('Export PDF data peminjam - ' . $filter_type);
        
        // Output PDF
        $dompdf->stream("data_peminjam_" . date('Y-m-d_H-i-s') . ".pdf", [
            "Attachment" => true
        ]);
        
        exit();
        
    } catch (\Exception $e) {
        log_message('error', 'Error exporting PDF: ' . $e->getMessage());
        log_message('error', 'Stack trace: ' . $e->getTraceAsString());
        
        // Tampilkan error di browser untuk debugging
        echo "Error: " . $e->getMessage() . "<br>";
        echo "File: " . $e->getFile() . "<br>";
        echo "Line: " . $e->getLine() . "<br>";
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
        
        // Atau redirect dengan error
        // return redirect()->back()->with('error', 'Gagal mengekspor PDF: ' . $e->getMessage());
    }
}

/**
 * Generate HTML untuk PDF jika view tidak ditemukan
 */
private function generatePDFHtml($data)
{
    $html = '<!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Data Peminjam - PDF Export</title>
        <style>
            body { font-family: Arial, sans-serif; font-size: 10pt; }
            table { width: 100%; border-collapse: collapse; }
            th { background: #667eea; color: white; padding: 8px; }
            td { padding: 6px; border: 1px solid #ddd; }
            .header { text-align: center; margin-bottom: 20px; }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>LAPORAN DATA PEMINJAM</h1>
            <p>Sistem Peminjaman Alat - SMK</p>
            <p>Tanggal: ' . $data['tanggal_cetak'] . ' | Filter: ' . $data['filter_type'] . '</p>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NISN</th>
                    <th>Kelas</th>
                    <th>No HP</th>
                    <th>Status</th>
                    <th>Total Pinjam</th>
                </tr>
            </thead>
            <tbody>';
    
    $no = 1;
    foreach ($data['peminjam'] as $p) {
        $html .= '<tr>
                    <td>' . $no++ . '</td>
                    <td>' . $p['nama'] . '</td>
                    <td>' . ($p['nisn'] ?? '-') . '</td>
                    <td>' . ($p['kelas'] ?? '-') . '</td>
                    <td>' . ($p['no_hp'] ?? '-') . '</td>
                    <td>' . ucfirst($p['status']) . '</td>
                    <td>' . ($p['total_peminjaman'] ?? 0) . '</td>
                  </tr>';
    }
    
    $html .= '</tbody>
        </table>
        <div style="margin-top: 20px; text-align: center; font-size: 9pt;">
            <p>Total Peminjam: ' . $data['total_peminjam'] . '</p>
            <p>Sistem Peminjaman Alat SMK &copy; ' . date('Y') . '</p>
        </div>
    </body>
    </html>';
    
    return $html;
}


}