<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentUserRole = $_SESSION['user_role'] ?? null;
$currentUserName = $_SESSION['user_name'] ?? 'Guest';
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'GrabRide'; ?> - GrabRide</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="/assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                <i class="bi bi-car-front-fill me-2"></i>GrabRide
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <?php if ($isLoggedIn): ?>
                <ul class="navbar-nav me-auto">
                    <?php if ($currentUserRole === 'customer'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/pages/customer/dashboard.php">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/pages/customer/book.php">
                            <i class="bi bi-plus-circle me-1"></i>Book Ride
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/pages/customer/my_bookings.php">
                            <i class="bi bi-list-ul me-1"></i>My Bookings
                        </a>
                    </li>
                    <?php elseif ($currentUserRole === 'driver'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/pages/driver/dashboard.php">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/pages/driver/available.php">
                            <i class="bi bi-geo-alt me-1"></i>Available Rides
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/pages/driver/my_rides.php">
                            <i class="bi bi-list-ul me-1"></i>My Rides
                        </a>
                    </li>
                    <?php elseif ($currentUserRole === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/pages/admin/dashboard.php">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/pages/admin/users.php">
                            <i class="bi bi-people me-1"></i>Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/pages/admin/bookings.php">
                            <i class="bi bi-journal-text me-1"></i>Bookings
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i><?php echo htmlspecialchars($currentUserName); ?>
                            <span class="badge bg-light text-success ms-1"><?php echo ucfirst($currentUserRole); ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#" id="logoutBtn"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                </ul>
                <?php else: ?>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/pages/login.php"><i class="bi bi-box-arrow-in-right me-1"></i>Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/pages/register.php"><i class="bi bi-person-plus me-1"></i>Register</a>
                    </li>
                </ul>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
