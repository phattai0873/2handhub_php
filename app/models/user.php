<?php

class User {

    private $pdo;
    private $tablename = 'users';

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM users");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public function getUserByUsername($username) {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->tablename} WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    public function getUserByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(); // trả về mảng assoc hoặc false nếu không tồn tại
    }

    public function getUserById($id) {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM {$this->tablename}
            LEFT JOIN userAddresses 
                ON {$this->tablename}.user_id = userAddresses.user_id
            WHERE {$this->tablename}.user_id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getUserByUsernameOrEmail($input) {
        $sql = "SELECT * FROM users WHERE username = :input OR email = :input LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['input' => $input]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateUserInfo($userId, $fullname, $phone, $email) {
        $sql = "UPDATE users SET fullname = ?, phone = ?, email = ? WHERE user_id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$fullname, $phone, $email, $userId]);
    }

    public function getUserAddresses($userId) {
        $stmt = $this->pdo->prepare("
            SELECT * 
            FROM userAddresses
            WHERE user_id = ?
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createUser($data) {
        $hashedPassword = password_hash($data['password'], PASSWORD_BCRYPT);
        $stmt = $this->pdo->prepare("INSERT INTO {$this->tablename} (username,fullname, password, email, phone,role_id) VALUES (?, ?,?, ?, ?, ?)");
        return $stmt->execute([
            $data['username'],
            $data['fullname'],
            $hashedPassword,
            $data['email'],
            $data['phone'],
            $data['role_id']
        ]);
    }
    
    public function update($id, $data) {
        $sql = "UPDATE users SET username=?, fullname=?, email=?, phone=?, role_id=?";
        $params = [
            $data['username'],
            $data['fullname'],
            $data['email'],
            $data['phone'],
            $data['role_id']
        ];

        if (!empty($data['password'])) {
            $sql .= ", password=?";
            $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        $sql .= " WHERE user_id=?";
        $params[] = $id;

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE user_id = ?");
        return $stmt->execute([$id]);
    }
}