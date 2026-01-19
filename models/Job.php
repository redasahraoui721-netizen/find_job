<?php
// models/Job.php
require_once __DIR__ . '/../config/db.php';

class Job
{
    private $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getAllJobs($search = '', $filter = '')
    {
        $sql = "SELECT j.*, c.name as company_name, c.email as company_email 
                FROM jobs j 
                JOIN companies c ON j.company_id = c.id 
                WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $sql .= " AND (c.name LIKE :search OR j.title LIKE :search)";
            $params[':search'] = "%$search%";
        }

        // Simple filter logic if needed, for now just placeholder
        if (!empty($filter)) {
            // $sql .= " AND j.type = :filter"; 
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getJobById($id)
    {
        $stmt = $this->pdo->prepare("SELECT j.*, c.name as company_name, c.email as company_email, c.description as company_desc 
                                     FROM jobs j 
                                     JOIN companies c ON j.company_id = c.id 
                                     WHERE j.id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // For Companies to post jobs
    public function createJob($companyId, $title, $description, $location, $salary)
    {
        $stmt = $this->pdo->prepare("INSERT INTO jobs (company_id, title, description, location, salary) VALUES (:cid, :title, :desc, :loc, :val)");
        return $stmt->execute([
            ':cid' => $companyId,
            ':title' => $title,
            ':desc' => $description,
            ':loc' => $location,
            ':val' => $salary
        ]);
    }
}
?>