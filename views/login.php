<?php require_once 'layout/header.php'; ?>

<div class="container d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    <div class="card p-5" style="max-width: 500px; width: 100%;">
        <h2 class="text-center mb-4">Login</h2>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?php echo $_SESSION['error'];
                unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="/find%20job/controllers/AuthController.php?action=login" method="POST">
            <div class="mb-3">
                <label class="form-label">I am a:</label>
                <select name="type" class="form-select">
                    <option value="employee">Job Seeker (Employee)</option>
                    <option value="company">Employer (Company)</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Email address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">Login</button>
            </div>
        </form>

        <div class="text-center mt-3">
            <p>Don't have an account?</p>
            <a href="signup_employee.php" class="text-decoration-none">Sign up as Job Seeker</a> |
            <a href="signup_company.php" class="text-decoration-none">Sign up as Company</a>
        </div>
    </div>
</div>

<?php require_once 'layout/footer.php'; ?>