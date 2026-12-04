<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (is_admin()) {
            redirect('admin');
        }
        $this->view('auth.admin-login');
    }

    public function login(): void
    {
        $username = trim((string)$this->input('username'));
        $password = (string)$this->input('password');

        $stmt = Database::pdo()->prepare('SELECT * FROM admin_users WHERE username = ?');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id']   = (int)$admin['id'];
            $_SESSION['admin_name'] = $admin['username'];
            flash('success', 'Welcome back, ' . $admin['username'] . '!');
            redirect('admin');
        }

        flash('error', 'Invalid username or password.');
        redirect('admin/login');
    }

    public function logout(): void
    {
        unset($_SESSION['admin_id'], $_SESSION['admin_name']);
        flash('success', 'You have been logged out.');
        redirect('admin/login');
    }
}
