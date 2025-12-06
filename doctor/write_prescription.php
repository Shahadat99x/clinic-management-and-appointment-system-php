<?php
include '../includes/auth.php';
include '../includes/db.php';
include '../includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'doctor') {
    header('Location: ../login.php');
    exit;
}

$patient_id = $_GET['patient_id'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $appointment_id = $_POST['appointment_id'];
    $doctor_id = $_SESSION['user_id'];
    $patient_id = $_POST['patient_id'];
    $text = $_POST['prescription_text'];

    $stmt = $conn->prepare("INSERT INTO prescriptions (appointment_id, doctor_id, patient_id, text) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiis", $appointment_id, $doctor_id, $patient_id, $text);
    $stmt->execute();

    echo '<div class="alert alert-success container mt-3">✅ Prescription submitted successfully!</div>';
}
?>

<div class="container mt-5">
    <h3 class="text-primary">📝 Write Prescription</h3>
    <form method="POST" class="mt-4">
        <div class="mb-3">
            <label class="form-label">Appointment ID</label>
            <input type="number" name="appointment_id" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Patient ID</label>
            <input type="number" name="patient_id" class="form-control" required value="<?= htmlspecialchars($patient_id) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Prescription</label>
            <textarea name="prescription_text" class="form-control" rows="6" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
