<?php
// controllers/AuthController.php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Company.php';

session_start();

class AuthController
{
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];
            $type = $_POST['type']; // 'employee' or 'company'

            if ($type === 'employee') {
                $userModel = new User();
                $user = $userModel->login($email, $password);
                if ($user) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['full_name'];
                    $_SESSION['user_type'] = 'employee';
                    header('Location: /find%20job/views/employee/dashboard.php');
                    exit;
                }
            } elseif ($type === 'company') {
                $companyModel = new Company();
                $company = $companyModel->login($email, $password);
                if ($company) {
                    $_SESSION['user_id'] = $company['id'];
                    $_SESSION['user_name'] = $company['name'];
                    $_SESSION['user_type'] = 'company';
                    header('Location: /find%20job/views/company/dashboard.php');
                    exit;
                }
            }

            $_SESSION['error'] = "Invalid email or password";
            header('Location: /find%20job/views/login.php');
            exit;
        }
    }

    public function registerEmployee()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullName = $_POST['full_name'];
            $phone = $_POST['phone'];
            $dob = $_POST['dob'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            // File Upload
            $cvFile = '';
            if (isset($_FILES['cv']) && $_FILES['cv']['error'] == 0) {
                $targetDir = __DIR__ . '/../assets/uploads/';
                $fileName = time() . '_' . basename($_FILES['cv']['name']);
                $targetFile = $targetDir . $fileName;
                if (move_uploaded_file($_FILES['cv']['tmp_name'], $targetFile)) {
                    $cvFile = $fileName;
                }
            }

            $userModel = new User();
            if ($userModel->register($fullName, $email, $password, $phone, $dob, $cvFile)) {
                $user = $userModel->login($email, $password); // Auto login
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_type'] = 'employee';
                header('Location: /find%20job/views/employee/dashboard.php');
                exit;
            } else {
                $_SESSION['error'] = "Registration failed";
                header('Location: /find%20job/views/signup_employee.php');
                exit;
            }
        }
    }

    public function registerCompany()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['company_name'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            $companyModel = new Company();
            if ($companyModel->register($name, $email, $password)) {
                $company = $companyModel->login($email, $password); // Auto login
                $_SESSION['user_id'] = $company['id'];
                $_SESSION['user_name'] = $company['name'];
                $_SESSION['user_type'] = 'company';
                header('Location: /find%20job/views/company/dashboard.php');
                exit;
            } else {
                $_SESSION['error'] = "Registration failed";
                header('Location: /find%20job/views/signup_company.php');
                exit;
            }
        }
    }

    public function logout()
    {
        session_destroy();
        header('Location: /find%20job/index.php');
        exit;
    }
}

// Simple router logic for handling actions
if (isset($_GET['action'])) {
    $auth = new AuthController();
    switch ($_GET['action']) {
        case 'login':
            $auth->login();
            break;
        case 'register_employee':
            $auth->registerEmployee();
            break;
        case 'register_company':
            $auth->registerCompany();
            break;
        case 'logout':
            $auth->logout();
            break;
    }
}
?>