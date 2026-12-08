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
            return redirect()->to('products');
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
                ->with('login_error', 'email atau password salah');
        }

        $user = (new UserModel())
            ->where('email', $this->request->getPost('email'))
            ->first();

        if ($user && password_verify($this->request->getPost('password'), $user['password'])) {
            session()->regenerate();
            session()->set('user', [
                'id'    => $user['id'],
                'name'  => $user['name'],
                'email' => $user['email'],
                'role'  => $user['role'],
            ]);

            return redirect()->to('products');
        }

        return redirect()->back()->withInput()
            ->with('login_error', 'email atau password salah');
    }

    // logout
    public function logout()
    {
        session()->destroy();

        return redirect()->to('/');
    }
}
