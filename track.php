<?php
include 'includes/db.php';
include 'includes/header_index.php';

$tracking_code = $_GET['code'] ?? '';
$appointment = $report = null;
$error = '';

if ($tracking_code) {
    // Get appointment info
    $stmt = $conn->prepare("SELECT * FROM appointments WHERE tracking_code = ?");
    $stmt->bind_param("s", $tracking_code);
    $stmt->execute();
    $result = $stmt->get_result();
    $appointment = $result->fetch_assoc();

    if ($appointment) {
        // Check for lab report
        $rp_stmt = $conn->prepare("SELECT * FROM lab_reports WHERE tracking_code = ?");
        $rp_stmt->bind_param("s", $tracking_code);
        $rp_stmt->execute();
        $rp_result = $rp_stmt->get_result();
        $report = $rp_result->fetch_assoc();
    } else {
        $error = "❌ No appointment found for this tracking code.";
    }
}
?>

<div class="container my-5" style="max-width: 700px;">
    <div class="card shadow p-4">
        <h3 class="text-primary mb-4">
            <i class="bi bi-search"></i> Track Appointment & Report
        </h3>

        <form method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="code" class="form-control" placeholder="Enter your tracking code (e.g. APT-XXXXXX)" required value="<?= htmlspecialchars($tracking_code); ?>">
                <button type="submit" class="btn btn-primary">Track</button>
            </div>
        </form>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error; ?></div>
        <?php elseif ($appointment): ?>
            <div class="alert alert-success">
                <p><strong>Status:</strong> <?= htmlspecialchars($appointment['status']); ?></p>
                <p><strong>Doctor:</strong> <?= htmlspecialchars($appointment['doctor_name']); ?></p>
                <p><strong>Specialization:</strong> <?= htmlspecialchars($appointment['specialization']); ?></p>
                <p><strong>Appointment Date:</strong> <?= htmlspecialchars($appointment['appointment_date']); ?> at <?= htmlspecialchars($appointment['appointment_time']); ?></p>
            </div>

            <?php if ($report): ?>
                <div class="alert alert-info">
                    <p><strong>Lab Report:</strong> <?= htmlspecialchars($report['report_title']); ?></p>
                    <a href="/App/assets/reports/<?= urlencode($report['file_path']); ?>" target="_blank" class="btn btn-success">
                        <i class="bi bi-file-earmark-arrow-down"></i> Download Report
                    </a>
                </div>
            <?php else: ?>
                <div class="alert alert-warning">Lab report not yet uploaded.</div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer_index.php'; ?>
