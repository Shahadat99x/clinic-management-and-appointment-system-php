<?php
include '../includes/auth.php';
include '../includes/db.php';
include '../includes/header.php';

$patient_id = $_SESSION['user_id'];

// Get prescriptions for this patient
$query = $conn->query("SELECT * FROM prescriptions WHERE patient_id = $patient_id ORDER BY date_issued DESC");
?>

<div class="container mt-5">
    <h3 class="text-primary mb-4">📋 My Prescriptions</h3>

    <?php if ($query->num_rows > 0): ?>
        <table class="table table-bordered" id="prescriptionsTable">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Date Issued</th>
                    <th>Doctor ID</th>
                    <th>Prescription</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; while ($row = $query->fetch_assoc()): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= $row['date_issued'] ?></td>
                        <td><?= htmlspecialchars($row['doctor_id']) ?></td>
                        <td><?= nl2br(htmlspecialchars($row['text'])) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">No prescriptions found yet.</div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>

<!-- DataTables export support -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>

<script>
    $(document).ready(function () {
        $('#prescriptionsTable').DataTable({
            dom: 'Bfrtip',
            buttons: ['csv', 'pdf', 'print']
        });
    });
</script>
