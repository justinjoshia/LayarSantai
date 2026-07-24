<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LayarSantai - Premium Movie Streaming</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #4361d9ff;
            --dark: #141414;
            --darker: #0a0a0a;
            --light: #ffffff;
            --gray: #808080;
            --dark-gray: #2a2a2a;
        }

        /* Light Mode Variables */
        [data-theme="light"] {
            --primary: #4361d9ff;
            --dark: #f8f9fa;
            --darker: #e9ecef;
            --light: #212529;
            --gray: #6c757d;
            --dark-gray: #dee2e6;
        }
        
        body {
            background-color: var(--darker);
            color: var(--light);
            font-family: 'Montserrat', sans-serif;
            padding-top: 76px;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        [data-theme="light"] body {
            background-color: var(--darker);
            color: var(--light);
        }

        .dropdown-menu-dark {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            border: 1px solid #333;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            min-width: 200px;
        }

        [data-theme="light"] .dropdown-menu-dark {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border: 1px solid #dee2e6;
            color: var(--light);
        }

        .dropdown-item {
            padding: 10px 15px;
            border-radius: 4px;
            margin: 2px 8px;
            width: auto;
            transition: all 0.3s ease;
            color: var(--light) !important;
        }

        [data-theme="light"] .dropdown-item {
            color: var(--light) !important;
        }

        .dropdown-item:hover {
            background-color: var(--primary) !important;
            color: #ffffff !important;
            transform: translateX(5px);
        }

        .dropdown-header {
            font-size: 0.8rem;
            font-weight: 600;
            padding: 8px 15px;
            color: var(--primary) !important;
        }

        [data-theme="light"] .dropdown-header {
            color: var(--primary) !important;
        }

        .dropdown-divider {
            border-color: #333;
            margin: 5px 0;
        }

        [data-theme="light"] .dropdown-divider {
            border-color: #dee2e6;
        }

        /* Smooth dropdown animation */
        .dropdown-menu {
            animation: dropdownFade 0.3s ease;
        }

        @keyframes dropdownFade {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Hero Section Styles */
        .hero-section {
            position: relative;
            height: 70vh;
            display: flex;
            align-items: center;
            margin-top: -76px;
            overflow: hidden;
        }

        .hero-slideshow {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .hero-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 1.5s ease-in-out;
        }

        .hero-slide.active {
            opacity: 1;
        }

        .hero-slide::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                rgba(0, 0, 0, 0.7), 
                rgba(0, 0, 0, 0.5)
            );
        }

        [data-theme="light"] .hero-slide::after {
            background: linear-gradient(
                rgba(0, 0, 0, 0.7), 
                rgba(0, 0, 0, 0.5)
            );
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        [data-theme="light"] .hero-content h1,
        [data-theme="light"] .hero-content p {
            color: white !important;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
        }
        
        .navbar {
            background-color: rgba(20, 20, 20, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #333;
            transition: all 0.3s ease;
        }

        [data-theme="light"] .navbar {
            background-color: rgba(248, 249, 250, 0.95) !important;
            border-bottom: 1px solid #dee2e6;
        }
        
        .navbar-brand {
            color: var(--primary) !important;
            font-weight: bold;
            font-size: 1.8rem;
        }
        
        .nav-link {
            color: var(--light) !important;
            transition: color 0.3s;
            font-weight: 500;
        }

        [data-theme="light"] .nav-link {
            color: var(--light) !important;
        }
        
        .nav-link:hover {
            color: var(--primary) !important;
        }
        
        .film-card {
            background-color: var(--dark);
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            height: 100%;
        }

        [data-theme="light"] .film-card {
            background-color: white;
            border: 1px solid #dee2e6;
        }
        
        .film-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.5);
        }
        
        .film-thumbnail {
            height: 300px;
            object-fit: cover;
            width: 100%;
        }
        
        .film-info {
            padding: 15px;
        }
        
        .film-title {
            font-weight: bold;
            font-size: 1.1rem;
            margin-bottom: 5px;
            color: var(--light);
        }
        
        .film-meta {
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        .btn-primary {
            background-color: var(--primary);
            border: none;
            border-radius: 4px;
            padding: 8px 16px;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        
        .btn-primary:hover {
            background-color: #4361d9ff;
        }
        
        .section-title {
            font-size: 1.5rem;
            font-weight: bold;
            margin: 30px 0 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary);
            color: var(--light);
        }
        
        .search-box {
            background-color: var(--dark);
            border: 1px solid var(--dark-gray);
            color: var(--light);
            border-radius: 4px;
            padding: 8px 15px;
            transition: all 0.3s ease;
        }

        [data-theme="light"] .search-box {
            background-color: white;
            border: 1px solid #ced4da;
            color: var(--light);
        }
        
        .search-box:focus {
            background-color: var(--dark);
            color: var(--light);
            border-color: var(--primary);
            box-shadow: none;
        }

        [data-theme="light"] .search-box:focus {
            background-color: white;
            color: var(--light);
            border-color: var(--primary);
        }
        
        footer {
            background-color: var(--dark);
            padding: 30px 0;
            margin-top: 50px;
            border-top: 1px solid #333;
            transition: all 0.3s ease;
        }

        [data-theme="light"] footer {
            background-color: var(--dark);
            border-top: 1px solid #dee2e6;
            color: var(--light);
        }
        
        .player-container {
            background-color: #000;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        [data-theme="light"] .player-container {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
        }
        
        .film-details {
            background-color: var(--dark);
            border-radius: 8px;
            padding: 20px;
            transition: all 0.3s ease;
        }

        [data-theme="light"] .film-details {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border: 1px solid #dee2e6;
            color: var(--light);
        }

        /* Mode Toggle Button */
        .mode-toggle {
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            background-color: transparent;
            color: var(--light);
        }

        .mode-toggle:hover {
            transform: scale(1.1);
            background-color: var(--primary);
            color: white;
        }

        [data-theme="light"] .mode-toggle {
            background-color: #e9ecef;
            color: #495057;
        }

        [data-theme="light"] .mode-toggle:hover {
            background-color: var(--primary);
            color: white;
        }

        /* Additional Light Mode Styles */
        [data-theme="light"] .card {
            background-color: white;
            border: 1px solid #dee2e6;
            color: var(--light);
        }

        [data-theme="light"] .card-header {
            background-color: #f8f9fa;
            color: var(--light);
            border-bottom: 1px solid #dee2e6;
        }

        [data-theme="light"] .video-controls {
            background-color: #e9ecef;
            border-top: 1px solid #dee2e6;
            color: var(--light);
        }

        [data-theme="light"] .text-muted {
            color: #6c757d !important;
        }

        [data-theme="light"] .text-light {
            color: var(--light) !important;
        }

        @media (max-width: 768px) {
            .hero-section {
                height: 50vh;
            }
            
            .dropdown-menu-dark {
                background: #1a1a1a;
                border: none;
            }

            [data-theme="light"] .dropdown-menu-dark {
                background: white;
            }
            
            .hero-slide {
                background-position: center center;
            }
            
            .film-thumbnail {
                height: 200px;
            }
            
            body {
                padding-top: 66px;
            }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href="<?php echo site_url('home'); ?>">
            <i class="fas fa-play-circle me-2"></i>LayarSantai
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="<?php echo site_url('home'); ?>">Home</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="moviesDropdown" role="button" 
                       data-bs-toggle="dropdown" aria-expanded="false">
                        Movies
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="moviesDropdown">
                        <li><h6 class="dropdown-header text-primary">Genre</h6></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('home/category/action'); ?>">
                            <i class="fas fa-fire me-2"></i>Action
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('home/category/comedy'); ?>">
                            <i class="fas fa-laugh me-2"></i>Comedy
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('home/category/drama'); ?>">
                            <i class="fas fa-theater-masks me-2"></i>Drama
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('home/category/horror'); ?>">
                            <i class="fas fa-ghost me-2"></i>Horror
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('home/category/anime'); ?>">
                            <i class="fas fa-dragon me-2"></i>Anime
                        </a></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('home/category/romance'); ?>">
                            <i class="fas fa-heart me-2"></i>Romance
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?php echo site_url('browse'); ?>">
                        </a></li>
                    </ul>
                </li>
                
                <!-- Wishlist Link -->
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo site_url('home/wishlist'); ?>">
                        <i class="fas fa-heart me-1"></i>Wishlist
                        <?php if ($this->session->userdata('logged_in')): 
                            // Load model manually di view
                            $CI =& get_instance();
                            $CI->load->model('Wishlist_model');
                            $wishlist_count = $CI->Wishlist_model->get_wishlist_count($this->session->userdata('user_id'));
                            if ($wishlist_count > 0): ?>
                                <span class="badge bg-danger ms-1"><?php echo $wishlist_count; ?></span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </a>
                </li>
            </ul>

            <!-- Search Form -->
            <form class="d-flex me-2" action="<?php echo site_url('home/search'); ?>" method="get">
                <input class="form-control search-box" type="search" name="q" placeholder="Search movies..." aria-label="Search">
            </form>

            <!-- Dark/Light Mode Toggle -->
            <div class="nav-item me-2">
                <button class="btn mode-toggle" id="modeToggle" title="Toggle Dark/Light Mode">
                    <i class="fas fa-moon" id="modeIcon"></i>
                </button>
            </div>

            <!-- User Menu and Admin panel-->
            <ul class="navbar-nav">
                                <?php if($this->session->userdata('role') == 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link text-warning" href="<?php echo site_url('admin/dashboard'); ?>">
                        <i class="fas fa-crown me-1"></i>
                    </a>
                </li>
                <?php endif; ?>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user me-1"></i> <?php echo $this->session->userdata('username'); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark">
                    <li>
                    <a class="dropdown-item" href="<?php echo site_url('home/profile'); ?>">
                        <i class="fas fa-user-edit me-2"></i>Edit Profile
                </a>
                </li>
                    <li>
                    <a class="dropdown-item" href="#">
                        <i class="fas fa-cog me-2"></i>Settings
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="<?php echo site_url('auth/logout'); ?>">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container-fluid p-0">
