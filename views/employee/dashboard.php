<?php
// views/employee/dashboard.php
// Note: This file is included by the Controller, so $jobs variable is available.
require_once __DIR__ . '/../layout/header.php';
?>

<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <div class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">
        <h4 class="mb-4">Profile Menu</h4>
        <ul class="nav flex-column">
            <li class="nav-item mb-2"><a href="#" class="nav-link text-white"><i class="fas fa-user me-2"></i> Personal
                    Info</a></li>
            <li class="nav-item mb-2"><a href="#" class="nav-link text-white"><i class="fas fa-language me-2"></i>
                    Language</a></li>
            <li class="nav-item mb-2"><a href="#" class="nav-link text-white"><i
                        class="fas fa-question-circle me-2"></i> Help Centre</a></li>
            <li class="nav-item mb-2"><a href="#" class="nav-link text-white"><i class="fas fa-shield-alt me-2"></i>
                    Privacy Policy</a></li>
            <li class="nav-item mb-2"><a href="#" class="nav-link text-white"><i class="fas fa-user-plus me-2"></i>
                    Invite Friends</a></li>
            <li class="nav-item mt-5"><a href="/find%20job/controllers/AuthController.php?action=logout"
                    class="nav-link text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center">
                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center me-3"
                    style="width: 60px; height: 60px;">
                    <i class="fas fa-user fa-2x text-white"></i>
                </div>
                <div>
                    <h1>Good Morning,
                        <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </h1>
                    <p class="text-muted">See How You Can Find Job Easily!</p>
                </div>
            </div>
            <div>
                <?php 
                    // Fetch real notification count
                    require_once __DIR__ . '/../../models/User.php';
                    $uModel = new User();
                    $notifCount = $uModel->getNotificationCount($_SESSION['user_id'], false);
                ?>
                <a href="#" class="text-dark position-relative">
                    <i class="fas fa-bell fa-2x"></i>
                    <?php if($notifCount > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        <?php echo $notifCount; ?>
                    </span>
                    <?php endif; ?>
                </a>
            </div>
        </div>

        <!-- Search Section -->
        <div class="card p-4 mb-4">
            <form action="/find%20job/controllers/EmployeeController.php" method="GET" class="row g-3">
                <input type="hidden" name="action" value="dashboard">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control form-control-lg"
                        placeholder="Search companies or jobs..."
                        value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                </div>
                <div class="col-md-3">
                    <select class="form-select form-select-lg">
                        <option selected>All Company Types</option>
                        <option value="1">IT / Software</option>
                        <option value="2">Finance</option>
                        <option value="3">Marketing</option>
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary btn-lg w-100"><i class="fas fa-search"></i></button>
                </div>
            </form>
        </div>

        <!-- Job Cards -->
        <div class="row">
            <?php if (empty($jobs)): ?>
                <div class="col-12">
                    <p class="text-center text-muted">No jobs found.</p>
                </div>
            <?php else: ?>
                <?php foreach ($jobs as $job): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100"
                            onclick="location.href='/find%20job/controllers/EmployeeController.php?action=details&id=<?php echo $job['id']; ?>'"
                            style="cursor: pointer;">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <i class="fas fa-building fa-3x text-primary"></i>
                                </div>
                                <h5 class="card-title">
                                    <?php echo htmlspecialchars($job['company_name']); ?>
                                </h5>
                                <p class="card-text text-muted">
                                    <?php echo htmlspecialchars($job['title']); ?>
                                </p>
                                <p class="card-text fw-bold">$
                                    <?php echo htmlspecialchars($job['salary']); ?>
                                </p>
                                <button class="btn btn-outline-primary btn-sm">View Details</button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>