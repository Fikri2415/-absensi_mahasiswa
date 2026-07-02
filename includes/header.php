<?php
require_once 'config.php';
requireLogin();

$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Dashboard' ?> - <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
        }

        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        }

        .sidebar .nav-link {
            color: white;
            padding: 15px 20px;
            border-radius: 5px;
            margin: 2px 10px;
            transition: all 0.3s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
        }

        .sidebar .nav-link i {
            width: 25px;
        }

        .content-wrapper {
            padding: 20px;
            background: #f8f9fc;
            min-height: 100vh;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background: white;
            border-bottom: 1px solid #eee;
            border-radius: 15px 15px 0 0 !important;
        }

        .stat-card {
            border-left: 4px solid;
        }

        .stat-card.primary {
            border-left-color: var(--primary-color);
        }

        .stat-card.success {
            border-left-color: #28a745;
        }

        .stat-card.info {
            border-left-color: #17a2b8;
        }

        .stat-card.warning {
            border-left-color: #ffc107;
        }

        .table-container {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-0">
                <div class="p-3 text-center">
                    <h4 class="text-white"><i class="fas fa-graduation-cap"></i> ABSENSI</h4>
                    <small class="text-white-50">Mahasiswa</small>
                </div>
                <hr class="text-white-50 mx-3">
                <nav class="nav flex-column">
                    <a class="nav-link <?= $current_page == 'index' ? 'active' : '' ?>" href="index.php">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <a class="nav-link <?= $current_page == 'mahasiswa' ? 'active' : '' ?>" href="mahasiswa.php">
                        <i class="fas fa-users"></i> Mahasiswa
                    </a>
                    <a class="nav-link <?= $current_page == 'prodi' ? 'active' : '' ?>" href="prodi.php">
                        <i class="fas fa-building"></i> Program Studi
                    </a>
                    <a class="nav-link <?= $current_page == 'mata_kuliah' ? 'active' : '' ?>" href="mata_kuliah.php">
                        <i class="fas fa-book"></i> Mata Kuliah
                    </a>
                    <a class="nav-link <?= $current_page == 'jadwal' ? 'active' : '' ?>" href="jadwal.php">
                        <i class="fas fa-calendar-alt"></i> Jadwal
                    </a>
                    <a class="nav-link <?= $current_page == 'absensi' ? 'active' : '' ?>" href="absensi.php">
                        <i class="fas fa-calendar-check"></i> Absensi
                    </a>
                    <a class="nav-link <?= $current_page == 'laporan' ? 'active' : '' ?>" href="laporan.php">
                        <i class="fas fa-chart-bar"></i> Laporan
                    </a>
                    <a class="nav-link <?= $current_page == 'users' ? 'active' : '' ?>" href="users.php">
                        <i class="fas fa-user-cog"></i> Users
                    </a>
                    <hr class="text-white-50 mx-3">
                    <a class="nav-link" href="logout.php" onclick="return confirm('Yakin ingin logout?')">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </nav>
            </div>


            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 content-wrapper">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="mb-0"><?= $page_title ?? 'Dashboard' ?></h3>
                    <div class="text-muted">
                        <i class="fas fa-user-circle"></i> <?= $_SESSION['nama_lengkap'] ?>
                        <span class="badge bg-primary"><?= ucfirst($_SESSION['level']) ?></span>
                    </div>
                </div>

                <?php if (isset($_SESSION['success'])): ?>
                    <?= showAlert($_SESSION['success'], 'success') ?>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <?= showAlert($_SESSION['error'], 'danger') ?>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>