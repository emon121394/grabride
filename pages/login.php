<?php
$pageTitle = 'Login';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card card">
        <div class="card-body text-center">
            <div class="auth-logo">
                <i class="bi bi-car-front-fill"></i>
            </div>
            <h3 class="fw-bold mb-1">Welcome Back</h3>
            <p class="text-muted mb-4">Sign in to your GrabRide account</p>

            <form id="loginForm">
                <div class="mb-3 text-start">
                    <label for="email" class="form-label fw-medium">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                    </div>
                </div>

                <div class="mb-4 text-start">
                    <label for="password" class="form-label fw-medium">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-success btn-lg w-100 mb-3">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                </button>
            </form>

            <p class="mt-3 mb-0">Don't have an account? <a href="/pages/register.php" class="text-success fw-medium">Register here</a></p>

            <hr class="my-4">
            <p class="text-muted small mb-1"><strong>Demo Accounts</strong> (password: password)</p>
            <p class="text-muted small mb-0">
                Admin: admin@grabride.com | Customer: pedro@grabride.com | Driver: juan@grabride.com
            </p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
