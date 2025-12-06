<?php
include '../includes/auth.php';
include '../includes/db.php';
include '../includes/header.php';

$patient_id = $_SESSION['user_id'];
$query = $conn->query("SELECT * FROM lab_reports WHERE patient_id = $patient_id ORDER BY uploaded_at DESC");
?>

<div class="container mt-5">
    <h3 class="text-dark mb-4">🧪 My Lab Reports</h3>

    <?php if ($query->num_rows > 0): ?>
        <?php while ($row = $query->fetch_assoc()): ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($row['report_title']) ?></h5>
                    <p><strong>Uploaded:</strong> <?= $row['uploaded_at'] ?></p>
                    <a href="../assets/reports/<?= htmlspecialchars($row['file_path']) ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                        📥 View / Download Report
                    </a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info">No lab reports available yet.</div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
