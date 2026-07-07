<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect to login if user session is not active
if (!isset($_SESSION['user_id'])) {
    $_SESSION['flash_error'] = 'Anda harus login terlebih dahulu untuk mengakses halaman ini!';
    header('Location: login.php');
    exit;
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>siZoo - Zoo Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="app-container">
        <!-- Sidebar Navigation -->
        <?php include 'sidebar.php'; ?>

        <!-- Main Workspace Area -->
        <main class="main-content">
            <!-- Top Header -->
            <header class="top-header">
                <div class="top-header-left">
                    <button id="sidebar-toggle" class="btn-toggle-sidebar" title="Toggle Sidebar">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <h1>
                        <?php
                        switch ($current_page) {
                            case 'index.php':
                                echo 'Dashboard';
                                break;
                            case 'data-hewan.php':
                                echo 'Data Hewan';
                                break;
                            case 'tambah-hewan.php':
                                echo 'Tambah Hewan';
                                break;
                            case 'edit-hewan.php':
                                echo 'Edit Hewan';
                                break;
                            default:
                                echo 'siZoo Admin';
                        }
                        ?>
                    </h1>
                </div>
                <div class="user-profile">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                    </div>
                    <div class="user-info">
                        <div class="user-name">
                            
                            <?php echo htmlspecialchars($_SESSION['username']); ?>
                        </div>

                                                    <div class="user-role">
                            <?php echo ($_SESSION['role'] === 'admin') ? 'Administrator' : 'Petugas'; ?>
                        </div>
                    </div>
                </div>
            </header>