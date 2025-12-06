<?php
include '../includes/db.php';
include '../includes/auth.php';

if ($_SESSION['role'] !== 'doctor') {
    header("Location: ../login.php");
    exit;
}

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = intval($_GET['id']);
    $status = $_GET['status'];

    $allowed = ['confirmed', 'cancelled'];

    if (in_array($status, $allowed)) {
        $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
    }
}

header("Location: dashboard.php");
exit;
?>
