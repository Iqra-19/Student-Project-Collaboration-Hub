<?php
/**
 * Student Project Collaboration Hub - Shared Header Template
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/functions.php';

// Dynamically set page title if set before include
$page_title = isset($title) ? $title . " - " . APP_NAME : APP_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Collaborative hub for students and developers to construct projects, assign tasks, and build portfolios.">
    <meta name="csrf-token" content="<?php echo generate_csrf_token(); ?>">
    <title><?php echo sanitize($page_title); ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    
    <!-- Custom Style CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body>

    <!-- Main Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>">
                <i class="fa-solid fa-graduation-cap me-2"></i>CollabHub
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?php echo BASE_URL; ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>views/projects/browse.php">
                            <i class="fa-solid fa-magnifying-glass me-1"></i>Explore Projects
                        </a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <?php if (is_logged_in()): ?>
                        <!-- Authenticated User Menu Options -->
                        <a href="<?php echo BASE_URL; ?>views/projects/create.php" class="btn btn-outline-primary btn-sm text-white border-glass">
                            <i class="fa-solid fa-plus me-1"></i>Create Project
                        </a>
                        
                        <!-- Notifications Trigger Mock -->
                        <div class="dropdown">
                            <button class="btn btn-link text-white p-0 position-relative" type="button" id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-regular fa-bell fs-5"></i>
                                <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                                    <span class="visually-hidden">New alerts</span>
                                </span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark p-2 border-glass" aria-labelledby="notifDropdown" style="width: 280px; background-color: var(--bg-secondary);">
                                <li><h6 class="dropdown-header text-white">Notifications</h6></li>
                                <li><hr class="dropdown-divider bg-secondary"></li>
                                <li><span class="dropdown-item text-muted small py-2">No new alerts.</span></li>
                            </ul>
                        </div>
                        
                        <!-- Profile/User Settings -->
                        <div class="dropdown">
                            <button class="btn btn-secondary-custom btn-sm dropdown-toggle py-2 px-3 border-glass d-flex align-items-center gap-2" type="button" id="userMenuDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-regular fa-user"></i> <?php echo sanitize($_SESSION['name'] ?? 'Account'); ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark border-glass" aria-labelledby="userMenuDropdown" style="background-color: var(--bg-secondary);">
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>views/profile/dashboard.php"><i class="fa-solid fa-gauge me-2 text-muted"></i>Dashboard</a></li>
                                <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>views/profile/edit.php"><i class="fa-regular fa-id-card me-2 text-muted"></i>My Profile</a></li>
                                <li><hr class="dropdown-divider bg-secondary"></li>
                                <li><a class="dropdown-item text-danger" href="<?php echo BASE_URL; ?>api/auth/logout.php"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <!-- Guest Navigation Options -->
                        <a href="<?php echo BASE_URL; ?>views/auth/login.php" class="btn btn-secondary-custom btn-sm py-2 px-3">Login</a>
                        <a href="<?php echo BASE_URL; ?>views/auth/register.php" class="btn btn-primary-custom btn-sm py-2 px-3">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Flash Messages Container -->
    <div class="container mt-4">
        <?php display_flash_message(); ?>
    </div>
