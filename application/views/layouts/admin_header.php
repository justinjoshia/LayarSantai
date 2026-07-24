<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - LayarSantai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #e50914;
            --dark: #141414;
            --darker: #0a0a0a;
            --light: #ffffff;
            --gray: #808080;
            --dark-gray: #2a2a2a;
        }
        
        body {
            background-color: #f8f9fa;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }
        
        
        .sidebar {
            background-color: var(--dark);
            color: var(--light);
            min-height: 100vh;
            position: fixed;
            padding-top: 20px;
            width: 250px;
        }
        
        .sidebar .nav-link {
            color: var(--light);
            padding: 12px 15px;
            margin: 5px 10px;
            border-radius: 6px;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: var(--primary);
            color: var(--light);
        }
        
        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
            margin-right: 10px;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
        }
        
        .navbar {
            background-color: var(--light);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .card-header {
            background-color: var(--dark);
            color: var(--light);
            border-radius: 8px 8px 0 0 !important;
            font-weight: bold;
            padding: 15px 20px;
        }
        
        .btn-primary {
            background-color: var(--primary);
            border: none;
        }
        
        .btn-primary:hover {
            background-color: #b80710;
        }
        
        .table th {
            background-color: var(--dark);
            color: var(--light);
        }
        
        .stats-card {
            transition: transform 0.3s;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }
            
            .main-content {
                margin-left: 0;
            }
        }

        /* File Upload Styles */
        .file-upload-preview {
            margin-top: 10px;
            text-align: center;
        }

        .thumbnail-preview {
            max-width: 200px;
            max-height: 300px;
            border-radius: 8px;
            border: 2px solid #333;
        }

        .video-preview {
            width: 100%;
            max-height: 200px;
            border-radius: 8px;
            border: 2px solid #333;
        }

        .upload-status {
            font-size: 0.8rem;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <h4 class="text-center mb-4">
                        <i class="fas fa-play-circle me-2 text-primary"></i>
                        <span class="text-primary">Layar</span><span class="text-light">Santai</span>
                        <br><small class="text-muted">Admin Panel</small>
                    </h4>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($this->router->fetch_class() == 'admin' && $this->router->fetch_method() == 'dashboard') ? 'active' : ''; ?>" href="<?php echo site_url('admin/dashboard'); ?>">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($this->router->fetch_class() == 'admin' && ($this->router->fetch_method() == 'films' || $this->router->fetch_method() == 'add_film' || $this->router->fetch_method() == 'edit_film')) ? 'active' : ''; ?>" href="<?php echo site_url('admin/films'); ?>">
                                <i class="fas fa-film"></i> Manage Films
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo site_url('home'); ?>">
                                <i class="fas fa-home"></i> Back to Site
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo site_url('auth/logout'); ?>">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main content -->
            <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <nav class="navbar navbar-expand-lg navbar-light bg-light rounded mb-4">
                    <div class="container-fluid">
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarAdmin">
                            <ul class="navbar-nav me-auto">
                                <li class="nav-item">
                                    <span class="navbar-text">
                                        Welcome, <strong class="text-primary"><?php echo $this->session->userdata('username'); ?></strong>
                                    </span>
                                </li>
                            </ul>
                            <span class="navbar-text">
                                <i class="fas fa-calendar-alt me-1"></i> <?php echo date('F j, Y'); ?>
                            </span>
                        </div>
                    </div>
                </nav>
