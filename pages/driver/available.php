<?php
$pageTitle = 'Available Rides';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAuth('driver');
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0"><i class="bi bi-geo-alt me-2"></i>Available Rides</h3>
            <p class="text-muted mb-0">Ride requests matching your vehicle type</p>
        </div>
        <button class="btn btn-outline-success" id="refreshRides">
            <i class="bi bi-arrow-clockwise me-2"></i>Refresh
        </button>
    </div>

    <div id="availableRides">
        <div class="text-center py-5">
            <div class="spinner-border text-success" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    loadAvailableRides();

    $('#refreshRides').on('click', function() {
        loadAvailableRides();
        GrabRide.showToast('Rides refreshed', 'info');
    });

    // Poll for new rides every 10 seconds
    GrabRide.startPolling(loadAvailableRides);
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
