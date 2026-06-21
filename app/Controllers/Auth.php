<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        // Redirect to dashboard if already logged in
        if (session()->get('isLoggedIn')) {
            if (session()->get('role') === 'user' && session()->get('is_verified') == 0) {
                return redirect()->to('/auth/activate');
            }
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function login()
    {
        $session = session();
        $model = new UserModel();

        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        $user = $model->where('username', $username)->first();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $session->set([
                    'id'         => $user['id'],
                    'username'   => $user['username'],
                    'role'       => $user['role'],
                    'isLoggedIn' => true,
                    'is_verified' => $user['is_verified'] ?? 1,
                ]);

                if ($user['role'] === 'user' && isset($user['is_verified']) && $user['is_verified'] == 0) {
                    return redirect()->to('/auth/activate');
                }

                return redirect()->to('/dashboard');
            } else {
                $session->setFlashdata('msg', 'Password salah!');
                return redirect()->to('/auth');
            }
        } else {
            $session->setFlashdata('msg', 'Username tidak ditemukan!');
            return redirect()->to('/auth');
        }
    }

    public function activateView()
    {
        $session = session();
        // Redirect to dashboard if logged in and already verified
        if ($session->get('isLoggedIn') && $session->get('is_verified') == 1) {
            return redirect()->to('/dashboard');
        }
        return view('auth/activate');
    }

    public function activateProcess()
    {
        $session = session();
        $model = new UserModel();
        
        $token = trim($this->request->getVar('token'));
        $username = trim($this->request->getVar('username'));
        
        $userId = $session->get('id');
        if ($userId) {
            $user = $model->find($userId);
        } else if ($username) {
            $user = $model->where('username', $username)->first();
        } else {
            $session->setFlashdata('msg', 'Silakan masukkan username Anda.');
            return redirect()->to('/auth/activate');
        }

        if ($user) {
            if (!empty($user['token']) && $user['token'] === $token) {
                $model->update($user['id'], ['is_verified' => 1]);
                
                // If currently logged in as this user, update session
                if ($session->get('id') == $user['id']) {
                    $session->set('is_verified', 1);
                    $session->setFlashdata('pesan', 'Akun Anda berhasil diaktivasi! Silakan berikan hak suara Anda.');
                    return redirect()->to('/vote');
                } else {
                    $session->setFlashdata('pesan', 'Akun ' . $user['username'] . ' berhasil diaktivasi! Silakan login.');
                    return redirect()->to('/auth');
                }
            } else {
                $session->setFlashdata('msg', 'Token / PIN aktivasi tidak valid!');
                return redirect()->to('/auth/activate');
            }
        } else {
            $session->setFlashdata('msg', 'Username tidak ditemukan!');
            return redirect()->to('/auth/activate');
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/auth');
    }
}
