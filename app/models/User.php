<?php
// app/models/User.php

class User {
    private $_db;

    public function __construct() {
        $this->_db = Database::getInstance()->getConnection();
    }

    public function findUserByEmail($email) {
        $stmt = $this->_db->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute([':email' => $email]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }
    
    public function findAdminByEmailOrUsername($emailOrUsername) {
        $stmt = $this->_db->prepare('SELECT * FROM admins WHERE email = :email OR username = :username');
        $stmt->execute([':email' => $emailOrUsername, ':username' => $emailOrUsername]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function register($data) {
        $stmt = $this->_db->prepare(
            'INSERT INTO users (firstname, lastname, email, password, dob, gender, nationality, country, city, address, mobile) 
             VALUES (:firstname, :lastname, :email, :password, :dob, :gender, :nationality, :country, :city, :address, :mobile)'
        );

        // Hash password
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

        if ($stmt->execute($data)) {
            return true;
        } else {
            return false;
        }
    }

    public function login($email, $password) {
        // First, check if it's an admin
        $admin = $this->findAdminByEmailOrUsername($email);
        if ($admin && password_verify($password, $admin->password)) {
            if (!$admin->is_active) {
                return 'admin_deactivated';
            }
            // Update last login
            $stmt = $this->_db->prepare('UPDATE admins SET last_login = NOW() WHERE admin_id = ?');
            $stmt->execute([$admin->admin_id]);
            return ['type' => 'admin', 'data' => $admin];
        }

        // If not admin, check user
        $user = $this->findUserByEmail($email);

        if ($user && password_verify($password, $user->password)) {
            return ['type' => 'user', 'data' => $user];
        }

        return false;
    }

    public function lastInsertId() {
        return $this->_db->lastInsertId();
    }
}
?>