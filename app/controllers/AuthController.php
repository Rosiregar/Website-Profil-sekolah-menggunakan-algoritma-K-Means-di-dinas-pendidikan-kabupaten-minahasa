<?php
declare(strict_types=1);

namespace AppControllers;

use AppCore\Controller;

class AuthController extends Controller
{
    public function login(): void
    {
        if (!empty($_SESSION['user'])) {
            $this->redirect('Dashboard/index');
            return;
        }

        if (is_post()) {
			$email = strtolower(trim($_POST['email'] ?? ''));
            $password = $_POST['password'] ?? '';
            $token = $_POST['csrf_token'] ?? '';

            if (!check_csrf($token)) {
                $error = 'Token tidak valid.';
                $this->view('auth/login', compact('error'));
                return;
            }

			$userModel = $this->model('User');
			$user = $userModel->findByEmail($email);
			// Plaintext password comparison (no hashing)
			if ($user && isset($user['password_hash']) && $password === $user['password_hash']) {
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'email' => $user['email'],
                    'name' => $user['name'],
                ];
                $this->redirect('Dashboard/index');
                return;
            }
            $error = 'Email atau password salah.';
            $this->view('auth/login', compact('error'));
            return;
        }

		$this->view('auth/login', [], 'auth');
    }

    public function registerAdmin(): void
    {
        if (!empty($_SESSION['user'])) {
            $this->redirect('Dashboard/index');
            return;
        }

        if (is_post()) {
            $name = trim($_POST['name'] ?? '');
            $email = strtolower(trim($_POST['email'] ?? ''));
            $password = $_POST['password'] ?? '';
            $token = $_POST['csrf_token'] ?? '';

            if (!check_csrf($token)) {
				$error = 'Token tidak valid.';
				$this->view('auth/register_admin', compact('error'), 'auth');
                return;
            }

            if ($name === '' || $email === '' || $password === '') {
				$error = 'Semua field wajib diisi.';
				$this->view('auth/register_admin', compact('error'), 'auth');
                return;
            }

            $userModel = $this->model('User');
            // Plaintext password per permintaan
            $ok = $userModel->createAdmin($name, $email, $password);
            if ($ok) {
                $this->redirect('Auth/login');
                return;
            }

			$error = 'Gagal menambah admin. Email mungkin sudah terdaftar.';
			$this->view('auth/register_admin', compact('error'), 'auth');
            return;
        }

		$this->view('auth/register_admin', [], 'auth');
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        session_destroy();
        $this->redirect('Auth/login');
    }
}


