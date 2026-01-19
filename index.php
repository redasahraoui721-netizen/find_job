<?php require_once 'views/layout/header.php'; ?>

<!-- Custom Styles for Landing Page -->
<style>
    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 80vh;
        /* Adjust for footer */
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        text-align: center;
    }

    .choice-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 15px;
        overflow: hidden;
        background: white;
        color: #333;
        height: 100%;
        cursor: pointer;
    }

    .choice-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }

    .choice-icon {
        font-size: 3rem;
        margin-bottom: 20px;
        color: #764ba2;
    }

    .btn-custom {
        padding: 12px 30px;
        border-radius: 30px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
</style>

<div class="hero-section">
    <div class="container">
        <h1 class="display-3 fw-bold mb-4">Find Job</h1>
        <p class="lead mb-5">By Deepmind Antigravity</p>

        <div class="row w-100 justify-content-center">
            <div class="col-md-5 mb-4">
                <div class="card choice-card p-5" onclick="location.href='views/login.php?type=employee'">
                    <i class="fas fa-search choice-icon"></i>
                    <h3 class="mb-3">Find Job</h3>
                    <p class="text-muted">Browse thousands of jobs and build your career.</p>
                    <a href="views/login.php?type=employee" class="btn btn-outline-primary btn-custom mt-3">Enter as
                        Employee</a>
                </div>
            </div>
            <div class="col-md-5 mb-4">
                <div class="card choice-card p-5" onclick="location.href='views/login.php?type=company'">
                    <i class="fas fa-briefcase choice-icon"></i>
                    <h3 class="mb-3">Find Employee</h3>
                    <p class="text-muted">Hire the best talent for your company.</p>
                    <a href="views/login.php?type=company" class="btn btn-outline-dark btn-custom mt-3">Enter as
                        Company</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'views/layout/footer.php'; ?>