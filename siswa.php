<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
require 'config.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$students = [];
$total_rows = 0;
$total_pages = 1;

if (!empty($search)) {
    // ✅ FIX SQL Injection Search: Prepared Statement dengan wildcard
    $searchTerm = "%" . $search . "%";
    $stmt = $conn->prepare("SELECT * FROM students WHERE name LIKE ? OR nim LIKE ?");
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
    }
    $total_pages = 1;
    $stmt->close();
} else {
    $query = "SELECT * FROM students LIMIT $limit OFFSET $offset";
    $count_query = "SELECT COUNT(*) as total FROM students";

    $result = mysqli_query($conn, $query);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $students[] = $row;
        }
    }

    $count_res = mysqli_query($conn, $count_query);
    $total_rows = mysqli_fetch_assoc($count_res)['total'];
    $total_pages = ceil($total_rows / $limit);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app-container">
    <aside class="sidebar">
        <div class="sidebar-brand"><h2>🎓 US</h2><p>Akademik</p></div>
        <nav>
            <a href="dashboard.php">📊 Dashboard</a>
            <a href="siswa.php" class="active">📋 Mahasiswa</a>
            <a href="logout.php" class="logout-link">🚪 Logout</a>
        </nav>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <h1>Daftar Mahasiswa</h1>
            <div class="user-info">
                <span>👤 <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
        </header>

        <div class="toolbar">
            <form method="GET" action="" class="search-form">
                <input type="text" name="search" placeholder="Cari nama atau NIM..." value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>">
                <button type="submit">Cari</button>
            </form>
            <a href="siswa_tambah.php" class="btn btn-primary">+ Tambah Mahasiswa</a>
        </div>

        <?php if (!empty($search)): ?>
            <div class="search-info">Hasil pencarian untuk: <strong><?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?></strong></div>
        <?php endif; ?>

        <table class="data-table">
            <thead>
                <tr><th>NIM</th><th>Nama</th><th>Prodi</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php foreach ($students as $s): ?>
                <tr>
                    <td data-label="NIM"><?= htmlspecialchars($s['nim'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td data-label="Nama"><?= htmlspecialchars($s['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td data-label="Prodi"><?= htmlspecialchars($s['prodi'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td data-label="Aksi">
                        <a href="detail.php?id=<?= (int)$s['id']; ?>" class="btn btn-sm">Detail</a>
                        <a href="siswa_edit.php?id=<?= (int)$s['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="siswa_hapus.php?id=<?= (int)$s['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <?php if (empty($search)): ?>
        <div class="pagination">
            <?php for($i=1; $i<=$total_pages; $i++): ?>
                <a href="?page=<?= $i; ?>" class="<?= ($i==$page)?'active':''; ?>"><?= $i; ?></a>
            <?php endfor; ?>
        </div>
        <?php endif; ?>
    </main>
</div>
</body>
</html>