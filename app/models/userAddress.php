<?php 
class UserAddress {
    private $pdo;
    private $tablename = "userAddresses";

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function save_address($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO {$this->tablename} (user_id, address_line, ward, district, city) 
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['user_id'],
            $data['address_line'],
            $data['ward'],
            $data['district'],
            $data['city']
        ]);
    }

    public function updateAddress($data) {
        $stmt = $this->pdo->prepare("
            UPDATE {$this->tablename} 
            SET address_line = ?, ward = ?, district = ?, city = ?
            WHERE address_id = ? AND user_id = ?
        ");
        return $stmt->execute([
            $data['address_line'],
            $data['ward'],
            $data['district'],
            $data['city'],
            $data['address_id'],
            $data['user_id']
        ]);
    }

    public function deleteAddress($data) {
        $stmt = $this->pdo->prepare("
            DELETE FROM {$this->tablename} 
            WHERE user_id = ? AND address_id = ?
        ");
        return $stmt->execute([
            $data['user_id'],
            $data['address_id']
        ]);
    }

      public function setDefaultAddress($userId, $addressId) {
            $stmt = $this->pdo->prepare("UPDATE {$this->tablename} SET is_default = 0 WHERE user_id = ?");
            $stmt->execute([$userId]);

            $stmt = $this->pdo->prepare("UPDATE {$this->tablename} SET is_default = 1 WHERE user_id = ? AND address_id = ?");
            $stmt->execute([$userId, $addressId]);

            return $stmt->rowCount() > 0;
    }

    public function getAddressByUserId($userId) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM {$this->tablename} WHERE user_id = ?
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
