<?php
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';

// Redirect logged-in users to their dashboard
if (isset($_SESSION['user_id'])) {
    $redirectMap = [
        'customer' => '/pages/customer/dashboard.php',
        'driver'   => '/pages/driver/dashboard.php',
        'admin'    => '/pages/admin/dashboard.php',
    ];
    $role = $_SESSION['user_role'] ?? 'customer';
    header('Location: ' . ($redirectMap[$role] ?? '/pages/login.php'));
    exit;
}
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1>Your Ride, Just a Tap Away</h1>
                <p class="mb-4">Book a ride instantly with GrabRide. Safe, reliable, and affordable transportation at your fingertips. Whether you need a motorcycle, sedan, SUV, or van - we've got you covered.</p>
                <div class="d-flex gap-3">
                    <a href="/pages/register.php" class="btn btn-light btn-lg px-4">
                        <i class="bi bi-person-plus me-2"></i>Get Started
                    </a>
                    <a href="/pages/login.php" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center mt-5 mt-lg-0">
                <div class="p-4">
                    <i class="bi bi-car-front-fill" style="font-size: 12rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Why Choose GrabRide?</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card feature-card h-100">
                    <div class="feature-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5 class="fw-bold">Safe & Secure</h5>
                    <p class="text-muted">All our drivers are verified and background-checked. Your safety is our top priority.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card feature-card h-100">
                    <div class="feature-icon">
                        <i class="bi bi-lightning-charge"></i>
                    </div>
                    <h5 class="fw-bold">Quick Booking</h5>
                    <p class="text-muted">Book a ride in seconds. Choose your vehicle, set your destination, and you're ready to go.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card feature-card h-100">
                    <div class="feature-icon">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <h5 class="fw-bold">Fair Pricing</h5>
                    <p class="text-muted">Transparent pricing with no hidden fees. Know your fare before you ride.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vehicle Types Section -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Choose Your Ride</h2>
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="card text-center p-4 h-100">
                    <i class="bi bi-bicycle text-success" style="font-size: 3rem;"></i>
                    <h6 class="mt-3 fw-bold">Motorcycle</h6>
                    <p class="text-muted small mb-0">Quick & affordable for solo riders</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card text-center p-4 h-100">
                    <i class="bi bi-car-front text-success" style="font-size: 3rem;"></i>
                    <h6 class="mt-3 fw-bold">Sedan</h6>
                    <p class="text-muted small mb-0">Comfortable rides for up to 4 passengers</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card text-center p-4 h-100">
                    <i class="bi bi-truck-front text-success" style="font-size: 3rem;"></i>
                    <h6 class="mt-3 fw-bold">SUV</h6>
                    <p class="text-muted small mb-0">Spacious rides for groups & luggage</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card text-center p-4 h-100">
                    <i class="bi bi-bus-front text-success" style="font-size: 3rem;"></i>
                    <h6 class="mt-3 fw-bold">Van</h6>
                    <p class="text-muted small mb-0">Perfect for large groups & events</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">How It Works</h2>
        <div class="row g-4">
            <div class="col-md-4 text-center">
                <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; font-size: 1.5rem; font-weight: 700;">1</div>
                <h5 class="fw-bold">Book a Ride</h5>
                <p class="text-muted">Enter your pickup and drop-off locations, choose your vehicle type.</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; font-size: 1.5rem; font-weight: 700;">2</div>
                <h5 class="fw-bold">Get Matched</h5>
                <p class="text-muted">A nearby driver accepts your request and heads to your pickup location.</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; font-size: 1.5rem; font-weight: 700;">3</div>
                <h5 class="fw-bold">Enjoy Your Ride</h5>
                <p class="text-muted">Sit back and enjoy. Rate your driver after the trip.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-success text-white text-center">
    <div class="container">
        <h2 class="fw-bold mb-3">Ready to Ride?</h2>
        <p class="mb-4 opacity-75">Join thousands of happy customers and start your journey today.</p>
        <a href="/pages/register.php" class="btn btn-light btn-lg px-5">
            <i class="bi bi-rocket-takeoff me-2"></i>Sign Up Now
        </a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
