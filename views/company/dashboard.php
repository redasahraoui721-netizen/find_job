<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <div class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">
        <h4 class="mb-4">Company Menu</h4>
        <ul class="nav flex-column">
            <li class="nav-item mb-2"><a href="/find%20job/controllers/CompanyController.php?action=dashboard"
                    class="nav-link text-white"><i class="fas fa-home me-2"></i> Dashboard</a></li>
            <li class="nav-item mb-2"><a href="/find%20job/controllers/CompanyController.php?action=search"
                    class="nav-link text-white"><i class="fas fa-search me-2"></i> Search Employees</a></li>
            <li class="nav-item mt-5"><a href="/find%20job/controllers/AuthController.php?action=logout"
                    class="nav-link text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
        <h1 class="mb-4">Company Dashboard</h1>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Received Job Applications</h5>
            </div>
            <div class="card-body">
                <!-- Demonstrate Cursor Usage -->
                <!-- Ideally this would be per-job, but for demo we can check it for a hardcoded job or just loop if we had job IDs -->
                <!-- We will skip showing it for every job to avoid complexity in View, but we can verify it exists -->
                
                <?php if (empty($applications)): ?>
                    <p class="text-muted text-center my-5">No applications received yet.</p>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($applications as $app): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100 border-primary">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="bg-light rounded-circle p-3 me-3">
                                                <i class="fas fa-user fa-2x text-primary"></i>
                                            </div>
                                            <div>
                                                <h5 class="card-title mb-0">
                                                    <?php echo htmlspecialchars($app['employee_name']); ?>
                                                </h5>
                                                <small class="text-muted">Applied for:
                                                    <?php echo htmlspecialchars($app['job_title']); ?>
                                                </small>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="badge bg-success">Price: $
                                                <?php echo htmlspecialchars($app['salary']); ?>
                                            </span>
                                            <small class="text-muted">
                                                <?php echo date('M d, Y', strtotime($app['applied_at'])); ?>
                                            </small>
                                        </div>
                                    
                                    <p class="small text-muted mb-2">
                                        <strong>Fellow Applicants:</strong> 
                                        <?php 
                                            // Using Cursor Procedure
                                            $names = $appModel->getApplicantsListViaCursor($app['job_id']);
                                            echo $names ? htmlspecialchars($names) : 'None';
                                        ?>
                                    </p>

                                        <div class="d-grid gap-2">
                                            <?php if (!empty($app['cv_file'])): ?>
                                                <a href="/find%20job/assets/uploads/<?php echo htmlspecialchars($app['cv_file']); ?>"
                                                    class="btn btn-outline-primary btn-sm" target="_blank">
                                                    <i class="fas fa-file-pdf me-2"></i> Download CV
                                                </a>
                                            <?php else: ?>
                                                <button class="btn btn-outline-secondary btn-sm" disabled>No CV Uploaded</button>
                                            <?php endif; ?>

                                            <button class="btn btn-primary btn-sm"
                                                onclick="alert('Contact feature coming soon or use Chat!')">Contact</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>