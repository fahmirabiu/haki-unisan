<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    protected UserModel $userModel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $session = session();

        if ($session->get('isLoggedIn')) {
            return redirect()->to(dashboard_url($session->get('role')));
        }

        return redirect()->to('/login');
    }

    public function login()
    {
        return view('auth/login', [
            'title' => 'Login - HAKI UIG',
        ]);
    }

    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $user     = $this->userModel->findByEmail($email);

        if ($user === null || ! password_verify($password, $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email atau password salah.');
        }

        session()->set([
            'isLoggedIn' => true,
            'user_id'    => $user['id'],
            'nama'       => $user['nama'],
            'email'      => $user['email'],
            'role'       => $user['role'],
            'nim_nidn'   => $user['nim_nidn'],
        ]);

        return redirect()->to(dashboard_url($user['role']))
            ->with('success', 'Selamat datang, ' . $user['nama'] . '!');
    }

    public function register()
    {
        return view('auth/register', [
            'title' => 'Registrasi - HAKI UIG',
        ]);
    }

    public function attemptRegister()
    {
        $rules = [
            'nama'            => 'required|min_length[3]|max_length[100]',
            'email'           => 'required|valid_email|is_unique[users.email]',
            'password'        => 'required|min_length[6]',
            'password_confirm'=> 'required|matches[password]',
            'role'            => 'required|in_list[dosen,mahasiswa]',
            'nim_nidn'        => 'required|min_length[5]|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->userModel->insert([
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'role'     => $this->request->getPost('role'),
            'nim_nidn' => $this->request->getPost('nim_nidn'),
        ]);

        return redirect()->to('/login')
            ->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')
            ->with('success', 'Anda telah berhasil logout.');
    }
}
