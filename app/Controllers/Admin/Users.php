<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\User_model;
use App\Models\Role_model;

class Users extends BaseController
{
    protected $userModel;
    protected $roleModel;
    
    public function __construct()
    {
        $this->userModel = new User_model();
        $this->roleModel = new Role_model();
        
        // Cek apakah user sudah login dan role admin
        if (!session()->get('admin_logged_in') || session()->get('admin_role_id') != 1) {
            return redirect()->to(base_url('admin/login'));
        }
    }
    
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
            'title' => 'Manajemen User',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'users' => $this->userModel->getAllUsers(),
            'roles' => $this->roleModel->findAll()
        ];
        
        return view('admin/users_view', $data);
    }
    
    public function create()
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
            'title' => 'Tambah User Baru',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'roles' => $this->roleModel->findAll(),
            'validation' => \Config\Services::validation()
        ];
        
        return view('admin/users_create_view', $data);
    }
    
    public function store()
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
    // Validasi input termasuk field baru
    $rules = [
        'nama' => 'required|min_length[3]|max_length[100]',
        'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
        'password' => 'required|min_length[6]',
        'confirm_password' => 'required|matches[password]',
        'id_role' => 'required|numeric',
        'status' => 'required|in_list[aktif,nonaktif]',
        'email' => 'permit_empty|valid_email|max_length[300]|is_unique[users.email]',
        'nisn' => 'permit_empty|min_length[10]|max_length[20]|is_unique[users.nisn]',
        'kelas' => 'permit_empty|max_length[50]',
        'no_hp' => 'permit_empty|min_length[10]|max_length[20]',
        'alamat' => 'permit_empty|max_length[500]',
        'foto_profil' => 'permit_empty|is_image[foto_profil]|mime_in[foto_profil,image/jpg,image/jpeg,image/png]|max_size[foto_profil,2048]'
    ];
    
    // Pesan error dalam bahasa Indonesia
    $customMessages = [
        'nama' => [
            'required' => 'Nama lengkap wajib diisi.',
            'min_length' => 'Nama lengkap minimal 3 karakter.',
            'max_length' => 'Nama lengkap maksimal 100 karakter.'
        ],
        'username' => [
            'required' => 'Username wajib diisi.',
            'min_length' => 'Username minimal 3 karakter.',
            'max_length' => 'Username maksimal 50 karakter.',
            'is_unique' => 'Username sudah digunakan. Silakan pilih username lain.'
        ],
        'password' => [
            'required' => 'Password wajib diisi.',
            'min_length' => 'Password minimal 6 karakter.'
        ],
        'confirm_password' => [
            'required' => 'Konfirmasi password wajib diisi.',
            'matches' => 'Konfirmasi password tidak cocok dengan password.'
        ],
        'id_role' => [
            'required' => 'Role wajib dipilih.',
            'numeric' => 'Role yang dipilih tidak valid.'
        ],
        'status' => [
            'required' => 'Status wajib dipilih.',
            'in_list' => 'Status yang dipilih tidak valid.'
        ],
        'email' => [
            'valid_email' => 'Format email tidak valid.',
            'max_length' => 'Email maksimal 300 karakter.',
            'is_unique' => 'Email sudah terdaftar. Silakan gunakan email lain.'
        ],
        'nisn' => [
            'min_length' => 'NISN/NIP minimal 10 karakter.',
            'max_length' => 'NISN/NIP maksimal 20 karakter.',
            'is_unique' => 'NISN/NIP sudah terdaftar. Silakan periksa kembali.'
        ],
        'kelas' => [
            'max_length' => 'Kelas/Jabatan maksimal 50 karakter.'
        ],
        'no_hp' => [
            'min_length' => 'Nomor HP minimal 10 digit.',
            'max_length' => 'Nomor HP maksimal 20 digit.'
        ],
        'alamat' => [
            'max_length' => 'Alamat maksimal 500 karakter.'
        ],
        'foto_profil' => [
            'is_image' => 'File yang diupload harus berupa gambar.',
            'mime_in' => 'Format gambar harus JPG, JPEG, atau PNG.',
            'max_size' => 'Ukuran gambar maksimal 2 MB.'
        ]
    ];
    
    if (!$this->validate($rules, $customMessages)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }
    
    // Data dasar untuk disimpan
    $data = [
        'nama' => $this->request->getPost('nama'),
        'username' => $this->request->getPost('username'),
        'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        'id_role' => $this->request->getPost('id_role'),
        'status' => $this->request->getPost('status'),
        'email' => $this->request->getPost('email'),
        'nisn' => $this->request->getPost('nisn'),
        'kelas' => $this->request->getPost('kelas'),
        'no_hp' => $this->request->getPost('no_hp'),
        'alamat' => $this->request->getPost('alamat')
    ];

    // Handle Upload Foto Profil
    $file = $this->request->getFile('foto_profil');
    if ($file && $file->isValid() && !$file->hasMoved()) {
        $uploadPath = 'uploads/foto_profil/';
        $fullPath = ROOTPATH . 'public/' . $uploadPath;
        
        if (!is_dir($fullPath)) {
            mkdir($fullPath, 0777, true);
        }

        $newName = 'user_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $file->getExtension();
        
        if ($file->move($fullPath, $newName)) {
            $imagePath = $uploadPath . $newName;
            $this->resizeImage(ROOTPATH . 'public/' . $imagePath, 300, 300);
            $data['foto_profil'] = $imagePath;
        }
    }
    
    if ($this->userModel->save($data)) {
        $this->logActivity('Menambah user baru: ' . $data['nama']);
        return redirect()->to(base_url('admin/users'))->with('success', 'User berhasil ditambahkan!');
    } else {
        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan user! Silakan coba lagi.');
    }
}
    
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
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return redirect()->to(base_url('admin/users'))->with('error', 'User tidak ditemukan!');
        }
        
        $data = [
            'title' => 'Edit User',
            'user' => [
                'name' => session()->get('admin_name'),
                'username' => session()->get('admin_username')
            ],
            'user_data' => $user,
            'roles' => $this->roleModel->findAll(),
            'validation' => \Config\Services::validation()
        ];
        
        return view('admin/users_edit_view', $data);
    }
    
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
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return redirect()->to(base_url('admin/users'))->with('error', 'User tidak ditemukan!');
        }
        
        // Validasi input
        $rules = [
            'nama' => 'required|min_length[3]|max_length[100]',
            'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username,id_user,' . $id . ']',
            'id_role' => 'required|numeric',
            'status' => 'required|in_list[aktif,nonaktif]',
            'email' => 'permit_empty|valid_email|max_length[300]|is_unique[users.email,id_user,' . $id . ']',
            'nisn' => 'permit_empty|min_length[10]|max_length[20]|is_unique[users.nisn,id_user,' . $id . ']',
            'kelas' => 'permit_empty|max_length[50]',
            'no_hp' => 'permit_empty|min_length[10]|max_length[20]',
            'alamat' => 'permit_empty|max_length[500]',
            'foto_profil' => 'permit_empty|is_image[foto_profil]|mime_in[foto_profil,image/jpg,image/jpeg,image/png]|max_size[foto_profil,2048]'
        ];
        
        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
            $rules['confirm_password'] = 'matches[password]';
        }
        
        // Pesan error dalam bahasa Indonesia
        $customMessages = [
            'nama' => [
                'required' => 'Nama lengkap wajib diisi.',
                'min_length' => 'Nama lengkap minimal 3 karakter.',
                'max_length' => 'Nama lengkap maksimal 100 karakter.'
            ],
            'username' => [
                'required' => 'Username wajib diisi.',
                'min_length' => 'Username minimal 3 karakter.',
                'max_length' => 'Username maksimal 50 karakter.',
                'is_unique' => 'Username sudah digunakan oleh user lain. Silakan pilih username lain.'
            ],
            'password' => [
                'min_length' => 'Password minimal 6 karakter.'
            ],
            'confirm_password' => [
                'matches' => 'Konfirmasi password tidak cocok dengan password.'
            ],
            'id_role' => [
                'required' => 'Role wajib dipilih.',
                'numeric' => 'Role yang dipilih tidak valid.'
            ],
            'status' => [
                'required' => 'Status wajib dipilih.',
                'in_list' => 'Status yang dipilih tidak valid.'
            ],
            'email' => [
                'valid_email' => 'Format email tidak valid.',
                'max_length' => 'Email maksimal 300 karakter.',
                'is_unique' => 'Email sudah terdaftar oleh user lain. Silakan gunakan email lain.'
            ],
            'nisn' => [
                'min_length' => 'NISN/NIP minimal 10 karakter.',
                'max_length' => 'NISN/NIP maksimal 20 karakter.',
                'is_unique' => 'NISN/NIP sudah terdaftar oleh user lain. Silakan periksa kembali.'
            ],
            'kelas' => [
                'max_length' => 'Kelas/Jabatan maksimal 50 karakter.'
            ],
            'no_hp' => [
                'min_length' => 'Nomor HP minimal 10 digit.',
                'max_length' => 'Nomor HP maksimal 20 digit.'
            ],
            'alamat' => [
                'max_length' => 'Alamat maksimal 500 karakter.'
            ],
            'foto_profil' => [
                'is_image' => 'File yang diupload harus berupa gambar.',
                'mime_in' => 'Format gambar harus JPG, JPEG, atau PNG.',
                'max_size' => 'Ukuran gambar maksimal 2 MB.'
            ]
        ];
        
        if (!$this->validate($rules, $customMessages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        // Data untuk update
        $data = [
            'nama' => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'id_role' => $this->request->getPost('id_role'),
            'status' => $this->request->getPost('status'),
            'email' => $this->request->getPost('email'),
            'nisn' => $this->request->getPost('nisn'),
            'kelas' => $this->request->getPost('kelas'),
            'no_hp' => $this->request->getPost('no_hp'),
            'alamat' => $this->request->getPost('alamat')
        ];
        
        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }
    
        // Handle Upload Foto Profil Update
        $file = $this->request->getFile('foto_profil');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            
            // Hapus foto lama jika ada
            if (!empty($user['foto_profil']) && file_exists(ROOTPATH . 'public/' . $user['foto_profil'])) {
                unlink(ROOTPATH . 'public/' . $user['foto_profil']);
            }
    
            $uploadPath = 'uploads/foto_profil/';
            $fullPath = ROOTPATH . 'public/' . $uploadPath;
            
            if (!is_dir($fullPath)) {
                mkdir($fullPath, 0777, true);
            }
    
            $newName = 'user_' . $id . '_' . time() . '.' . $file->getExtension();
            
            if ($file->move($fullPath, $newName)) {
                $imagePath = $uploadPath . $newName;
                $this->resizeImage(ROOTPATH . 'public/' . $imagePath, 300, 300);
                $data['foto_profil'] = $imagePath;
            }
        }
        
        if ($this->userModel->update($id, $data)) {
            $this->logActivity('Mengedit user: ' . $data['nama']);
            return redirect()->to(base_url('admin/users'))->with('success', 'User berhasil diupdate!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate user! Silakan coba lagi.');
        }
    }
    
    public function delete($id)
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
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return redirect()->to(base_url('admin/users'))->with('error', 'User tidak ditemukan!');
        }
        
        if ($user['id_role'] == 1 && $user['username'] == 'admin') {
            return redirect()->to(base_url('admin/users'))->with('error', 'Tidak dapat menghapus admin utama!');
        }
        
        if (session()->get('admin_id') == $id) { // Menggunakan admin_id dari session admin yang benar
            return redirect()->to(base_url('admin/users'))->with('error', 'Tidak dapat menghapus user yang sedang login!');
        }
        
        $db = \Config\Database::connect();
        
        $activeLoans = $db->table('peminjaman')
            ->where('id_user', $id)
            ->whereIn('status', ['menunggu', 'disetujui', 'dipinjam'])
            ->countAllResults();
        
        if ($activeLoans > 0) {
            return redirect()->to(base_url('admin/users'))->with('error', 'User tidak dapat dihapus karena masih memiliki peminjaman aktif!');
        }
        
        $db->table('log_aktivitas')->where('id_user', $id)->update(['id_user' => null]);
        $db->table('peminjaman')->where('id_user', $id)->where('status', 'selesai')->update(['id_user' => null]);
        
        // Hapus foto profil fisik saat user dihapus
        if (!empty($user['foto_profil']) && file_exists(ROOTPATH . 'public/' . $user['foto_profil'])) {
            unlink(ROOTPATH . 'public/' . $user['foto_profil']);
        }

        if ($this->userModel->delete($id)) {
            $roleName = ($user['id_role'] == 1) ? 'Admin' : (($user['id_role'] == 2) ? 'Petugas' : 'Peminjam');
            $this->logActivity('Menghapus user: ' . $user['nama'] . ' (Role: ' . $roleName . ')');
            
            return redirect()->to(base_url('admin/users'))->with('success', 'User berhasil dihapus!');
        } else {
            return redirect()->to(base_url('admin/users'))->with('error', 'Gagal menghapus user!');
        }
    }
    
    public function toggleStatus($id)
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
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return redirect()->to(base_url('admin/users'))->with('error', 'User tidak ditemukan!');
        }
        
        $newStatus = ($user['status'] == 'aktif') ? 'nonaktif' : 'aktif';
        
        if ($this->userModel->update($id, ['status' => $newStatus])) {
            $this->logActivity('Mengubah status user ' . $user['nama'] . ' menjadi ' . $newStatus);
            return redirect()->to(base_url('admin/users'))->with('success', 'Status user berhasil diubah!');
        } else {
            return redirect()->to(base_url('admin/users'))->with('error', 'Gagal mengubah status user!');
        }
    }
    
    private function logActivity($activity)
    {
        $logModel = new \App\Models\Log_model();
        $logModel->insert([
            'id_user' => session()->get('admin_id'),
            'aktivitas' => $activity
        ]);
    }

    // Penambahan method resizeImage dari referensi
    private function resizeImage($path, $width, $height)
    {
        try {
            $image = \Config\Services::image();
            
            $imageInfo = getimagesize($path);
            if (!$imageInfo) {
                return; 
            }
            
            list($currentWidth, $currentHeight) = $imageInfo;
            
            if ($currentWidth > $width || $currentHeight > $height) {
                $image->withFile($path)
                      ->fit($width, $height, 'center')
                      ->save($path);
            }
        } catch (\Exception $e) {
            log_message('error', 'Failed to resize image: ' . $e->getMessage());
        }
    }
    // Method untuk cek username via AJAX
public function checkUsername()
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
    if ($this->request->isAJAX()) {
        $username = $this->request->getPost('username');
        $id = $this->request->getPost('id') ?? null;
        
        $user = $this->userModel->where('username', $username);
        if ($id) {
            $user->where('id_user !=', $id);
        }
        $exists = $user->first();
        
        return $this->response->setJSON([
            'exists' => !empty($exists),
            'valid' => empty($exists),
            'message' => !empty($exists) ? 'Username sudah digunakan' : 'Username tersedia'
        ]);
    }
    return $this->response->setStatusCode(403);
}

// Method untuk cek email via AJAX
public function checkEmail()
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
    if ($this->request->isAJAX()) {
        $email = $this->request->getPost('email');
        $id = $this->request->getPost('id') ?? null;
        
        if (empty($email)) {
            return $this->response->setJSON([
                'exists' => false,
                'valid' => true,
                'message' => ''
            ]);
        }
        
        $user = $this->userModel->where('email', $email);
        if ($id) {
            $user->where('id_user !=', $id);
        }
        $exists = $user->first();
        
        return $this->response->setJSON([
            'exists' => !empty($exists),
            'valid' => empty($exists),
            'message' => !empty($exists) ? 'Email sudah terdaftar' : 'Email tersedia'
        ]);
    }
    return $this->response->setStatusCode(403);
}

// Method untuk cek NISN via AJAX
public function checkNisn()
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
    if ($this->request->isAJAX()) {
        $nisn = $this->request->getPost('nisn');
        $id = $this->request->getPost('id') ?? null;
        
        if (empty($nisn)) {
            return $this->response->setJSON([
                'exists' => false,
                'valid' => true,
                'message' => ''
            ]);
        }
        
        $user = $this->userModel->where('nisn', $nisn);
        if ($id) {
            $user->where('id_user !=', $id);
        }
        $exists = $user->first();
        
        return $this->response->setJSON([
            'exists' => !empty($exists),
            'valid' => empty($exists),
            'message' => !empty($exists) ? 'NISN/NIP sudah terdaftar' : 'NISN/NIP tersedia'
        ]);
    }
    return $this->response->setStatusCode(403);
}



public function bulkDelete()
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
    // Cek request AJAX
    if (!$this->request->isAJAX()) {
        return $this->response->setStatusCode(403);
    }
    
    $ids = $this->request->getJSON()->ids ?? [];
    
    if (empty($ids)) {
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Tidak ada user yang dipilih!'
        ]);
    }
    
    $db = \Config\Database::connect();
    $deleted = 0;
    $failed = 0;
    $failedUsers = [];
    
    foreach ($ids as $userId) {
        $user = $this->userModel->find($userId);
        
        if (!$user) {
            $failed++;
            $failedUsers[] = "User ID {$userId} tidak ditemukan";
            continue;
        }
        
        // Cek admin utama
        if ($user['id_role'] == 1 && $user['username'] == 'admin') {
            $failed++;
            $failedUsers[] = "Tidak dapat menghapus admin utama ({$user['nama']})";
            continue;
        }
        
        // Cek user yang sedang login
        if (session()->get('admin_id') == $userId) {
            $failed++;
            $failedUsers[] = "Tidak dapat menghapus user yang sedang login ({$user['nama']})";
            continue;
        }
        
        // Cek peminjaman aktif
        $activeLoans = $db->table('peminjaman')
            ->where('id_user', $userId)
            ->whereIn('status', ['menunggu', 'disetujui', 'dipinjam'])
            ->countAllResults();
        
        if ($activeLoans > 0) {
            $failed++;
            $failedUsers[] = "{$user['nama']} masih memiliki peminjaman aktif";
            continue;
        }
        
        // Hapus relasi log aktivitas
        $db->table('log_aktivitas')->where('id_user', $userId)->update(['id_user' => null]);
        
        // Update relasi peminjaman yang sudah selesai
        $db->table('peminjaman')->where('id_user', $userId)->where('status', 'selesai')->update(['id_user' => null]);
        
        // Hapus foto profil
        if (!empty($user['foto_profil']) && file_exists(ROOTPATH . 'public/' . $user['foto_profil'])) {
            unlink(ROOTPATH . 'public/' . $user['foto_profil']);
        }
        
        // Hapus user
        if ($this->userModel->delete($userId)) {
            $deleted++;
            $this->logActivity("Menghapus user secara massal: {$user['nama']}");
        } else {
            $failed++;
            $failedUsers[] = "Gagal menghapus {$user['nama']}";
        }
    }
    
    $message = "Berhasil menghapus {$deleted} user.";
    if ($failed > 0) {
        $message .= " Gagal menghapus {$failed} user.";
    }
    
    return $this->response->setJSON([
        'success' => $deleted > 0,
        'message' => $message,
        'deleted' => $deleted,
        'failed' => $failed,
        'failed_users' => $failedUsers
    ]);
}
}