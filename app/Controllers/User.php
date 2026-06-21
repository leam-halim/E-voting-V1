<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;

class User extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        // Admin only
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard');
        }

        $keyword = $this->request->getVar('keyword');
        if ($keyword) {
            $users = $this->userModel->like('username', $keyword);
        } else {
            $users = $this->userModel;
        }

        $data = [
            'title'   => 'Manajemen User',
            'users'   => $users->paginate(10, 'users'),
            'pager'   => $this->userModel->pager,
            'keyword' => $keyword,
        ];

        return view('user/index', $data);
    }

    public function create()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard');
        }

        $data = [
            'title'      => 'Tambah User',
            'validation' => \Config\Services::validation(),
        ];

        return view('user/form', $data);
    }

    public function store()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard');
        }

        if (!$this->validate([
            'username' => 'required|min_length[3]|is_unique[users.username]',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[admin,user]',
        ])) {
            return redirect()->to('/user/create')->withInput();
        }

        $role = $this->request->getVar('role');
        $isVerified = ($role === 'admin') ? 1 : 0;
        $token = ($role === 'user') ? 'VOTE-' . strtoupper(bin2hex(random_bytes(3))) : null;

        $this->userModel->save([
            'username'    => $this->request->getVar('username'),
            'password'    => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
            'role'        => $role,
            'is_verified' => $isVerified,
            'token'       => $token,
        ]);

        session()->setFlashdata('pesan', 'User berhasil ditambahkan.' . ($token ? ' Token aktivasi: ' . $token : ''));
        return redirect()->to('/user');
    }

    public function edit($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard');
        }

        $data = [
            'title'      => 'Ubah User',
            'validation' => \Config\Services::validation(),
            'user'       => $this->userModel->find($id),
        ];

        return view('user/form', $data);
    }

    public function update($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard');
        }

        $rules = [
            'username' => "required|min_length[3]|is_unique[users.username,id,{$id}]",
            'role'     => 'required|in_list[admin,user]',
        ];

        $password = $this->request->getVar('password');
        if (!empty($password)) {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->to('/user/edit/' . $id)->withInput();
        }

        $updateData = [
            'username' => $this->request->getVar('username'),
            'role'     => $this->request->getVar('role'),
        ];

        if (!empty($password)) {
            $updateData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $updateData);

        session()->setFlashdata('pesan', 'User berhasil diubah.');
        return redirect()->to('/user');
    }

    public function delete($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard');
        }

        // Prevent admin from deleting their own account
        if ($id == session()->get('id')) {
            session()->setFlashdata('pesan', 'Tidak bisa menghapus akun yang sedang digunakan!');
            return redirect()->to('/user');
        }

        $this->userModel->delete($id);
        session()->setFlashdata('pesan', 'User berhasil dihapus.');
        return redirect()->to('/user');
    }

    public function verifyAccount($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard');
        }

        $user = $this->userModel->find($id);
        if ($user) {
            $this->userModel->update($id, ['is_verified' => 1]);
            session()->setFlashdata('pesan', 'Akun ' . esc($user['username']) . ' berhasil diverifikasi.');
        }

        return redirect()->to('/user');
    }

    public function generateToken($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard');
        }

        $user = $this->userModel->find($id);
        if ($user) {
            $newToken = 'VOTE-' . strtoupper(bin2hex(random_bytes(3)));
            $this->userModel->update($id, [
                'token' => $newToken,
                'is_verified' => 0
            ]);
            session()->setFlashdata('pesan', 'Token aktivasi baru berhasil dibuat untuk ' . esc($user['username']) . ': ' . $newToken);
        }

        return redirect()->to('/user');
    }
}
