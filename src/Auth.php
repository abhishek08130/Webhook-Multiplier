<?php
class Auth {
    private $config;
    
    public function __construct($config) {
        $this->config = $config;
    }
    
    public function checkLogin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true;
    }
    
    public function login($username, $password) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if ($username === $this->config['admin_username'] && $password === $this->config['admin_password']) {
            $_SESSION['loggedin'] = true;
            return true;
        }
        return false;
    }
    
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
    }
}
