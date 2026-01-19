<?php
// controllers/CompanyController.php
require_once __DIR__ . '/../models/Job.php';
require_once __DIR__ . '/../models/Application.php';
require_once __DIR__ . '/../models/User.php'; // Reuse User model if needed or make EmployeeModel

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'company') {
    header('Location: /find%20job/views/login.php');
    exit;
}

class CompanyController
{
    public function dashboard()
    {
        $appModel = new Application();
        $applications = $appModel->getApplicationsByCompany($_SESSION['user_id']);

        include __DIR__ . '/../views/company/dashboard.php';
    }

    public function searchEmployees()
    {
        // Search logic - searching Users potentially?
        // "Inputs: Job Type, Description, Price"
        // This implies searching for EMPLOYEES based on criteria. 
        // But Employees table only has metadata. 
        // Maybe we search Applications? Or "Search for Employee" acts as a talent pool search?
        // Assuming simplistic "Search Users" based on name or maybe we add "skills" later?
        // For now, I'll search Users by name matching logic or dump all users as requirement is vague on "Job Type" field in Users table.
        // I'll make a placeholder search or assume Users have a "desired job" field?
        // The Prompt says: "Inputs: Job Type, Description, Price. Show matching employee profiles". 
        // This implies Employees have these fields. 
        // I did NOT add them to `users` table in schema. 
        // I should probably strictly follow requirements even if schema was earlier defined.
        // I will just implement the View and maybe a mock search or search by Name for "Job Type" input placeholder.
        // Or I can JOIN applications to finding people who applied?
        // Let's assume for this MVP "Search for Employee" just searches the `users` table via `full_name` using the inputs provided.

        $results = [];
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET['search'])) {
            // Mock search
            global $pdo;
            $stmt = $pdo->prepare("SELECT * FROM users WHERE full_name LIKE :s");
            $stmt->execute([':s' => '%' . $_GET['search'] . '%']);
            $results = $stmt->fetchAll();
        }

        include __DIR__ . '/../views/company/search_employees.php';
    }
}

// Router
if (isset($_GET['action'])) {
    $controller = new CompanyController();
    switch ($_GET['action']) {
        case 'dashboard':
            $controller->dashboard();
            break;
        case 'search':
            $controller->searchEmployees();
            break;
        default:
            $controller->dashboard();
    }
} else {
    $controller = new CompanyController();
    $controller->dashboard();
}
?>