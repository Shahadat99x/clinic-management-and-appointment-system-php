<?php
include '../includes/db.php';
include '../includes/auth.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

include '../includes/header.php';
?>

<div class="container mt-5">
    <h2 class="text-primary">🛠️ Admin Dashboard</h2>

    <div class="row mt-4">
        <div class="col-md-3 mb-3">
            <a href="doctor.php" class="btn btn-outline-primary w-100">👨‍⚕️ Manage Doctors</a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="patients.php" class="btn btn-outline-success w-100">👤 Manage Patients</a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="appointments.php" class="btn btn-outline-info w-100">📅 View Appointments</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
