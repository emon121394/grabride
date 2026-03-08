<?php
$pageTitle = 'Register';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card card" style="max-width: 600px;">
        <div class="card-body">
            <div class="text-center mb-4">
                <div class="auth-logo">
                    <i class="bi bi-car-front-fill"></i>
                </div>
                <h3 class="fw-bold mb-1">Create Account</h3>
                <p class="text-muted">Join GrabRide as a customer or driver</p>
            </div>

            <form id="registerForm">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="first_name" class="form-label fw-medium">First Name</label>
                        <input type="text" class="form-control" id="first_name" name="first_name" placeholder="Juan" required>
                    </div>
                    <div class="col-md-6">
                        <label for="last_name" class="form-label fw-medium">Last Name</label>
                        <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Dela Cruz" required>
                    </div>
                </div>

                <div class="mb-3 mt-3">
                    <label for="email" class="form-label fw-medium">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="juan@example.com" required>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label fw-medium">Phone Number</label>
                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="09171234567" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-medium">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Minimum 6 characters" required minlength="6">
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label fw-medium">Register As</label>
                    <select class="form-select" id="role" name="role" required>
                        <option value="customer">Customer - I need rides</option>
                        <option value="driver">Driver - I provide rides</option>
                    </select>
                </div>

                <!-- Vehicle Fields (shown for drivers) -->
                <div id="vehicleFields" style="display: none;">
                    <hr>
                    <h6 class="fw-bold mb-3"><i class="bi bi-car-front me-2"></i>Vehicle Information</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="vehicle_type" class="form-label fw-medium">Vehicle Type</label>
                            <select class="form-select" id="vehicle_type" name="vehicle_type">
                                <option value="motorcycle">Motorcycle</option>
                                <option value="sedan" selected>Sedan</option>
                                <option value="suv">SUV</option>
                                <option value="van">Van</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="vehicle_brand" class="form-label fw-medium">Brand</label>
                            <input type="text" class="form-control" id="vehicle_brand" name="vehicle_brand" placeholder="Toyota">
                        </div>
                        <div class="col-md-6">
                            <label for="vehicle_model" class="form-label fw-medium">Model</label>
                            <input type="text" class="form-control" id="vehicle_model" name="vehicle_model" placeholder="Vios">
                        </div>
                        <div class="col-md-6">
                            <label for="vehicle_color" class="form-label fw-medium">Color</label>
                            <input type="text" class="form-control" id="vehicle_color" name="vehicle_color" placeholder="White">
                        </div>
                        <div class="col-md-6">
                            <label for="plate_number" class="form-label fw-medium">Plate Number</label>
                            <input type="text" class="form-control" id="plate_number" name="plate_number" placeholder="ABC 1234">
                        </div>
                        <div class="col-md-6">
                            <label for="vehicle_year" class="form-label fw-medium">Year</label>
                            <input type="number" class="form-control" id="vehicle_year" name="vehicle_year" placeholder="2024" min="2000" max="2030">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-success btn-lg w-100 mt-4">
                    <i class="bi bi-person-plus me-2"></i>Create Account
                </button>
            </form>

            <p class="text-center mt-3 mb-0">Already have an account? <a href="/pages/login.php" class="text-success fw-medium">Sign in</a></p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
