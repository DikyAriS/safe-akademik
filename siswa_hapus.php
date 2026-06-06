<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
require 'config.php';

// Pastikan ID adalah integer
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ✅ FIX SQL Injection
$stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header('Location: siswa.php');
exit;