<?php
$pageTitle = 'My Rides';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAuth('driver');
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0"><i class="bi bi-list-ul me-2"></i>My Rides</h3>
        <div class="d-flex gap-2">
            <select class="form-select" id="bookingStatusFilter" style="width: auto;">
                <option value="all">All Rides</option>
                <option value="accepted">Accepted</option>
                <option value="in_progress">In Progress</option>
                <option value="completed">Completed</option>
            </select>
            <a href="/pages/driver/available.php" class="btn btn-success">
                <i class="bi bi-geo-alt me-2"></i>Find Rides
            </a>
        </div>
    </div>

    <div id="driverRides">
        <div class="text-center py-5">
            <div class="spinner-border text-success" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    var initialStatus = new URLSearchParams(window.location.search).get('status') || 'all';
    $('#bookingStatusFilter').val(initialStatus);
    loadDriverRides(initialStatus !== 'all' ? initialStatus : null);

    window.currentBookingLoader = loadDriverRides;

    GrabRide.startPolling(function() {
        loadDriverRides($('#bookingStatusFilter').val());
    });
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
