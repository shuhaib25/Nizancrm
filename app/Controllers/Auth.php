<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/admin/dashboard');
        }
        return view('auth/login');
    }

    public function login()
    {
        $session = session();
        $db = \Config\Database::connect();
        
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $query = $db->table('users')->where('username', $username)->get();
        $user = $query->getRowArray();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $ses_data = [
                    'id'       => $user['id'],
                    'username' => $user['username'],
                    'role'     => $user['role'],
                    'isLoggedIn' => true
                ];
                $session->set($ses_data);
                return redirect()->to('/admin/dashboard');
            }
        }
        
        return redirect()->back()->withInput()->with('error', 'Invalid Credentials');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth');
    }
}
