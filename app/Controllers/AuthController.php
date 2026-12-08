<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    protected $helpers = ['url', 'form', 'security'];

    // halaman login
    public function showLogin()
    {
        // kalau sudah login, langsung ke produk
        if (session()->get('user')) {
            return redirect()->to(base_url('products'));
        }

        return view('login');
    }

    // proses login
    public function login()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('login_error', 'Email atau password salah.');
        }

        $user = (new UserModel())
            ->where('email', $this->request->getPost('email'))
            ->first();

        if ($user && password_verify($this->request->getPost('password'), $user['password'])) {
            session()->regenerate();

            // Menyimpan data user dalam bentuk array ke session 'user'
            session()->set('user', [
                'id'    => $user['id'],
                'name'  => $user['name'],
                'email' => $user['email'],
                'role'  => $user['role'], // Contoh isi: 'admin' atau 'staff'
            ]);

            return redirect()->to(base_url('products'));
        }

        return redirect()->back()->withInput()
            ->with('login_error', 'Email atau password salah.');
    }

    // logout
    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('/'));
    }
}
