<?php
declare(strict_types=1);

namespace AppControllers;

use AppCore\Controller;

class UsersController extends Controller
{
    private function guard(): void
    {
        if (empty($_SESSION['user'])) {
            $this->redirect('Auth/login');
        }
    }

    public function index(): void
    {
        $this->guard();
        $userModel = $this->model('User');
        $users = $userModel->listAll();
        $this->view('dashboard/users', [
            'users' => $users,
            'title' => 'Pengguna',
        ]);
    }

    public function create(): void
    {
        $this->guard();
        if (is_post()) {
            $token = $_POST['csrf_token'] ?? '';
            if (!check_csrf($token)) {
                $error = 'Token tidak valid.';
                $this->view('dashboard/user_create', compact('error'));
                return;
            }
            $name = trim($_POST['name'] ?? '');
            $email = strtolower(trim($_POST['email'] ?? ''));
            $password = $_POST['password'] ?? '';
            if ($name === '' || $email === '' || $password === '') {
                $error = 'Semua field wajib diisi.';
                $this->view('dashboard/user_create', compact('error'));
                return;
            }
            $userModel = $this->model('User');
            $ok = $userModel->createUser($name, $email, $password);
            if ($ok) {
                $this->redirect('Users/index?created=1');
                return;
            }
            $error = 'Gagal menambah pengguna. Email mungkin sudah digunakan.';
            $this->view('dashboard/user_create', compact('error'));
            return;
        }
        $this->view('dashboard/user_create');
    }
}



