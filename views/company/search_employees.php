<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <div class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">
        <h4 class="mb-4">Company Menu</h4>
        <ul class="nav flex-column">
            <li class="nav-item mb-2"><a href="/find%20job/controllers/CompanyController.php?action=dashboard"
                    class="nav-link text-white"><i class="fas fa-home me-2"></i> Dashboard</a></li>
            <li class="nav-item mb-2"><a href="/find%20job/controllers/CompanyController.php?action=search"
                    class="nav-link text-white active"><i class="fas fa-search me-2"></i> Search Employees</a></li>
            <li class="nav-item mt-5"><a href="/find%20job/controllers/AuthController.php?action=logout"
                    class="nav-link text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-grow-1 p-4">
        <h1 class="mb-4">Search For Employee</h1>

        <div class="card p-4 mb-5">
            <form action="/find%20job/controllers/CompanyController.php" method="GET">
                <input type="hidden" name="action" value="search">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Job Type / Name</label>
                        <input type="text" name="search" class="form-control" placeholder="e.g. Developer, Designer"
                            value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Description (Skills)</label>
                        <input type="text" name="desc" class="form-control" placeholder="e.g. PHP, Java">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Max Price</label>
                        <input type="number" name="price" class="form-control" placeholder="$">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Search</button>
                    </div>
                </div>
            </form>
        </div>

        <?php if (!empty($results)): ?>
            <h3>Search Results</h3>
            <div class="row">
                <?php foreach ($results as $user): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <div class="bg-light rounded-circle d-inline-flex p-3 mb-3">
                                    <i class="fas fa-user fa-3x text-secondary"></i>
                                </div>
                                <h5 class="card-title">
                                    <?php echo htmlspecialchars($user['full_name']); ?>
                                </h5>
                                <p class="text-muted">
                                    <?php echo htmlspecialchars($user['email']); ?>
                                </p>
                                <a href="/find%20job/views/chat/index.php" class="btn btn-outline-primary btn-sm">Chat</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php elseif (isset($_GET['search'])): ?>
            <p class="text-muted text-center">No employees found matching criteria.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>