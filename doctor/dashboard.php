<?php
include '../includes/auth.php';
include '../includes/db.php';
include '../includes/header.php';

if ($_SESSION['role'] !== 'doctor') {
    header("Location: ../login.php");
    exit;
}

$doctor_id = $_SESSION['user_id'];
$doctor_name = $_SESSION['user_name'];

// Fetch doctor's profile
$profile = $conn->query("SELECT * FROM doctor_profiles WHERE doctor_id = $doctor_id")->fetch_assoc();
$profile_pic = $profile['profile_pic'] ?? 'default.png';
$pic_path = file_exists("../assets/profiles/$profile_pic") ? "../assets/profiles/$profile_pic" : "../assets/profiles/default.png";

// Stats
$totalAppointments = $conn->query("SELECT COUNT(*) as total FROM appointments WHERE doctor_name = '$doctor_name'")->fetch_assoc()['total'];
$totalPrescriptions = $conn->query("SELECT COUNT(*) as total FROM prescriptions WHERE doctor_id = $doctor_id")->fetch_assoc()['total'];
$totalReports = $conn->query("SELECT COUNT(*) as total FROM lab_reports WHERE doctor_id = $doctor_id")->fetch_assoc()['total'];

// Appointments
$result = $conn->query("SELECT * FROM appointments WHERE doctor_name = '$doctor_name' ORDER BY appointment_date DESC");
?>

<div class="container py-4">

    <!-- Profile Card -->
    <div class="card mb-4 shadow-sm" style="max-width: 540px;">
        <div class="row g-0">
            <div class="col-md-4 text-center bg-light d-flex align-items-center justify-content-center p-2">
                <img src="<?= $pic_path ?>" class="img-fluid rounded-circle" style="width: 100px; height: 100px; object-fit: cover;" alt="Profile Picture">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($doctor_name) ?></h5>
                    <p class="card-text"><strong>Specialization:</strong> <?= htmlspecialchars($profile['specialization'] ?? 'Not set') ?></p>
                    <p class="card-text"><strong>Education:</strong> <?= htmlspecialchars($profile['education'] ?? 'Not set') ?></p>
                    <p class="card-text"><strong>Experience:</strong> <?= htmlspecialchars($profile['experience'] ?? 'Not set') ?></p>
                    <p class="card-text"><strong>Bio:</strong> <?= nl2br(htmlspecialchars($profile['bio'] ?? 'Not set')) ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">📅 Appointments</h5>
                    <p class="card-text fs-4"><?= $totalAppointments ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">💊 Prescriptions</h5>
                    <p class="card-text fs-4"><?= $totalPrescriptions ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-dark mb-3">
                <div class="card-body">
                    <h5 class="card-title">🧪 Lab Reports</h5>
                    <p class="card-text fs-4"><?= $totalReports ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card p-3 mb-4">
        <h5>🛠️ Quick Actions</h5>
        <div class="d-flex flex-wrap gap-2">
            <a href="write_prescription.php" class="btn btn-outline-primary btn-sm">📝 Write Prescription</a>
            <a href="view_prescriptions.php" class="btn btn-outline-secondary btn-sm">📄 View Prescriptions</a>
            <a href="upload_report.php" class="btn btn-outline-success btn-sm">📤 Upload Lab Report</a>
            <a href="view_reports.php" class="btn btn-outline-dark btn-sm">🔍 View Lab Reports</a>
            <a href="my_patients.php" class="btn btn-outline-dark btn-sm">
    👥 My Patients
</a>

            <a href="edit_profile.php" class="btn btn-outline-info btn-sm">👨‍⚕️ Edit Profile</a>
        </div>
    </div>

    <!-- Appointment Table -->
    <h2 class="mb-3 text-primary">📋 Appointment Dashboard</h2>
    <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered table-striped align-middle" id="appointmentsTable">
            <thead class="table-dark">
                <tr>
                    <th>Patient</th>
                    <th>Email</th>
                    <th>Service</th>
                    <th>Specialization</th>
                    <th>Doctor</th>
                    <th>Problem</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['email'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['service'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['specialization'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['doctor_name'] ?? '') ?></td>
                        <td><?= nl2br(htmlspecialchars($row['problem_details'] ?? '')) ?></td>
                        <td><?= htmlspecialchars($row['appointment_date']) ?></td>
                        <td><?= htmlspecialchars($row['appointment_time']) ?></td>
                        <td>
                            <?php if ($row['status'] === 'pending'): ?>
                                <a href="update_status.php?id=<?= $row['id'] ?>&status=confirmed" class="btn btn-sm btn-success">&#10004; Confirm</a>
                                <a href="update_status.php?id=<?= $row['id'] ?>&status=cancelled" class="btn btn-sm btn-danger">&#10006; Cancel</a>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?= htmlspecialchars($row['status']) ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">No appointments found.</div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>

<!-- DataTables Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>

<script>
    $(document).ready(function () {
        $('#appointmentsTable').DataTable({
            dom: 'Bfrtip',
            buttons: ['csv', 'pdf', 'print']
        });
    });
</script>
