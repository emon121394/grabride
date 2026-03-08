<?php
$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAuth('admin');
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Admin Dashboard</h3>
            <p class="text-muted mb-0">System overview and management</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-6">
            <div class="card stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Customers</div>
                        <div class="stat-value" id="stat-users-customer">0</div>
                    </div>
                    <div class="stat-icon"><i class="bi bi-people"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card stat-card stat-info">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Drivers</div>
                        <div class="stat-value" id="stat-users-driver">0</div>
                    </div>
                    <div class="stat-icon"><i class="bi bi-car-front"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card stat-card stat-warning">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Today's Bookings</div>
                        <div class="stat-value" id="stat-today_bookings">0</div>
                    </div>
                    <div class="stat-icon"><i class="bi bi-calendar-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card stat-card stat-danger">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Revenue</div>
                        <div class="stat-value" id="stat-total_revenue">&#8369;0</div>
                    </div>
                    <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking Status Overview -->
    <div class="row g-4 mb-4">
        <div class="col-md-2 col-4">
            <div class="card text-center p-3">
                <div class="fw-bold fs-4 text-warning" id="stat-bookings-pending">0</div>
                <small class="text-muted">Pending</small>
            </div>
        </div>
        <div class="col-md-2 col-4">
            <div class="card text-center p-3">
                <div class="fw-bold fs-4 text-info" id="stat-bookings-accepted">0</div>
                <small class="text-muted">Accepted</small>
            </div>
        </div>
        <div class="col-md-2 col-4">
            <div class="card text-center p-3">
                <div class="fw-bold fs-4 text-primary" id="stat-bookings-in_progress">0</div>
                <small class="text-muted">In Progress</small>
            </div>
        </div>
        <div class="col-md-2 col-4">
            <div class="card text-center p-3">
                <div class="fw-bold fs-4 text-success" id="stat-bookings-completed">0</div>
                <small class="text-muted">Completed</small>
            </div>
        </div>
        <div class="col-md-2 col-4">
            <div class="card text-center p-3">
                <div class="fw-bold fs-4 text-danger" id="stat-bookings-cancelled">0</div>
                <small class="text-muted">Cancelled</small>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-people me-2"></i>User Management</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">View and manage all users, activate or deactivate accounts.</p>
                    <a href="/pages/admin/users.php" class="btn btn-outline-success">
                        <i class="bi bi-arrow-right me-2"></i>Manage Users
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-journal-text me-2"></i>Booking Management</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">View all bookings, filter by status, and monitor ride activity.</p>
                    <a href="/pages/admin/bookings.php" class="btn btn-outline-success">
                        <i class="bi bi-arrow-right me-2"></i>View Bookings
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    loadDashboardStats();
    GrabRide.startPolling(loadDashboardStats);
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
