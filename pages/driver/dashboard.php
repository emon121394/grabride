<?php
$pageTitle = 'Driver Dashboard';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAuth('driver');
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h3>
            <p class="text-muted mb-0">Your driver dashboard</p>
        </div>
        <a href="/pages/driver/available.php" class="btn btn-success">
            <i class="bi bi-geo-alt me-2"></i>View Available Rides
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-6">
            <div class="card stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Available Rides</div>
                        <div class="stat-value" id="stat-available_bookings">0</div>
                    </div>
                    <div class="stat-icon"><i class="bi bi-geo-alt"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card stat-card stat-warning">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Active Rides</div>
                        <div class="stat-value" id="stat-active-rides">0</div>
                    </div>
                    <div class="stat-icon"><i class="bi bi-car-front"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card stat-card stat-info">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Completed</div>
                        <div class="stat-value" id="stat-bookings-completed">0</div>
                    </div>
                    <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card stat-card stat-danger">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Earnings</div>
                        <div class="stat-value" id="stat-total_earnings">&#8369;0</div>
                    </div>
                    <div class="stat-icon"><i class="bi bi-cash"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rating -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card p-4 text-center">
                <h6 class="text-muted mb-2">Your Rating</h6>
                <div class="fs-1 fw-bold text-warning" id="stat-avg_rating">0.0</div>
                <div class="rating-stars">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-lightning me-2"></i>Quick Actions</h5>
                </div>
                <div class="card-body d-flex align-items-center">
                    <div class="row g-3 w-100">
                        <div class="col-md-4">
                            <a href="/pages/driver/available.php" class="btn btn-outline-success w-100 py-3">
                                <i class="bi bi-geo-alt d-block fs-3 mb-1"></i>
                                Available Rides
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="/pages/driver/my_rides.php" class="btn btn-outline-primary w-100 py-3">
                                <i class="bi bi-list-ul d-block fs-3 mb-1"></i>
                                My Rides
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="/pages/driver/my_rides.php?status=in_progress" class="btn btn-outline-warning w-100 py-3">
                                <i class="bi bi-car-front d-block fs-3 mb-1"></i>
                                Active Ride
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Rides -->
    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Recent Rides</h5>
            <a href="/pages/driver/my_rides.php" class="btn btn-sm btn-outline-success">View All</a>
        </div>
        <div class="card-body" id="recentDriverRides">
            <div class="text-center py-4">
                <div class="spinner-border text-success" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    loadDashboardStats();

    // Load recent rides
    GrabRide.ajax('/api/bookings/list.php', 'GET', null, function(response) {
        var $list = $('#recentDriverRides');
        $list.empty();

        if (!response.bookings || response.bookings.length === 0) {
            $list.html('<div class="empty-state"><div class="empty-icon"><i class="bi bi-car-front"></i></div><h5>No rides yet</h5><p><a href="/pages/driver/available.php" class="text-success">Check available rides!</a></p></div>');
            return;
        }

        // Count active rides
        var activeCount = response.bookings.filter(function(b) { return b.status === 'accepted' || b.status === 'in_progress'; }).length;
        $('#stat-active-rides').text(activeCount);

        var recent = response.bookings.slice(0, 5);
        recent.forEach(function(booking) {
            var html = '<div class="card booking-card fade-in">' +
                '<div class="booking-header">' +
                '<div><strong>#' + booking.id + '</strong> <span class="text-muted ms-2">' + GrabRide.formatDate(booking.created_at) + '</span></div>' +
                '<div>' + GrabRide.getStatusBadge(booking.status) + ' <strong class="ms-2">' + GrabRide.formatCurrency(booking.final_fare || booking.estimated_fare) + '</strong></div>' +
                '</div>' +
                '<div class="booking-body py-2">' +
                '<small><i class="bi bi-geo-alt text-success me-1"></i>' + booking.pickup_location + ' <i class="bi bi-arrow-right mx-1"></i> ' + booking.dropoff_location + '</small>' +
                '</div></div>';
            $list.append(html);
        });
    });

    GrabRide.startPolling(function() {
        loadDashboardStats();
    });
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
