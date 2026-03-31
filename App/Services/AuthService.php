<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Admin;
use App\Models\RegularUser;
use PDO;

class AuthService
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function register($name, $email, $password, $role)
    {
        $check = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            return "Email already exists.";
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare(
            "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)"
        );

        $stmt->execute([$name, $email, $hashedPassword, $role]);

        return "Registration successful.";
    }

    public function authenticate($email, $password)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return false;
        }

        if ($user['role'] === 'admin') {
            $userObject = new Admin(
                $user['id'],
                $user['name'],
                $user['email'],
                $user['password'],
                $user['role']
            );
        } else {
            $userObject = new RegularUser(
                $user['id'],
                $user['name'],
                $user['email'],
                $user['password'],
                $user['role']
            );
        }

        if ($userObject->login($email, $password)) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ];
            return true;
        }

        return false;
    }

    public function logout()
    {
        if (isset($_SESSION['user'])) {
            unset($_SESSION['user']);
        }

        session_destroy();
    }
}