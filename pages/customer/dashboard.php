<?php
$pageTitle = 'Customer Dashboard';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAuth('customer');
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h3>
            <p class="text-muted mb-0">Here's your ride overview</p>
        </div>
        <a href="/pages/customer/book.php" class="btn btn-success">
            <i class="bi bi-plus-circle me-2"></i>Book a Ride
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-6">
            <div class="card stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Rides</div>
                        <div class="stat-value" id="stat-total-rides">-</div>
                    </div>
                    <div class="stat-icon"><i class="bi bi-car-front"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card stat-card stat-warning">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Pending</div>
                        <div class="stat-value" id="stat-bookings-pending">0</div>
                    </div>
                    <div class="stat-icon"><i class="bi bi-clock"></i></div>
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
                        <div class="stat-label">Total Spent</div>
                        <div class="stat-value" id="stat-total_spent">&#8369;0</div>
                    </div>
                    <div class="stat-icon"><i class="bi bi-cash"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Recent Bookings</h5>
            <a href="/pages/customer/my_bookings.php" class="btn btn-sm btn-outline-success">View All</a>
        </div>
        <div class="card-body" id="recentBookings">
            <div class="text-center py-4">
                <div class="spinner-border text-success" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Rating Modal -->
<div class="modal fade" id="ratingModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-star me-2"></i>Rate Your Ride</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <input type="hidden" id="ratingBookingId">
                <input type="hidden" id="ratingValue" value="0">
                <div class="rating-stars mb-3">
                    <i class="bi bi-star" data-rating="1"></i>
                    <i class="bi bi-star" data-rating="2"></i>
                    <i class="bi bi-star" data-rating="3"></i>
                    <i class="bi bi-star" data-rating="4"></i>
                    <i class="bi bi-star" data-rating="5"></i>
                </div>
                <div class="mb-3">
                    <textarea class="form-control" id="ratingComment" rows="3" placeholder="Leave a comment (optional)"></textarea>
                </div>
                <button class="btn btn-success" id="submitRating"><i class="bi bi-check-lg me-2"></i>Submit Rating</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    loadDashboardStats();

    // Load recent bookings (reuse booking list)
    GrabRide.ajax('/api/bookings/list.php', 'GET', null, function(response) {
        var $list = $('#recentBookings');
        $list.empty();

        if (!response.bookings || response.bookings.length === 0) {
            $list.html('<div class="empty-state"><div class="empty-icon"><i class="bi bi-inbox"></i></div><h5>No bookings yet</h5><p><a href="/pages/customer/book.php" class="text-success">Book your first ride!</a></p></div>');
            return;
        }

        // Calculate total rides
        $('#stat-total-rides').text(response.bookings.length);

        // Show only recent 5
        var recent = response.bookings.slice(0, 5);
        var $list2 = $('<div id="bookingsList"></div>');
        recent.forEach(function(booking) {
            var html = '<div class="card booking-card fade-in">' +
                '<div class="booking-header">' +
                '<div><strong>#' + booking.id + '</strong> <span class="text-muted ms-2">' + GrabRide.formatDate(booking.created_at) + '</span></div>' +
                '<div>' + GrabRide.getStatusBadge(booking.status) + '</div>' +
                '</div>' +
                '<div class="booking-body">' +
                '<div class="row">' +
                '<div class="col-md-8">' +
                '<div class="location-info">' +
                '<div class="pickup-dot"></div>' +
                '<div class="location-text"><div class="location-label">Pickup</div><div class="location-value">' + booking.pickup_location + '</div></div>' +
                '<div class="dropoff-dot"></div>' +
                '<div class="location-text"><div class="location-label">Drop-off</div><div class="location-value">' + booking.dropoff_location + '</div></div>' +
                '</div></div>' +
                '<div class="col-md-4 text-end">' +
                '<div class="fw-bold text-success">' + GrabRide.formatCurrency(booking.final_fare || booking.estimated_fare) + '</div>' +
                '<small class="text-muted"><i class="bi ' + GrabRide.getVehicleIcon(booking.vehicle_type) + ' me-1"></i>' + booking.vehicle_type + '</small>' +
                '</div></div></div></div>';
            $list2.append(html);
        });
        $list.append($list2);
    });

    // Poll for updates
    GrabRide.startPolling(function() {
        loadDashboardStats();
    });
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
