<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
require 'config.php';

// Validasi id pastikan Integer
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ✅ FIX SQL Injection pada pengambilan data user
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

$grades = [];
if ($student) {
    $stmt = $conn->prepare("SELECT * FROM grades WHERE student_id = ?");
    $stmt->bind_param("i", $student['id']);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($g = $res->fetch_assoc()) {
        $grades[] = $g;
    }
    $stmt->close();
}

// ✅ FIX SQL Injection pada Insert Komentar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    $comment = $_POST['comment'];
    $stmt = $conn->prepare("INSERT INTO comments (student_id, comment) VALUES (?, ?)");
    $stmt->bind_param("is", $id, $comment);
    $stmt->execute();
    $stmt->close();
    header("Location: detail.php?id=$id");
    exit;
}

// ✅ FIX SQL Injection pada Insert Nilai
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['course'])) {
    $course = $_POST['course'];
    $grade_val = $_POST['grade'];
    $notes = $_POST['notes'];
    
    $stmt = $conn->prepare("INSERT INTO grades (student_id, course, grade, notes) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $id, $course, $grade_val, $notes);
    $stmt->execute();
    $stmt->close();
    header("Location: detail.php?id=$id");
    exit;
}

$comments = [];
if ($student) {
    $stmt = $conn->prepare("SELECT * FROM comments WHERE student_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($c = $res->fetch_assoc()) {
        $comments[] = $c;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mahasiswa</title>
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
            <h1>Detail Mahasiswa</h1>
        </header>
        <?php if ($student): ?>
            <div class="profile-header">
                <div class="profile-avatar">👤</div>
                <div class="profile-info">
                    <h2><?= htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8'); ?></h2>
                    <p><strong>NIM:</strong> <?= htmlspecialchars($student['nim'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><strong>Program Studi:</strong> <?= htmlspecialchars($student['prodi'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
            </div>

            <div class="section-card">
                <h3>📖 Daftar Nilai</h3>
                <table class="data-table">
                    <thead><tr><th>Mata Kuliah</th><th>Nilai</th><th>Catatan</th></tr></thead>
                    <tbody>
                    <?php foreach ($grades as $g): ?>
                        <tr>
                            <td data-label="Mata Kuliah"><?= htmlspecialchars($g['course'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td data-label="Nilai"><?= htmlspecialchars($g['grade'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td data-label="Catatan"><?= htmlspecialchars($g['notes'], ENT_QUOTES, 'UTF-8'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>

                <h4>Tambah Nilai</h4>
                <form method="POST" class="inline-form">
                    <input type="text" name="course" placeholder="Mata Kuliah" required>
                    <input type="text" name="grade" placeholder="Nilai (A, B+)" required>
                    <input type="text" name="notes" placeholder="Catatan">
                    <button type="submit" class="btn btn-sm">Simpan</button>
                </form>
            </div>

            <div class="section-card">
                <h3>💬 Komentar Dosen</h3>
                <?php foreach ($comments as $c): ?>
                    <div class="comment-box">
                        <div class="comment-meta">📅 <?= $c['created_at']; ?></div>
                        <div class="comment-text"><?= htmlspecialchars($c['comment'], ENT_QUOTES, 'UTF-8'); ?></div>
                    </div>
                <?php endforeach; ?>

                <form method="POST" class="comment-form">
                    <textarea name="comment" rows="3" placeholder="Tulis komentar..."></textarea>
                    <button type="submit" class="btn">Kirim Komentar</button>
                </form>
            </div>
        <?php else: ?>
            <div class="alert">Mahasiswa tidak ditemukan.</div>
        <?php endif; ?>
    </main>
</div>
</body>
</html>