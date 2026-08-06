<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session   = session();
    }

    public function login()
    {
        if ($this->session->has('user_id')) {
            return redirect()->to('/dashboard');
        }

        if (strtolower($this->request->getMethod()) === 'post') {
            $email    = trim($this->request->getPost('email'));
            $password = $this->request->getPost('password');

            $user = $this->userModel->getUserByEmail($email);

            if (!$user) {
                return redirect()->back()->withInput()->with('error', 'Email tidak terdaftar!');
            }

            if (!$this->userModel->verifyPassword($password, $user['password'])) {
                return redirect()->back()->withInput()->with('error', 'Password yang Anda masukkan salah!');
            }

            $sessionData = [
                'user_id'    => $user['id'],
                'user_name'  => $user['name'],
                'user_email' => $user['email'],
                'logged_in'  => true,
            ];
            $this->session->set($sessionData);

            return redirect()->to('/dashboard')->with('success', 'Selamat datang kembali, ' . $user['name'] . '! 🌸');
        }

        return view('auth/login');
    }

    public function register()
    {
        if ($this->session->has('user_id')) {
            return redirect()->to('/dashboard');
        }

        if (strtolower($this->request->getMethod()) === 'post') {
            $name     = trim($this->request->getPost('name'));
            $email    = trim($this->request->getPost('email'));
            $password = $this->request->getPost('password');
            $confirm  = $this->request->getPost('password_confirm');

            if ($password !== $confirm) {
                return redirect()->back()->withInput()->with('error', 'Konfirmasi password tidak cocok!');
            }

            // Check email exist
            if ($this->userModel->getUserByEmail($email)) {
                return redirect()->back()->withInput()->with('error', 'Email sudah terdaftar, silakan gunakan email lain!');
            }

            $user = [
                'name'         => $name,
                'email'        => $email,
                'password'     => $password,
                'phone'        => $this->request->getPost('phone'),
                'organization' => 'FloraPalma Manager',
            ];

            $userId = $this->userModel->createUser($user);

            if ($userId) {
                $this->session->set([
                    'user_id'    => $userId,
                    'user_name'  => $name,
                    'user_email' => $email,
                    'logged_in'  => true,
                ]);

                return redirect()->to('/dashboard')->with('success', 'Pendaftaran akun berhasil! Selamat datang di FloraPalma ✨');
            } else {
                return redirect()->back()->withInput()->with('error', 'Gagal mendaftarkan akun. Coba lagi.');
            }
        }

        return view('auth/register');
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to('/auth/login')->with('success', 'Anda telah berhasil logout.');
    }
}
