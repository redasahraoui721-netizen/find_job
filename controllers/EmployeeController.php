<?php
// controllers/EmployeeController.php
require_once __DIR__ . '/../models/Job.php';
require_once __DIR__ . '/../models/Application.php';
require_once __DIR__ . '/../models/User.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'employee') {
    header('Location: /find%20job/views/login.php');
    exit;
}

class EmployeeController
{
    public function dashboard()
    {
        $jobModel = new Job();
        $search = $_GET['search'] ?? '';
        $jobs = $jobModel->getAllJobs($search);

        // For profile pic placeholder, just use a static image or FA icon in view

        include __DIR__ . '/../views/employee/dashboard.php';
    }

    public function showCompanyDetails($jobId)
    {
        $jobModel = new Job();
        $job = $jobModel->getJobById($jobId);
        if (!$job) {
            header('Location: dashboard.php');
            exit;
        }
        include __DIR__ . '/../views/employee/company_details.php';
    }

    public function apply()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $jobId = $_POST['job_id'];
            $userId = $_SESSION['user_id'];

            $appModel = new Application();
            if ($appModel->apply($jobId, $userId)) {
                $_SESSION['success'] = "Your job application has been sent successfully";
            } else {
                $_SESSION['error'] = "You have already applied for this job or an error occurred.";
            }

            header("Location: /find%20job/controllers/EmployeeController.php?action=details&id=$jobId");
            exit;
        }
    }
}

// Router
if (isset($_GET['action'])) {
    $controller = new EmployeeController();
    switch ($_GET['action']) {
        case 'dashboard':
            $controller->dashboard();
            break;
        case 'details':
            $controller->showCompanyDetails($_GET['id']);
            break;
        case 'apply':
            $controller->apply();
            break;
        default:
            $controller->dashboard();
    }
} else {
    // Default to dashboard if accessed directly or cleanly
    $controller = new EmployeeController();
    $controller->dashboard();
}
?>