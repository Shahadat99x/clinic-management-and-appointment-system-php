<?php
include '../includes/auth.php';
include '../includes/db.php';
include '../includes/header.php';

// Only allow doctors
if ($_SESSION['role'] !== 'doctor') {
    header("Location: ../login.php");
    exit;
}

$doctor_name = $_SESSION['user_name'];

// Fetch distinct patients from appointments
$query = $conn->query("SELECT DISTINCT user_id, name, email FROM appointments WHERE doctor_name = '$doctor_name'");
?>

<div class="container mt-5">
    <h3 class="text-primary mb-4">👥 My Patients</h3>

    <?php if ($query->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Patient Name</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $query->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td>
                                <!-- Link to chat -->
                                <a href="chat.php?patient_id=<?= $row['user_id'] ?>" class="btn btn-outline-secondary btn-sm">
                                    💬 Message
                                </a>
                                <!-- Link to write prescription -->
                                <a href="write_prescription.php?patient_id=<?= $row['user_id'] ?>" class="btn btn-outline-success btn-sm">
                                    💊 Prescribe
                                </a>
                                <!-- Link to upload report -->
                                <a href="upload_report.php?patient_id=<?= $row['user_id'] ?>" class="btn btn-outline-primary btn-sm">
                                    🧪 Upload Report
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No patients found.</div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
