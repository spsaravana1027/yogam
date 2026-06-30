<?php
session_start();
if(!isset($_SESSION['admin_auth'])) {
    header("Location: login.php");
    exit();
}
require_once '../config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Yoogam-2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --sidebar-bg: #1a1a2e; --sidebar-hover: #16213e; }
        body { background: #f4f7f6; font-family: 'Inter', sans-serif; }
        .sidebar { width: 250px; height: 100vh; background: var(--sidebar-bg); position: fixed; color: white; transition: all 0.3s; }
        .sidebar-header { padding: 30px 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .nav-link { color: rgba(255,255,255,0.7) !important; padding: 15px 25px; transition: 0.3s; }
        .nav-link:hover, .nav-link.active { background: var(--sidebar-hover); color: white !important; border-left: 4px solid #ffd700; }
        .content { margin-left: 250px; padding: 40px; }
        .card { border: none; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .navbar-top { background: white; padding: 15px 40px; margin-left: 250px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h4>Yoogam</h4>
            <small class="text-muted">Direct Control</small>
        </div>
        <nav class="nav flex-column mt-4">
            <a class="nav-link" href="dashboard.php"><i class="fas fa-home me-2"></i> Dashboard</a>
            <a class="nav-link" href="categories.php"><i class="fas fa-list me-2"></i> Categories</a>
            <a class="nav-link" href="courses.php"><i class="fas fa-graduation-cap me-2"></i> Courses</a>
            <a class="nav-link" href="sliders.php"><i class="fas fa-images me-2"></i> Sliders</a>
            <a class="nav-link" href="registrations.php"><i class="fas fa-users me-2"></i> Student Registrations</a>
            <a class="nav-link" href="teacher_registrations.php"><i class="fas fa-chalkboard-teacher me-2"></i> Teacher Applications</a>
            <div class="mt-auto px-4 mb-4">
                <a href="logout.php" class="btn btn-outline-danger w-100">Logout</a>
            </div>
        </nav>
    </div>
    <div class="navbar-top d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Control Center</h5>
        <div class="user-info">
            Welcome, <strong><?php echo $_SESSION['admin_user']; ?></strong>
        </div>
    </div>
    <div class="content">
