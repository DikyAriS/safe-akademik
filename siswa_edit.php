<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
require 'config.php';

$id = (int)$_GET['id'];  // validasi integer

// Ambil data mahasiswa
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$student = $res->fetch_assoc();

$id = (int)$_GET['id']; // Cast ke integer

// ✅ FIX SQL Injection Select
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = $_POST['nim'];
    $name = $_POST['name'];
    $prodi = $_POST['prodi'];

    // ✅ FIX SQL Injection Update
    $stmt = $conn->prepare("UPDATE students SET nim=?, name=?, prodi=? WHERE id=?");
    $stmt->bind_param("sssi", $nim, $name, $prodi, $id);
    $stmt->execute();
    $stmt->close();
    
    header('Location: siswa.php');
    exit;
}}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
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
            <h1>Edit Mahasiswa</h1>
        </header>
        <?php if($student): ?>
        <form method="POST" class="form-card">
            <div class="form-group">
                <label>NIM</label>
                <input type="text" name="nim" value="<?= htmlspecialchars($student['nim']) ?>" required>
            </div>
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Prodi</label>
                <input type="text" name="prodi" value="<?= htmlspecialchars($student['prodi']) ?>" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="siswa.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
        <?php else: ?>
            <div class="alert">Data tidak ditemukan.</div>
        <?php endif; ?>
    </main>
</div>
</body>
</html>