<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - eDOTEL Suryalaya</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { font-family: 'Poppins', sans-serif; overflow-x: hidden; }
        #wrapper { display: flex; width: 100%; transition: all 0.3s ease; position: relative; }
        #sidebar-wrapper {
            width: 250px; margin-left: -250px; transition: all 0.3s ease; position: fixed; 
            height: 100vh; z-index: 9999; background: #fff; border-right: 1px solid #dee2e6;
            top: 0; left: 0; overflow-y: auto;
        }
        #page-content-wrapper { width: 100%; }
        #wrapper.toggled #sidebar-wrapper { margin-left: 0; }
        #wrapper.toggled::before {
            content: ""; position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.5); z-index: 9998; display: block;
        }
        .bg-brown { background-color: #5D4037 !important; color: white; }
        .text-brown { color: #5D4037 !important; }
        .btn-brown { background-color: #5D4037 !important; color: white; }
        
        @media (min-width: 768px) {
            #sidebar-wrapper { position: relative; margin-left: 0; z-index: 1; }
            #wrapper.toggled #sidebar-wrapper { margin-left: -250px; } 
            #wrapper.toggled::before { display: none; }
        }
    </style>
</head>
<body>

<div class="d-flex" id="wrapper">
    <?php include 'sidebar.php'; ?>

    <div id="page-content-wrapper" class="w-100 bg-light">
        
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm px-4 py-3">
            <div class="container-fluid">
                
                <button class="btn btn-brown d-block d-md-none" id="menu-toggle" type="button">
                    <i class="fas fa-bars"></i>
                </button>

                <h5 class="ms-3 mb-0 text-brown fw-bold">Selamat Datang</h5>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mt-2 mt-lg-0 align-items-center">
                        
                        <li class="nav-item me-3">
                            <span class="badge bg-brown p-2 rounded-pill">
                                <?php 
                                if (isset($_SESSION['role'])) {
                                    if ($_SESSION['role'] == 'manager') { echo '👔 Manager'; } 
                                    elseif ($_SESSION['role'] == 'resepsionis') { echo '🛎️ Resepsionis'; } 
                                    else { echo ucfirst($_SESSION['role']); }
                                }
                                ?>
                            </span>
                        </li>
                        
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-dark fw-bold" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="https://ui-avatars.com/api/?name=<?php echo $_SESSION['nama_admin'] ?? 'User'; ?>&background=3E2723&color=fff" class="rounded-circle me-1" width="30">
                                <?php echo $_SESSION['nama_admin'] ?? 'Admin'; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                                <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user-cog me-2"></i>Edit Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="javascript:void(0)" onclick="confirmLogoutAdmin()"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        
        <div class="container-fluid px-4 py-4">