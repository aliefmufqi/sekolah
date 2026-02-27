<?php
require 'koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM sekolah WHERE id = :id");
    $stmt->execute([':id' => $_GET['id']]);
}

header("Location: dashboard.php");
exit;
?>