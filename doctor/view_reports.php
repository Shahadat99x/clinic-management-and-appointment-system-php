<?php
include '../includes/auth.php';
include '../includes/db.php';
include '../includes/header.php';

$doctor_id = $_SESSION['user_id'];
$query = $conn->query("SELECT * FROM lab_reports WHERE doctor_id = $doctor_id ORDER BY uploaded_at DESC");
?>

<div class="container mt-5">
    <h3 class="text-dark">🔍 Uploaded Lab Reports</h3>

    <?php while ($row = $query->fetch_assoc()): ?>
        <div class="card mt-3 shadow-sm">
            <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($row['report_title']) ?></h5>
                <p><strong>Patient ID:</strong> <?= $row['patient_id'] ?></p>
                <a href="../assets/reports/<?= htmlspecialchars($row['file_path']) ?>" target="_blank" class="btn btn-outline-primary btn-sm">View Report</a>
                <p class="text-muted mt-2"><small>Uploaded: <?= $row['uploaded_at'] ?></small></p>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php include '../includes/footer.php'; ?>
