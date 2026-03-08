<?php
$pageTitle = 'Book a Ride';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
requireAuth('customer');
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-success text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-geo-alt me-2"></i>Book a Ride</h5>
                </div>
                <div class="card-body p-4">
                    <form id="bookingForm">
                        <!-- Locations -->
                        <div class="mb-4">
                            <label for="pickup_location" class="form-label fw-medium">
                                <i class="bi bi-circle-fill text-success me-2" style="font-size: 0.6rem;"></i>Pickup Location
                            </label>
                            <input type="text" class="form-control form-control-lg" id="pickup_location" name="pickup_location"
                                   placeholder="Enter pickup address" required>
                        </div>

                        <div class="mb-4">
                            <label for="dropoff_location" class="form-label fw-medium">
                                <i class="bi bi-circle-fill text-danger me-2" style="font-size: 0.6rem;"></i>Drop-off Location
                            </label>
                            <input type="text" class="form-control form-control-lg" id="dropoff_location" name="dropoff_location"
                                   placeholder="Enter destination address" required>
                        </div>

                        <!-- Distance -->
                        <div class="mb-4">
                            <label for="distance_km" class="form-label fw-medium">
                                <i class="bi bi-signpost-2 me-2"></i>Estimated Distance (km)
                            </label>
                            <input type="number" class="form-control" id="distance_km" name="distance_km"
                                   placeholder="Enter estimated distance" min="1" max="100" value="5" step="0.5">
                            <small class="text-muted">Enter approximate distance in kilometers</small>
                        </div>

                        <!-- Vehicle Type Selection -->
                        <div class="mb-4">
                            <label class="form-label fw-medium mb-3">
                                <i class="bi bi-car-front me-2"></i>Select Vehicle Type
                            </label>
                            <input type="hidden" id="vehicle_type" name="vehicle_type" required>
                            <div class="row g-3">
                                <div class="col-md-3 col-6">
                                    <div class="vehicle-option" data-type="motorcycle">
                                        <div class="vehicle-icon"><i class="bi bi-bicycle"></i></div>
                                        <div class="vehicle-name">Motorcycle</div>
                                        <div class="vehicle-price">Base: &#8369;40</div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="vehicle-option" data-type="sedan">
                                        <div class="vehicle-icon"><i class="bi bi-car-front"></i></div>
                                        <div class="vehicle-name">Sedan</div>
                                        <div class="vehicle-price">Base: &#8369;60</div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="vehicle-option" data-type="suv">
                                        <div class="vehicle-icon"><i class="bi bi-truck-front"></i></div>
                                        <div class="vehicle-name">SUV</div>
                                        <div class="vehicle-price">Base: &#8369;80</div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="vehicle-option" data-type="van">
                                        <div class="vehicle-icon"><i class="bi bi-bus-front"></i></div>
                                        <div class="vehicle-name">Van</div>
                                        <div class="vehicle-price">Base: &#8369;100</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Fare Estimate -->
                        <div class="mb-4 p-3 bg-light rounded" id="fareDisplay" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-medium">Estimated Fare:</span>
                                <span class="fs-4 fw-bold text-success" id="estimatedFare">&#8369;0.00</span>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-4">
                            <label for="notes" class="form-label fw-medium">
                                <i class="bi bi-chat-dots me-2"></i>Notes (optional)
                            </label>
                            <textarea class="form-control" id="notes" name="notes" rows="2"
                                      placeholder="Any special instructions for the driver?"></textarea>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100">
                            <i class="bi bi-check-circle me-2"></i>Confirm Booking
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
