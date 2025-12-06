<?php
include '../includes/auth.php';
include '../includes/db.php';

if ($_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}

if (isset($_GET['id'])) {
    $appointment_id = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];

    // Ensure appointment belongs to this user
    $stmt = $conn->prepare("UPDATE appointments SET status = 'Cancelled' WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $appointment_id, $user_id);
    $stmt->execute();
}

header("Location: dashboard.php");
exit;
?>
