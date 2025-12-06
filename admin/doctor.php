<?php
include '../includes/auth.php';
include '../includes/db.php';
include '../includes/header.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$result = $conn->query("SELECT * FROM users WHERE role = 'doctor'");
?>

<div class="container mt-5">
    <h3 class="text-primary mb-4"><i class="bi bi-person-badge"></i> All Doctors</h3>
    <div class="mb-3">
    <a href="create_doctor.php" class="btn btn-success">
        ➕ Add New Doctor
    </a>
</div>


    <table class="table table-bordered">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= $row['created_at'] ?? '-' ?></td>
                    <td>
                        <!-- Optional reverse role change -->
                        <a href="make_patient.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-warning">Make Patient</a>
                        <a href="delete_user.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this doctor?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
