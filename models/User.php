<?php
// models/User.php
require_once __DIR__ . '/../config/db.php';

class User
{
    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function register($fullName, $email, $password, $phone, $dob, $cvFile)
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        // Using the stored procedure as required
        $stmt = $this->pdo->prepare("CALL sp_register_employee(:full_name, :email, :password, :phone, :dob, :cv_file)");
        return $stmt->execute([
            ':full_name' => $fullName,
            ':email' => $email,
            ':password' => $hashedPassword,
            ':phone' => $phone,
            ':dob' => $dob,
            ':cv_file' => $cvFile
        ]);
    }

    public function login($email, $password)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function getNotificationCount($userId, $isCompany = false)
    {
        // Use the SQL Function
        $stmt = $this->pdo->prepare("SELECT fn_count_notifications(:uid, :is_comp) as count");
        $stmt->execute([':uid' => $userId, ':is_comp' => $isCompany]);
        return $stmt->fetchColumn();
    }
}
?>