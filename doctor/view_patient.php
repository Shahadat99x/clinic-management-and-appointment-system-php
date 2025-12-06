<?php
include '../includes/auth.php';
include '../includes/db.php';

if ($_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM appointments WHERE user_id = ? ORDER BY appointment_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patient Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="text-primary mb-4">👋 Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></h2>

        <div class="mb-4">
            <a href="book.php" class="btn btn-success">➕ Book New Appointment</a>
            <a href="../logout.php" class="btn btn-outline-danger ms-2">Logout</a>
        </div>

        <h4>Your Appointments</h4>

        <?php if ($result->num_rows > 0): ?>
            <table class="table table-bordered table-striped mt-3">
                <thead class="table-dark">
                    <tr>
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
                            <td><?= htmlspecialchars($row['service'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['specialization'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['doctor_name'] ?? '') ?></td>
                            <td><?= nl2br(htmlspecialchars($row['problem_details'] ?? '')) ?></td>
                            <td><?= htmlspecialchars($row['appointment_date']) ?></td>
                            <td><?= htmlspecialchars($row['appointment_time']) ?></td>
                            <td>
                                <span class="badge 
                                    <?= $row['status'] === 'Confirmed' ? 'bg-success' : 
                                       ($row['status'] === 'Cancelled' ? 'bg-danger' : 'bg-secondary') ?>">
                                    <?= htmlspecialchars($row['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info mt-3">You haven’t booked any appointments yet.</div>
        <?php endif; ?>
    </div>
</body>
</html>
