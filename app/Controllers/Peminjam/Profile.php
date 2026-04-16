<?php

namespace App\Controllers\Peminjam;

use App\Controllers\BaseController;
use App\Models\Peminjam\Profile_model;

class Profile extends BaseController
{
    protected $profileModel;
    protected $session;
    protected $validation;

    public function __construct()
    {
        $this->profileModel = new Profile_model();
        $this->session = session();
        $this->validation = \Config\Services::validation();

        // Check if peminjam is logged in
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'));
        }
    }

    public function index()
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        $userId = $this->session->get('peminjam_id_user');
        
        $data = [
            'title' => 'Profil Saya',
            'user' => $this->profileModel->getUserData($userId),
            'breadcrumb' => 'Profil'
        ];

        return view('Peminjam/profile_view', $data);
    }

    public function update()
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        $userId = $this->session->get('peminjam_id_user');
        $currentUser = $this->profileModel->getUserData($userId);

        // Validation rules
        $rules = [
            'nama' => 'required|min_length[3]|max_length[100]',
            'username' => "required|min_length[3]|max_length[50]|is_unique[users.username,id_user,{$userId}]",
            'nisn' => "permit_empty|min_length[10]|max_length[20]|is_unique[users.nisn,id_user,{$userId}]",
            'kelas' => 'permit_empty|max_length[50]',
            'no_hp' => 'permit_empty|min_length[10]|max_length[20]',
            'alamat' => 'permit_empty|max_length[500]'
        ];

        // Custom error messages
        $messages = [
            'nama' => [
                'required' => 'Nama lengkap harus diisi',
                'min_length' => 'Nama minimal 3 karakter',
                'max_length' => 'Nama maksimal 100 karakter'
            ],
            'username' => [
                'required' => 'Username harus diisi',
                'min_length' => 'Username minimal 3 karakter',
                'max_length' => 'Username maksimal 50 karakter',
                'is_unique' => 'Username sudah digunakan'
            ],
            'nisn' => [
                'min_length' => 'NISN minimal 10 karakter',
                'max_length' => 'NISN maksimal 20 karakter',
                'is_unique' => 'NISN sudah terdaftar'
            ],
            'no_hp' => [
                'min_length' => 'No. HP minimal 10 karakter',
                'max_length' => 'No. HP maksimal 20 karakter'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            $errors = $this->validator->getErrors();
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        // Prepare data
        $data = [
            'nama' => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'nisn' => $this->request->getPost('nisn'),
            'kelas' => $this->request->getPost('kelas'),
            'no_hp' => $this->request->getPost('no_hp'),
            'alamat' => $this->request->getPost('alamat')
        ];

        // Remove empty fields
        foreach ($data as $key => $value) {
            if (empty($value)) {
                unset($data[$key]);
            }
        }

        // Update profile
        if ($this->profileModel->updateProfile($userId, $data)) {
            // Update session data if nama changed
            if (isset($data['nama']) && $data['nama'] !== $currentUser['nama']) {
                $this->session->set('peminjam_nama', $data['nama']);
            }
            
            if (isset($data['username']) && $data['username'] !== $currentUser['username']) {
                $this->session->set('peminjam_username', $data['username']);
            }

            return redirect()->to('peminjam/profile')->with('success', 'Profil berhasil diperbarui!');
        } else {
            return redirect()->back()->with('error', 'Gagal memperbarui profil.');
        }
    }

    public function updatePassword()
    {
        if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
        }
        $userId = $this->session->get('peminjam_id_user');

        // Validation rules
        $rules = [
            'current_password' => 'required',
            'new_password' => 'required|min_length[6]|max_length[100]',
            'confirm_password' => 'required|matches[new_password]'
        ];

        // Custom error messages
        $messages = [
            'current_password' => [
                'required' => 'Password saat ini harus diisi'
            ],
            'new_password' => [
                'required' => 'Password baru harus diisi',
                'min_length' => 'Password minimal 6 karakter',
                'max_length' => 'Password maksimal 100 karakter'
            ],
            'confirm_password' => [
                'required' => 'Konfirmasi password harus diisi',
                'matches' => 'Konfirmasi password tidak cocok'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            $errors = $this->validator->getErrors();
            return redirect()->back()->withInput()->with('errors_password', $errors);
        }

        $currentPassword = $this->request->getPost('current_password');
        $newPassword = $this->request->getPost('new_password');

        // Verify current password
        if (!$this->profileModel->verifyPassword($userId, $currentPassword)) {
            return redirect()->back()->with('error_password', 'Password saat ini salah!');
        }

        // ========== TAMBAHKAN VALIDASI INI ==========
        // Check if new password is same as current password
        if ($currentPassword === $newPassword) {
            return redirect()->back()->with('error_password', 'Password baru tidak boleh sama dengan password lama!');
        }
        // ===========================================

        // Update password
        if ($this->profileModel->updatePassword($userId, $newPassword)) {
            return redirect()->to('peminjam/profile')->with('success_password', 'Password berhasil diperbarui!');
        } else {
            return redirect()->back()->with('error_password', 'Gagal memperbarui password.');
        }
    }

    public function uploadPhoto()
{
    if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
        return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
    }

    $userId = $this->session->get('peminjam_id_user');
    
    if (!$this->request->getFile('foto_profil')) {
        return redirect()->back()->with('error_photo', 'Tidak ada file yang diunggah.');
    }

    $validationRule = [
        'foto_profil' => [
            'label' => 'Foto Profil',
            'rules' => 'uploaded[foto_profil]'
                . '|is_image[foto_profil]'
                . '|mime_in[foto_profil,image/jpg,image/jpeg,image/png]'
                . '|max_size[foto_profil,2048]' // 2MB
        ]
    ];

    if (!$this->validate($validationRule)) {
        $error = $this->validator->getError('foto_profil');
        return redirect()->back()->with('error_photo', $error);
    }

    $file = $this->request->getFile('foto_profil');

    if ($file->isValid() && !$file->hasMoved()) {
        // Delete old photo if exists
        $currentPhoto = $this->profileModel->getCurrentPhoto($userId);
        if ($currentPhoto && file_exists(ROOTPATH . 'public/' . $currentPhoto)) {
            unlink(ROOTPATH . 'public/' . $currentPhoto);
        }

        // **PERBAIKAN: Path yang konsisten dengan admin**
        $uploadPath = 'uploads/foto_peminjam/';
        $fullPath = ROOTPATH . 'public/' . $uploadPath;
        
        // Create directory if not exists
        if (!is_dir($fullPath)) {
            mkdir($fullPath, 0777, true);
        }

        // Generate unique filename (sama dengan format admin)
        $newName = 'peminjam_' . $userId . '_' . time() . '.' . $file->getExtension();
        
        // Move file
        if ($file->move($fullPath, $newName)) {
            $imagePath = $uploadPath . $newName;
            
            // Resize image if needed
            $this->resizeImage(ROOTPATH . 'public/' . $imagePath, 300, 300);

            // Update database
            if ($this->profileModel->updatePhoto($userId, $imagePath)) {
                // Update session
                $this->session->set('peminjam_foto', $imagePath);
                
                return redirect()->to('peminjam/profile')->with('success_photo', 'Foto profil berhasil diunggah!');
            } else {
                // Hapus file jika gagal update database
                if (file_exists(ROOTPATH . 'public/' . $imagePath)) {
                    unlink(ROOTPATH . 'public/' . $imagePath);
                }
                return redirect()->back()->with('error_photo', 'Gagal menyimpan data foto ke database.');
            }
        } else {
            return redirect()->back()->with('error_photo', 'Gagal memindahkan file: ' . $file->getErrorString());
        }
    }

    return redirect()->back()->with('error_photo', 'File tidak valid atau sudah dipindahkan.');
}

public function deletePhoto()
{
    if (!session()->get('peminjam_logged_in') || session()->get('peminjam_role_id') != 3) {
        return redirect()->to(base_url('login'))->with('error', 'Silakan login sebagai peminjam!');
    }
    $userId = $this->session->get('peminjam_id_user');

    // Get current photo path
    $currentPhoto = $this->profileModel->getCurrentPhoto($userId);
    
    if ($currentPhoto) {
        // Delete file (path konsisten dengan admin)
        $filePath = ROOTPATH . 'public/' . $currentPhoto;
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        
        // Update database
        $this->profileModel->deletePhoto($userId);
        
        // Update session
        $this->session->remove('peminjam_foto');
        
        return redirect()->to('peminjam/profile')->with('success_photo', 'Foto profil berhasil dihapus!');
    }

    return redirect()->back()->with('error_photo', 'Tidak ada foto untuk dihapus.');
}

    private function resizeImage($path, $width, $height)
    {
        try {
            $image = \Config\Services::image();
            
            // Get image info
            $imageInfo = getimagesize($path);
            if (!$imageInfo) {
                return; // Bukan file gambar yang valid
            }
            
            // Cek apakah perlu di-resize
            list($currentWidth, $currentHeight) = $imageInfo;
            
            if ($currentWidth > $width || $currentHeight > $height) {
                $image->withFile($path)
                      ->fit($width, $height, 'center')
                      ->save($path);
            }
        } catch (\Exception $e) {
            // Log error but continue
            log_message('error', 'Failed to resize image: ' . $e->getMessage());
        }
    }
}