<?php
namespace App\Helpers;

class Auth {
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }

    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public static function login($username, $password) {
        // Assuming you have a User model to handle database interactions
        $userModel = new \App\Models\User();
        $user = $userModel->findByUsername($username);

        if ($user && self::verifyPassword($password, $user->password)) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['role'] = $user->role_id;
            return true;
        }
        return false;
    }

    public static function logout() {
        session_unset();
        session_destroy();
    }

    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public static function checkRole($role) {
        return isset($_SESSION['role']) && $_SESSION['role'] === $role;
    }

    public static function redirectIfNotLoggedIn($redirectUrl = 'login.php') {
        if (!self::isLoggedIn()) {
            header("Location: $redirectUrl");
            exit();
        }
    }
}