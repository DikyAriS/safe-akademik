<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = trim($_POST['nim'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $prodi = trim($_POST['prodi'] ?? '');

    $stmt = $conn->prepare("INSERT INTO students (nim, name, prodi) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nim, $name, $prodi);
    $stmt->execute();
    $stmt->close();

    header('Location: siswa.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>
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
            <a href="dashboard.php">📊 Dashboard</a>
            <a href="siswa.php">📋 Mahasiswa</a>
            <a href="logout.php" class="logout-link">🚪 Logout</a>
        </nav>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <h1>Tambah Mahasiswa</h1>
        </header>
        <form method="POST" class="form-card">
            <div class="form-group">
                <label>NIM</label>
                <input type="text" name="nim" required>
            </div>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Program Studi</label>
                <input type="text" name="prodi" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="siswa.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </main>
</div>
</body>
</html>