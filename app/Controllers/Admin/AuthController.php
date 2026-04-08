<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminUserModel;

class AuthController extends BaseController
{
    public function login(): string
    {
        // If already logged in, redirect to dashboard
        if (session()->get('admin_logged_in')) {
            return redirect()->to('/admin/dashboard');
        }

        return view('admin/login');
    }

    public function loginPost()
    {
        $rules = [
            'identifier' => 'required',
            'password'   => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $identifier = $this->request->getPost('identifier');
        $password   = $this->request->getPost('password');

        $model = new AdminUserModel();
        $user  = $model->findByUsernameOrEmail($identifier);

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Username/email atau password salah.');
        }

        // Store session
        session()->set([
            'admin_logged_in' => true,
            'admin_id'        => $user['id'],
            'admin_username'  => $user['username'],
        ]);

        return redirect()->to('/admin/dashboard')
                         ->with('success', 'Selamat datang, ' . $user['username'] . '!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin/login')
                         ->with('success', 'Anda telah berhasil logout.');
    }
}
