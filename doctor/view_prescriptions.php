<?php
include '../includes/auth.php';
include '../includes/db.php';
include '../includes/header.php';

$doctor_id = $_SESSION['user_id'];
$query = $conn->query("SELECT * FROM prescriptions WHERE doctor_id = $doctor_id ORDER BY date_issued DESC");
?>

<div class="container mt-5">
    <h3 class="text-secondary mb-4">📄 Prescriptions Given</h3>

    <?php if ($query->num_rows > 0): ?>
        <?php while ($row = $query->fetch_assoc()): ?>
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <p><strong>🕒 Date:</strong> <?= $row['date_issued'] ?></p>
                    <p><strong>🧑‍🤝‍🧑 Patient ID:</strong> <?= $row['patient_id'] ?></p>
                    <p><strong>💊 Prescription:</strong></p>
                    <div class="bg-light border rounded p-3">
                        <?= nl2br(htmlspecialchars($row['text'])) ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info">No prescriptions found.</div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
