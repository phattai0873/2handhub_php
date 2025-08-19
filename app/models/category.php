<?php

class Category{

    private $pdo;
    private $tablename = 'categories';

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function all() {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->tablename}");
        $stmt->execute();
        return $stmt->fetchAll();
    }

}