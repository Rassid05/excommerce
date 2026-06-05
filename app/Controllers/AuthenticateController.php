<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class AuthenticateController extends BaseController
{
    public function index()
    {
            if (session()->get('logged_in')) {
            return redirect()->to('/');
        }
        return view('login');
    }

    public function loginProcess()
    {
        $session = session();
        $userModel = new \App\Models\UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $userModel->where('email', $email)->first();

        if ($user) {
            if (password_verify($password, $user['password'])) {

                $session->set([
                    'user_id' => $user['id'],
                    'nama'    => $user['nama_lengkap'],
                    'email'   => $user['email'],
                    'role'    => $user['role'],
                    'logged_in' => true
                ]);

                // redirect berdasarkan role
                if ($user['role'] == 'super_admin' || $user['role'] == 'admin') {
                    return redirect()->to('/dashboard');
                } else {
                    return redirect()->to('/');
                }

            } else {
                return redirect()->back()->with('error', 'Password salah');
            }
        } else {
            return redirect()->back()->with('error', 'Email tidak ditemukan');
        }
    }

    public function logout()
    {
        session()->destroy(); // hapus semua session
        return redirect()->to('/login')->with('success', 'Berhasil logout');
    }

    public function register()
    {
         return view('register');
    }

    public function process()
    {
        $nama   = $this->request->getPost('nama_lengkap');
        $email  = $this->request->getPost('email');
        $pass   = $this->request->getPost('password');
        $confirm= $this->request->getPost('confirm_password');

        if ($pass !== $confirm) {
            return redirect()->back()->with('error', 'Password tidak sama');
        }

        $data = [
            'nama_lengkap' => $nama,
            'email'        => $email,
            'password'     => password_hash($pass, PASSWORD_DEFAULT),
            'role'         => 'user'
        ];

        (new \App\Models\UserModel())->insert($data);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil');
    }
}
