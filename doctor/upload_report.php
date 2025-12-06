<?php
include '../includes/auth.php';
include '../includes/db.php';
include '../includes/header.php';

$patient_id = $_GET['patient_id'] ?? '';
$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_SESSION['user_id'];
    $title = $_POST['report_title'];

    $file = $_FILES['report_file'];
    $target_dir = "../assets/reports/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);

    $filename = time() . "_" . basename($file["name"]);
    $target_file = $target_dir . $filename;

    // ✅ Step 1: Fetch latest appointment tracking code for this patient
    $code_stmt = $conn->prepare("SELECT tracking_code FROM appointments WHERE user_id = ? ORDER BY appointment_date DESC, appointment_time DESC LIMIT 1");
    $code_stmt->bind_param("i", $patient_id);
    $code_stmt->execute();
    $code_result = $code_stmt->get_result();
    $tracking_code = '';
    if ($code_result->num_rows > 0) {
        $tracking_code = $code_result->fetch_assoc()['tracking_code'];
    }

    // ✅ Step 2: Upload file and insert into lab_reports
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        $stmt = $conn->prepare("INSERT INTO lab_reports (patient_id, doctor_id, report_title, file_path, tracking_code) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisss", $patient_id, $doctor_id, $title, $filename, $tracking_code);
        $stmt->execute();
        $success = "✅ Report uploaded successfully!";
    } else {
        $error = "❌ File upload failed.";
    }
}
?>

<div class="container mt-5" style="max-width: 700px;">
    <div class="card shadow-lg border-0 p-4">
        <h3 class="text-success mb-3"><i class="bi bi-upload"></i> Upload Lab Report</h3>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success; ?></div>
        <?php elseif ($error): ?>
            <div class="alert alert-danger"><?= $error; ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="mt-3">
            <div class="mb-3">
                <label class="form-label">Patient ID</label>
                <input type="number" name="patient_id" class="form-control" required value="<?= htmlspecialchars($patient_id) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Report Title</label>
                <input type="text" name="report_title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Report File (PDF/Image)</label>
                <input type="file" name="report_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
            </div>

            <button type="submit" class="btn btn-gradient btn-lg w-100">
                <i class="bi bi-cloud-arrow-up"></i> Upload Report
            </button>
        </form>

        <style>
            .btn-gradient {
                background: linear-gradient(to right, #4caf50, #81c784);
                color: white;
                font-weight: 600;
                border: none;
                border-radius: 30px;
                transition: 0.3s;
            }
            .btn-gradient:hover {
                background: linear-gradient(to right, #388e3c, #66bb6a);
                color: white;
            }
        </style>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
