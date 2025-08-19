<?php
    
class PaymentMethods {
    
    private $paymentModel;
    private $tablename = 'PaymentMethods';
    public function __construct($pdo) {
        $this->paymentModel = $pdo;
    }

    public function get_payment_methods() {
        $stmt = $this->paymentModel->prepare("SELECT * FROM {$this->tablename}");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addPaymentMethod($method_name) {
        $stmt = $this->paymentModel->prepare("INSERT INTO {$this->tablename} (method_name) VALUES (?)");
        return $stmt->execute([$method_name]);
    }

    public function updatePaymentMethod($id, $method_name) {
        $stmt = $this->paymentModel->prepare("UPDATE {$this->tablename} SET method_name = ? WHERE id = ?");
        return $stmt->execute([$method_name, $id]);
    }

    public function deletePaymentMethod($id) {
        $stmt = $this->paymentModel->prepare("DELETE FROM {$this->tablename} WHERE id = ?");
        return $stmt->execute([$id]);
    }
}