<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        // Jika sudah login, redirect ke dashboard
        if (session()->has('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        $data = [
            'title' => 'Login - Sistem LKPM'
        ];

        return view('auth/login', $data);
    }

    public function doLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Validasi input
        $validation = \Config\Services::validation();
        $validation->setRules([
            'username' => 'required|min_length[3]',
            'password' => 'required|min_length[6]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', 'Username dan password harus diisi')->withInput();
        }

        // Hardcoded credentials (untuk single user)
        // Dalam production, sebaiknya di-hash dan disimpan di database
        $validUsername = 'admin'; // Ganti sesuai kebutuhan
        $validPassword = 'admin123'; // Ganti dengan password yang di-hash

        if ($username === $validUsername && $password === $validPassword) {
            // Set session
            $sessionData = [
                'isLoggedIn' => true,
                'username' => $username,
                'loginTime' => time()
            ];

            session()->set($sessionData);

            return redirect()->to('/dashboard')->with('success', 'Login berhasil');
        } else {
            return redirect()->back()->with('error', 'Username atau password salah')->withInput();
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Logout berhasil');
    }
}