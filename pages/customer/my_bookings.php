<?php
$pageTitle = 'My Bookings';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAuth('customer');
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0"><i class="bi bi-list-ul me-2"></i>My Bookings</h3>
        <div class="d-flex gap-2">
            <select class="form-select" id="bookingStatusFilter" style="width: auto;">
                <option value="all">All Bookings</option>
                <option value="pending">Pending</option>
                <option value="accepted">Accepted</option>
                <option value="in_progress">In Progress</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
            <a href="/pages/customer/book.php" class="btn btn-success">
                <i class="bi bi-plus-circle me-2"></i>New Booking
            </a>
        </div>
    </div>

    <div id="bookingsList">
        <div class="text-center py-5">
            <div class="spinner-border text-success" role="status">
                <span class="visually-hidden">Loading...</span>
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
    loadCustomerBookings();
    window.currentBookingLoader = loadCustomerBookings;

    // Poll for updates
    GrabRide.startPolling(function() {
        loadCustomerBookings($('#bookingStatusFilter').val());
    });
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
