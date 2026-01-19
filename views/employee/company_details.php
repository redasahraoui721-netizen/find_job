<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="container py-5">
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?php echo $_SESSION['success'];
            unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?php echo $_SESSION['error'];
            unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-lg">
        <div class="card-body p-5">
            <div class="text-center mb-5">
                <i class="fas fa-building fa-4x text-primary mb-3"></i>
                <h1 class="display-5 fw-bold">
                    <?php echo htmlspecialchars($job['company_name']); ?>
                </h1>
                <p class="lead text-muted">
                    <?php echo htmlspecialchars($job['location'] ?? 'Remote'); ?>
                </p>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <h3 class="mb-3">Job Description</h3>
                    <h4>
                        <?php echo htmlspecialchars($job['title']); ?>
                    </h4>
                    <p class="fs-5">
                        <?php echo nl2br(htmlspecialchars($job['description'])); ?>
                    </p>

                    <h3 class="mt-4 mb-3">Company Details</h3>
                    <p>
                        <?php echo nl2br(htmlspecialchars($job['company_desc'] ?? 'No description available.')); ?>
                    </p>
                </div>
                <div class="col-md-4 border-start">
                    <div class="p-3">
                        <h4 class="mb-3">Overview</h4>
                        <div class="mb-3">
                            <span class="text-muted d-block">Salary / Price</span>
                            <span class="fs-4 fw-bold text-success">$
                                <?php echo htmlspecialchars($job['salary']); ?>
                            </span>
                        </div>
                        <div class="mb-3">
                            <span class="text-muted d-block">Posted Date</span>
                            <span class="fs-5">
                                <?php echo date('M d, Y', strtotime($job['created_at'])); ?>
                            </span>
                        </div>

                        <div class="d-grid mt-5">
                            <form action="/find%20job/controllers/EmployeeController.php?action=apply" method="POST">
                                <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                                <button type="submit" class="btn btn-primary btn-lg w-100 p-3">
                                    <i class="fas fa-paper-plane me-2"></i> Apply for Job
                                </button>
                            </form>
                        </div>

                        <div class="d-grid mt-3">
                            <a href="/find%20job/views/chat/index.php" class="btn btn-outline-dark btn-lg">
                                <i class="fas fa-comments me-2"></i> Chat with Company
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="mt-4">
        <a href="/find%20job/controllers/EmployeeController.php?action=dashboard" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>