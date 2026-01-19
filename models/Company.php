<?php
// models/Company.php
require_once __DIR__ . '/../config/db.php';

class Company
{
    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function register($name, $email, $password, $description = '')
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("INSERT INTO companies (name, email, password, description) VALUES (:name, :email, :password, :description)");
        return $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':password' => $hashedPassword,
            ':description' => $description
        ]);
    }

    public function login($email, $password)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM companies WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $company = $stmt->fetch();

        if ($company && password_verify($password, $company['password'])) {
            return $company;
        }
        return false;
    }
}
?>