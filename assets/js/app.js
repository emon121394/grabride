/**
 * GrabRide - Main JavaScript Application
 * Uses jQuery for AJAX operations and DOM manipulation
 */

$(document).ready(function () {
    'use strict';

    // ============================================
    // Global Configuration
    // ============================================
    var GrabRide = {
        pollInterval: 10000, // 10 seconds
        pollTimer: null,

        /**
         * Show a toast notification
         */
        showToast: function (message, type) {
            type = type || 'success';
            var iconMap = {
                success: 'bi-check-circle-fill',
                danger: 'bi-exclamation-triangle-fill',
                warning: 'bi-exclamation-circle-fill',
                info: 'bi-info-circle-fill'
            };

            var toastHtml = '<div class="toast align-items-center text-bg-' + type + ' border-0 show" role="alert">' +
                '<div class="d-flex">' +
                '<div class="toast-body">' +
                '<i class="bi ' + (iconMap[type] || iconMap.info) + ' me-2"></i>' + message +
                '</div>' +
                '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>' +
                '</div></div>';

            var $container = $('.toast-container');
            if ($container.length === 0) {
                $container = $('<div class="toast-container"></div>').appendTo('body');
            }

            var $toast = $(toastHtml).appendTo($container);
            setTimeout(function () {
                $toast.fadeOut(300, function () {
                    $(this).remove();
                });
            }, 4000);
        },

        /**
         * Make an AJAX request
         */
        ajax: function (url, method, data, onSuccess, onError) {
            $.ajax({
                url: url,
                type: method,
                data: data ? JSON.stringify(data) : null,
                contentType: 'application/json',
                dataType: 'json',
                success: function (response) {
                    if (typeof onSuccess === 'function') {
                        onSuccess(response);
                    }
                },
                error: function (xhr) {
                    var response;
                    try {
                        response = JSON.parse(xhr.responseText);
                    } catch (e) {
                        response = { error: 'An unexpected error occurred' };
                    }
                    if (typeof onError === 'function') {
                        onError(response);
                    } else {
                        GrabRide.showToast(response.error || 'An error occurred', 'danger');
                    }
                }
            });
        },

        /**
         * Format currency
         */
        formatCurrency: function (amount) {
            return '\u20B1' + parseFloat(amount).toFixed(2);
        },

        /**
         * Get status badge HTML
         */
        getStatusBadge: function (status) {
            var classes = {
                pending: 'bg-warning text-dark',
                accepted: 'bg-info text-white',
                in_progress: 'bg-primary text-white',
                completed: 'bg-success text-white',
                cancelled: 'bg-danger text-white'
            };
            var badgeClass = classes[status] || 'bg-secondary';
            var label = status.replace('_', ' ');
            label = label.charAt(0).toUpperCase() + label.slice(1);
            return '<span class="badge ' + badgeClass + '">' + label + '</span>';
        },

        /**
         * Format date
         */
        formatDate: function (dateStr) {
            if (!dateStr) return 'N/A';
            var date = new Date(dateStr);
            return date.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        },

        /**
         * Get vehicle type icon
         */
        getVehicleIcon: function (type) {
            var icons = {
                motorcycle: 'bi-bicycle',
                sedan: 'bi-car-front',
                suv: 'bi-truck-front',
                van: 'bi-bus-front'
            };
            return icons[type] || 'bi-car-front';
        },

        /**
         * Start polling for updates
         */
        startPolling: function (callback) {
            if (typeof callback === 'function') {
                this.pollTimer = setInterval(callback, this.pollInterval);
            }
        },

        /**
         * Stop polling
         */
        stopPolling: function () {
            if (this.pollTimer) {
                clearInterval(this.pollTimer);
                this.pollTimer = null;
            }
        }
    };

    // Make GrabRide globally accessible
    window.GrabRide = GrabRide;

    // ============================================
    // Logout Handler
    // ============================================
    $('#logoutBtn').on('click', function (e) {
        e.preventDefault();
        GrabRide.ajax('/api/auth/logout.php', 'POST', null, function () {
            window.location.href = '/pages/login.php';
        });
    });

    // ============================================
    // Login Form Handler
    // ============================================
    $('#loginForm').on('submit', function (e) {
        e.preventDefault();
        var $btn = $(this).find('button[type="submit"]');
        var originalText = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Logging in...');

        var data = {
            email: $('#email').val(),
            password: $('#password').val()
        };

        GrabRide.ajax('/api/auth/login.php', 'POST', data,
            function (response) {
                GrabRide.showToast('Login successful! Redirecting...', 'success');
                var redirectMap = {
                    customer: '/pages/customer/dashboard.php',
                    driver: '/pages/driver/dashboard.php',
                    admin: '/pages/admin/dashboard.php'
                };
                setTimeout(function () {
                    window.location.href = redirectMap[response.user.role] || '/';
                }, 500);
            },
            function (response) {
                GrabRide.showToast(response.error || 'Login failed', 'danger');
                $btn.prop('disabled', false).html(originalText);
            }
        );
    });

    // ============================================
    // Registration Form Handler
    // ============================================
    $('#registerForm').on('submit', function (e) {
        e.preventDefault();
        var $btn = $(this).find('button[type="submit"]');
        var originalText = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Registering...');

        var data = {
            first_name: $('#first_name').val(),
            last_name: $('#last_name').val(),
            email: $('#email').val(),
            password: $('#password').val(),
            phone: $('#phone').val(),
            role: $('#role').val()
        };

        // Add vehicle info if driver
        if (data.role === 'driver') {
            data.vehicle_type = $('#vehicle_type').val();
            data.vehicle_brand = $('#vehicle_brand').val();
            data.vehicle_model = $('#vehicle_model').val();
            data.vehicle_color = $('#vehicle_color').val();
            data.plate_number = $('#plate_number').val();
            data.vehicle_year = $('#vehicle_year').val();
        }

        GrabRide.ajax('/api/auth/register.php', 'POST', data,
            function () {
                GrabRide.showToast('Registration successful! Please login.', 'success');
                setTimeout(function () {
                    window.location.href = '/pages/login.php';
                }, 1500);
            },
            function (response) {
                GrabRide.showToast(response.error || 'Registration failed', 'danger');
                $btn.prop('disabled', false).html(originalText);
            }
        );
    });

    // Toggle vehicle fields on role change
    $('#role').on('change', function () {
        if ($(this).val() === 'driver') {
            $('#vehicleFields').slideDown();
        } else {
            $('#vehicleFields').slideUp();
        }
    });

    // ============================================
    // Booking Form Handler
    // ============================================
    $('.vehicle-option').on('click', function () {
        $('.vehicle-option').removeClass('selected');
        $(this).addClass('selected');
        $('#vehicle_type').val($(this).data('type'));
        updateFareEstimate();
    });

    function updateFareEstimate() {
        var distance = parseFloat($('#distance_km').val()) || 5;
        var vehicleType = $('#vehicle_type').val();
        if (!vehicleType) return;

        var baseFare = { motorcycle: 40, sedan: 60, suv: 80, van: 100 };
        var perKmRate = { motorcycle: 8, sedan: 13, suv: 18, van: 22 };

        var fare = (baseFare[vehicleType] || 60) + (distance * (perKmRate[vehicleType] || 13));
        $('#estimatedFare').text(GrabRide.formatCurrency(fare));
        $('#fareDisplay').show();
    }

    $('#distance_km').on('input', updateFareEstimate);

    $('#bookingForm').on('submit', function (e) {
        e.preventDefault();
        var $btn = $(this).find('button[type="submit"]');
        var originalText = $btn.html();

        if (!$('#vehicle_type').val()) {
            GrabRide.showToast('Please select a vehicle type', 'warning');
            return;
        }

        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Booking...');

        var data = {
            pickup_location: $('#pickup_location').val(),
            dropoff_location: $('#dropoff_location').val(),
            vehicle_type: $('#vehicle_type').val(),
            distance_km: parseFloat($('#distance_km').val()) || 5,
            notes: $('#notes').val()
        };

        GrabRide.ajax('/api/bookings/create.php', 'POST', data,
            function (response) {
                GrabRide.showToast('Ride booked successfully! Estimated fare: ' + GrabRide.formatCurrency(response.booking.estimated_fare), 'success');
                setTimeout(function () {
                    window.location.href = '/pages/customer/my_bookings.php';
                }, 1500);
            },
            function (response) {
                GrabRide.showToast(response.error || 'Booking failed', 'danger');
                $btn.prop('disabled', false).html(originalText);
            }
        );
    });

    // ============================================
    // Customer - Load My Bookings
    // ============================================
    function loadCustomerBookings(status) {
        var url = '/api/bookings/list.php';
        if (status && status !== 'all') {
            url += '?status=' + status;
        }

        GrabRide.ajax(url, 'GET', null, function (response) {
            var $list = $('#bookingsList');
            $list.empty();

            if (!response.bookings || response.bookings.length === 0) {
                $list.html('<div class="empty-state"><div class="empty-icon"><i class="bi bi-inbox"></i></div><h5>No bookings found</h5><p>Book your first ride now!</p></div>');
                return;
            }

            response.bookings.forEach(function (booking) {
                var actionsHtml = '';
                if (booking.status === 'pending') {
                    actionsHtml = '<button class="btn btn-sm btn-outline-danger cancel-booking" data-id="' + booking.id + '"><i class="bi bi-x-circle me-1"></i>Cancel</button>';
                } else if (booking.status === 'completed' && !booking.rated) {
                    actionsHtml = '<button class="btn btn-sm btn-outline-warning rate-booking" data-id="' + booking.id + '"><i class="bi bi-star me-1"></i>Rate</button>';
                }

                var driverInfo = booking.driver_name && booking.driver_name.trim() ?
                    '<div class="mt-2"><small class="text-muted"><i class="bi bi-person-fill me-1"></i>Driver: ' + booking.driver_name + '</small></div>' : '';

                var html = '<div class="card booking-card fade-in">' +
                    '<div class="booking-header">' +
                    '<div><strong>#' + booking.id + '</strong> <span class="text-muted ms-2">' + GrabRide.formatDate(booking.created_at) + '</span></div>' +
                    '<div>' + GrabRide.getStatusBadge(booking.status) + '</div>' +
                    '</div>' +
                    '<div class="booking-body">' +
                    '<div class="location-info">' +
                    '<div class="pickup-dot"></div>' +
                    '<div class="location-text"><div class="location-label">Pickup</div><div class="location-value">' + booking.pickup_location + '</div></div>' +
                    '<div class="dropoff-dot"></div>' +
                    '<div class="location-text"><div class="location-label">Drop-off</div><div class="location-value">' + booking.dropoff_location + '</div></div>' +
                    '</div>' +
                    '<div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">' +
                    '<div><i class="bi ' + GrabRide.getVehicleIcon(booking.vehicle_type) + ' me-1"></i>' + booking.vehicle_type +
                    ' <span class="text-muted mx-2">|</span> ' +
                    '<strong>' + GrabRide.formatCurrency(booking.final_fare || booking.estimated_fare) + '</strong>' +
                    (booking.distance_km ? ' <span class="text-muted">(' + parseFloat(booking.distance_km).toFixed(1) + ' km)</span>' : '') +
                    '</div>' +
                    '<div>' + actionsHtml + '</div>' +
                    '</div>' +
                    driverInfo +
                    '</div></div>';

                $list.append(html);
            });
        });
    }

    // Expose to global
    window.loadCustomerBookings = loadCustomerBookings;

    // Cancel booking
    $(document).on('click', '.cancel-booking', function () {
        var bookingId = $(this).data('id');
        if (!confirm('Are you sure you want to cancel this booking?')) return;

        GrabRide.ajax('/api/bookings/update_status.php', 'POST',
            { booking_id: bookingId, status: 'cancelled' },
            function () {
                GrabRide.showToast('Booking cancelled', 'info');
                loadCustomerBookings();
            }
        );
    });

    // ============================================
    // Driver - Load Available Rides
    // ============================================
    function loadAvailableRides() {
        GrabRide.ajax('/api/bookings/list.php?status=pending', 'GET', null, function (response) {
            var $list = $('#availableRides');
            $list.empty();

            if (!response.bookings || response.bookings.length === 0) {
                $list.html('<div class="empty-state"><div class="empty-icon"><i class="bi bi-geo-alt"></i></div><h5>No available rides</h5><p>Check back later for new ride requests.</p></div>');
                return;
            }

            response.bookings.forEach(function (booking) {
                var html = '<div class="card booking-card fade-in">' +
                    '<div class="booking-header">' +
                    '<div><strong>#' + booking.id + '</strong> <span class="text-muted ms-2">' + GrabRide.formatDate(booking.created_at) + '</span></div>' +
                    '<div><strong class="text-success">' + GrabRide.formatCurrency(booking.estimated_fare) + '</strong></div>' +
                    '</div>' +
                    '<div class="booking-body">' +
                    '<div class="location-info">' +
                    '<div class="pickup-dot"></div>' +
                    '<div class="location-text"><div class="location-label">Pickup</div><div class="location-value">' + booking.pickup_location + '</div></div>' +
                    '<div class="dropoff-dot"></div>' +
                    '<div class="location-text"><div class="location-label">Drop-off</div><div class="location-value">' + booking.dropoff_location + '</div></div>' +
                    '</div>' +
                    '<div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">' +
                    '<div><i class="bi ' + GrabRide.getVehicleIcon(booking.vehicle_type) + ' me-1"></i>' + booking.vehicle_type +
                    (booking.distance_km ? ' <span class="text-muted">(' + parseFloat(booking.distance_km).toFixed(1) + ' km)</span>' : '') +
                    '<br><small class="text-muted"><i class="bi bi-person me-1"></i>' + booking.customer_name + '</small></div>' +
                    '<button class="btn btn-success accept-ride" data-id="' + booking.id + '"><i class="bi bi-check-circle me-1"></i>Accept Ride</button>' +
                    '</div>' +
                    (booking.notes ? '<div class="mt-2"><small class="text-muted"><i class="bi bi-chat-dots me-1"></i>' + booking.notes + '</small></div>' : '') +
                    '</div></div>';

                $list.append(html);
            });
        });
    }

    window.loadAvailableRides = loadAvailableRides;

    // Accept ride
    $(document).on('click', '.accept-ride', function () {
        var $btn = $(this);
        var bookingId = $btn.data('id');
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Accepting...');

        GrabRide.ajax('/api/bookings/accept.php', 'POST',
            { booking_id: bookingId },
            function () {
                GrabRide.showToast('Ride accepted! Head to the pickup location.', 'success');
                setTimeout(function () {
                    window.location.href = '/pages/driver/my_rides.php';
                }, 1000);
            },
            function (response) {
                GrabRide.showToast(response.error || 'Failed to accept ride', 'danger');
                $btn.prop('disabled', false).html('<i class="bi bi-check-circle me-1"></i>Accept Ride');
            }
        );
    });

    // ============================================
    // Driver - Load My Rides
    // ============================================
    function loadDriverRides(status) {
        var url = '/api/bookings/list.php';
        if (status && status !== 'all') {
            url += '?status=' + status;
        }

        GrabRide.ajax(url, 'GET', null, function (response) {
            var $list = $('#driverRides');
            $list.empty();

            if (!response.bookings || response.bookings.length === 0) {
                $list.html('<div class="empty-state"><div class="empty-icon"><i class="bi bi-car-front"></i></div><h5>No rides found</h5><p>Accept a ride to get started.</p></div>');
                return;
            }

            response.bookings.forEach(function (booking) {
                var actionsHtml = '';
                if (booking.status === 'accepted') {
                    actionsHtml = '<button class="btn btn-sm btn-primary start-ride" data-id="' + booking.id + '"><i class="bi bi-play-fill me-1"></i>Start Ride</button>';
                } else if (booking.status === 'in_progress') {
                    actionsHtml = '<button class="btn btn-sm btn-success complete-ride" data-id="' + booking.id + '"><i class="bi bi-check-lg me-1"></i>Complete Ride</button>';
                }

                var html = '<div class="card booking-card fade-in">' +
                    '<div class="booking-header">' +
                    '<div><strong>#' + booking.id + '</strong> <span class="text-muted ms-2">' + GrabRide.formatDate(booking.created_at) + '</span></div>' +
                    '<div>' + GrabRide.getStatusBadge(booking.status) + '</div>' +
                    '</div>' +
                    '<div class="booking-body">' +
                    '<div class="location-info">' +
                    '<div class="pickup-dot"></div>' +
                    '<div class="location-text"><div class="location-label">Pickup</div><div class="location-value">' + booking.pickup_location + '</div></div>' +
                    '<div class="dropoff-dot"></div>' +
                    '<div class="location-text"><div class="location-label">Drop-off</div><div class="location-value">' + booking.dropoff_location + '</div></div>' +
                    '</div>' +
                    '<div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">' +
                    '<div><i class="bi ' + GrabRide.getVehicleIcon(booking.vehicle_type) + ' me-1"></i>' + booking.vehicle_type +
                    ' <span class="text-muted mx-2">|</span> <strong>' + GrabRide.formatCurrency(booking.final_fare || booking.estimated_fare) + '</strong>' +
                    '<br><small class="text-muted"><i class="bi bi-person me-1"></i>Customer: ' + booking.customer_name +
                    (booking.customer_phone ? ' (' + booking.customer_phone + ')' : '') + '</small></div>' +
                    '<div>' + actionsHtml + '</div>' +
                    '</div>' +
                    '</div></div>';

                $list.append(html);
            });
        });
    }

    window.loadDriverRides = loadDriverRides;

    // Start ride
    $(document).on('click', '.start-ride', function () {
        var bookingId = $(this).data('id');
        GrabRide.ajax('/api/bookings/update_status.php', 'POST',
            { booking_id: bookingId, status: 'in_progress' },
            function () {
                GrabRide.showToast('Ride started!', 'success');
                loadDriverRides();
            }
        );
    });

    // Complete ride
    $(document).on('click', '.complete-ride', function () {
        var bookingId = $(this).data('id');
        if (!confirm('Mark this ride as completed?')) return;

        GrabRide.ajax('/api/bookings/update_status.php', 'POST',
            { booking_id: bookingId, status: 'completed' },
            function () {
                GrabRide.showToast('Ride completed! Great job!', 'success');
                loadDriverRides();
            }
        );
    });

    // ============================================
    // Admin - Load All Bookings
    // ============================================
    function loadAdminBookings(status) {
        var url = '/api/bookings/list.php';
        if (status && status !== 'all') {
            url += '?status=' + status;
        }

        GrabRide.ajax(url, 'GET', null, function (response) {
            var $tbody = $('#adminBookingsTable tbody');
            $tbody.empty();

            if (!response.bookings || response.bookings.length === 0) {
                $tbody.html('<tr><td colspan="8" class="text-center py-4"><div class="empty-state"><div class="empty-icon"><i class="bi bi-inbox"></i></div><h5>No bookings found</h5></div></td></tr>');
                return;
            }

            response.bookings.forEach(function (booking) {
                var html = '<tr class="fade-in">' +
                    '<td><strong>#' + booking.id + '</strong></td>' +
                    '<td>' + booking.customer_name + '</td>' +
                    '<td>' + (booking.driver_name && booking.driver_name.trim() ? booking.driver_name : '<span class="text-muted">Unassigned</span>') + '</td>' +
                    '<td>' + booking.pickup_location + '</td>' +
                    '<td>' + booking.dropoff_location + '</td>' +
                    '<td>' + GrabRide.formatCurrency(booking.final_fare || booking.estimated_fare) + '</td>' +
                    '<td>' + GrabRide.getStatusBadge(booking.status) + '</td>' +
                    '<td>' + GrabRide.formatDate(booking.created_at) + '</td>' +
                    '</tr>';
                $tbody.append(html);
            });
        });
    }

    window.loadAdminBookings = loadAdminBookings;

    // ============================================
    // Admin - Load Users
    // ============================================
    function loadAdminUsers(role) {
        var url = '/api/users/list.php';
        if (role && role !== 'all') {
            url += '?role=' + role;
        }

        GrabRide.ajax(url, 'GET', null, function (response) {
            var $tbody = $('#adminUsersTable tbody');
            $tbody.empty();

            if (!response.users || response.users.length === 0) {
                $tbody.html('<tr><td colspan="7" class="text-center py-4"><div class="empty-state"><div class="empty-icon"><i class="bi bi-people"></i></div><h5>No users found</h5></div></td></tr>');
                return;
            }

            response.users.forEach(function (user) {
                var rating = user.avg_rating ? parseFloat(user.avg_rating).toFixed(1) + ' <i class="bi bi-star-fill text-warning"></i>' : 'N/A';
                var statusBadge = user.is_active == 1 ?
                    '<span class="badge bg-success">Active</span>' :
                    '<span class="badge bg-danger">Inactive</span>';

                var html = '<tr class="fade-in">' +
                    '<td><strong>#' + user.id + '</strong></td>' +
                    '<td>' + user.first_name + ' ' + user.last_name + '</td>' +
                    '<td>' + user.email + '</td>' +
                    '<td><span class="badge bg-secondary">' + user.role.charAt(0).toUpperCase() + user.role.slice(1) + '</span></td>' +
                    '<td>' + (user.total_bookings || 0) + '</td>' +
                    '<td>' + statusBadge + '</td>' +
                    '<td><button class="btn btn-sm btn-outline-' + (user.is_active == 1 ? 'danger' : 'success') + ' toggle-user" data-id="' + user.id + '">' +
                    (user.is_active == 1 ? '<i class="bi bi-x-circle me-1"></i>Deactivate' : '<i class="bi bi-check-circle me-1"></i>Activate') +
                    '</button></td></tr>';
                $tbody.append(html);
            });
        });
    }

    window.loadAdminUsers = loadAdminUsers;

    // Toggle user status
    $(document).on('click', '.toggle-user', function () {
        var userId = $(this).data('id');
        GrabRide.ajax('/api/users/toggle_status.php', 'POST',
            { user_id: userId },
            function () {
                GrabRide.showToast('User status updated', 'success');
                loadAdminUsers($('#userRoleFilter').val());
            }
        );
    });

    // ============================================
    // Dashboard Stats
    // ============================================
    function loadDashboardStats() {
        GrabRide.ajax('/api/dashboard/stats.php', 'GET', null, function (response) {
            var stats = response.stats;
            if (!stats) return;

            // Update stat values on the page
            $.each(stats, function (key, value) {
                if (typeof value === 'object') {
                    $.each(value, function (subKey, subValue) {
                        $('#stat-' + key + '-' + subKey).text(subValue);
                    });
                } else {
                    $('#stat-' + key).text(
                        key.indexOf('revenue') !== -1 || key.indexOf('earnings') !== -1 || key.indexOf('spent') !== -1 ?
                            GrabRide.formatCurrency(value) : value
                    );
                }
            });
        });
    }

    window.loadDashboardStats = loadDashboardStats;

    // ============================================
    // Rating Modal
    // ============================================
    $(document).on('click', '.rate-booking', function () {
        var bookingId = $(this).data('id');
        $('#ratingBookingId').val(bookingId);
        $('#ratingValue').val(0);
        $('.rating-stars .bi').removeClass('bi-star-fill').addClass('bi-star');
        $('#ratingModal').modal('show');
    });

    $('.rating-stars .bi').on('click', function () {
        var rating = $(this).data('rating');
        $('#ratingValue').val(rating);
        $('.rating-stars .bi').each(function () {
            if ($(this).data('rating') <= rating) {
                $(this).removeClass('bi-star').addClass('bi-star-fill');
            } else {
                $(this).removeClass('bi-star-fill').addClass('bi-star');
            }
        });
    });

    $('#submitRating').on('click', function () {
        var data = {
            booking_id: parseInt($('#ratingBookingId').val()),
            rating: parseInt($('#ratingValue').val()),
            comment: $('#ratingComment').val()
        };

        if (data.rating < 1) {
            GrabRide.showToast('Please select a rating', 'warning');
            return;
        }

        GrabRide.ajax('/api/bookings/rate.php', 'POST', data,
            function () {
                GrabRide.showToast('Rating submitted! Thank you.', 'success');
                $('#ratingModal').modal('hide');
                if (typeof loadCustomerBookings === 'function') {
                    loadCustomerBookings();
                }
            }
        );
    });

    // ============================================
    // Filter Handlers
    // ============================================
    $('#bookingStatusFilter').on('change', function () {
        var status = $(this).val();
        if (typeof window.currentBookingLoader === 'function') {
            window.currentBookingLoader(status);
        }
    });

    $('#userRoleFilter').on('change', function () {
        if (typeof loadAdminUsers === 'function') {
            loadAdminUsers($(this).val());
        }
    });
});
