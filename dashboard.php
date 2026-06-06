<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
require 'config.php';

// Statistik – query aman tanpa parameter luar, tapi kita tetap gunakan prepared statement sebagai best practice
$count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM students");
$count_stmt->execute();
$total = $count_stmt->get_result()->fetch_assoc()['total'];

$user_stmt = $conn->prepare("SELECT COUNT(*) as total FROM users");
$user_stmt->execute();
$total_users = $user_stmt->get_result()->fetch_assoc()['total'];

$grade_stmt = $conn->prepare("SELECT COUNT(*) as total FROM grades");
$grade_stmt->execute();
$total_grades = $grade_stmt->get_result()->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Akademik</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app-container">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2>🎓 US</h2>
            <p>Akademik</p>
        </div>
        <nav>
            <a href="dashboard.php" class="active">📊 Dashboard</a>
            <a href="siswa.php">📋 Mahasiswa</a>
            <a href="logout.php" class="logout-link">🚪 Logout</a>
        </nav>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <h1>Dashboard</h1>
            <div class="user-info">
                <!-- Escape output -->
                <span>👤 <?= htmlspecialchars($_SESSION['username']) ?></span>
            </div>
        </header>
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-icon">👨‍🎓</div>
                <div class="stat-details">
                    <h3><?= (int)$total ?></h3>
                    <p>Total Mahasiswa</p>
                </div>
            </div>
            <div class="stat-card green">
                <div class="stat-icon">👥</div>
                <div class="stat-details">
                    <h3><?= (int)$total_users ?></h3>
                    <p>Pengguna Terdaftar</p>
                </div>
            </div>
            <div class="stat-card orange">
                <div class="stat-icon">📝</div>
                <div class="stat-details">
                    <h3><?= (int)$total_grades ?></h3>
                    <p>Data Nilai</p>
                </div>
            </div>
        </div>
        <div class="recent-section">
            <h2>Aktivitas Terbaru</h2>
            <p>Gunakan menu <strong>Mahasiswa</strong> untuk melihat, mencari, dan mengelola data.</p>
        </div>
    </main>
</div>
</body>
</html>