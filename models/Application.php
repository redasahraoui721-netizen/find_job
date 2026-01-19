<?php
// models/Application.php
require_once __DIR__ . '/../config/db.php';

class Application
{
    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function apply($jobId, $userId)
    {
        // Check if already applied
        $stmt = $this->pdo->prepare("SELECT * FROM applications WHERE job_id = :jid AND user_id = :uid");
        $stmt->execute([':jid' => $jobId, ':uid' => $userId]);
        if ($stmt->fetch()) {
            return false; // Already applied
        }

        // Use Stored Procedure as required
        $stmt = $this->pdo->prepare("CALL sp_apply_job(:jid, :uid)");
        return $stmt->execute([':jid' => $jobId, ':uid' => $userId]);
    }

    public function getApplicationsByCompany($companyId)
    {
        $sql = "SELECT a.*, j.title as job_title, j.salary, u.full_name as employee_name, u.cv_file 
                FROM applications a
                JOIN jobs j ON a.job_id = j.id
                JOIN users u ON a.user_id = u.id
                WHERE j.company_id = :cid";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':cid' => $companyId]);
        return $stmt->fetchAll();
    }

    public function getApplicantsListViaCursor($jobId)
    {
        // Use the SQL Cursor Procedure
        $stmt = $this->pdo->prepare("CALL sp_cursor_list_applicants(:jid, @names)");
        $stmt->execute([':jid' => $jobId]);

        // Fetch the output variable
        $stmt = $this->pdo->query("SELECT @names as names");
        return $stmt->fetchColumn();
    }
}
?>