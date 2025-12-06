<?php
include '../includes/auth.php';
include '../includes/db.php';
include '../includes/header.php';

// Only allow patients
if ($_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM appointments WHERE user_id = $user_id ORDER BY appointment_date DESC");

// Group appointments
$pending = [];
$confirmed = [];
$cancelled = [];

while ($row = $result->fetch_assoc()) {
    if ($row['status'] === 'pending') {
        $pending[] = $row;
    } elseif ($row['status'] === 'confirmed') {
        $confirmed[] = $row;
    } elseif ($row['status'] === 'cancelled') {
        $cancelled[] = $row;
    }
}
?>

<!-- 👋 Greeting -->
<div class="mb-4">
  <h3 class="text-primary fw-bold">
    👋 Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>
  </h3>
</div>

<!-- Header + Book Button + View Prescriptions -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
  <h4 class="text-dark"><i class="bi bi-calendar-check"></i> My Appointments</h4>
  <div class="d-flex flex-wrap gap-2">
    <a href="book.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Book New Appointment</a>
    <a href="view_prescriptions.php" class="btn btn-outline-primary"><i class="bi bi-capsule"></i> View My Prescriptions</a>
    <a href="view_reports.php" class="btn btn-outline-dark"><i class="bi bi-clipboard-data"></i> View Lab Reports</a>
    <a href="inbox.php" class="btn btn-outline-secondary">
    <i class="bi bi-chat-dots"></i> Message Doctor
</a>


  </div>
</div>

<!-- 🗂 Appointment Cards -->
<?php
function display_section($title, $items, $color, $icon) {
    echo "<h5 class='text-$color mt-4'><i class='bi bi-$icon me-1'></i>$title</h5>";
    if (count($items) === 0) {
        echo "<div class='alert alert-light border'>No $title appointments.</div>";
        return;
    }

    foreach ($items as $row) {
        ?>
        <div class="card shadow-sm mb-3 border-start border-4 border-<?= $color ?>">
            <div class="card-body">
                <h5 class="card-title text-capitalize"><?= htmlspecialchars($row['service']) ?> - <?= htmlspecialchars($row['specialization']) ?></h5>
                <p class="card-text mb-1"><strong>Doctor:</strong> <?= htmlspecialchars($row['doctor_name']) ?></p>
                <p class="card-text mb-1"><strong>Date:</strong> <?= htmlspecialchars($row['appointment_date']) ?> <strong>Time:</strong> <?= htmlspecialchars($row['appointment_time']) ?></p>
                <p class="card-text mb-1"><strong>Problem:</strong> <?= nl2br(htmlspecialchars($row['problem_details'])) ?></p>
                <p class="card-text"><strong>Status:</strong>
                    <span class="badge bg-<?= $row['status'] === 'confirmed' ? 'success' : ($row['status'] === 'cancelled' ? 'danger' : 'warning') ?>">
                        <?= ucfirst($row['status']) ?>
                    </span>
                </p>
                <?php if ($row['status'] === 'pending'): ?>
                    <a href="cancel_appointment.php?id=<?= $row['id'] ?>" class="btn btn-outline-danger btn-sm"><i class="bi bi-x-circle"></i> Cancel</a>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
}

display_section('Pending', $pending, 'warning', 'hourglass-split');
display_section('Confirmed', $confirmed, 'success', 'check-circle');
display_section('Cancelled', $cancelled, 'danger', 'x-octagon');
?>

<!-- 🧾 Export Buttons -->
<h5 class="mt-5"><i class="bi bi-file-earmark-arrow-down"></i> Export My Appointments</h5>
<p class="text-muted">Click below to download or print your full appointment list:</p>
<div class="mb-3" id="exportButtons"></div>

<!-- Hidden export-only table -->
<div style="display: none;">
  <table id="exportTable">
    <thead>
      <tr>
        <th>Date</th>
        <th>Time</th>
        <th>Service</th>
        <th>Specialization</th>
        <th>Doctor</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach (array_merge($pending, $confirmed, $cancelled) as $row): ?>
        <tr>
          <td><?= htmlspecialchars($row['appointment_date']) ?></td>
          <td><?= htmlspecialchars($row['appointment_time']) ?></td>
          <td><?= htmlspecialchars($row['service']) ?></td>
          <td><?= htmlspecialchars($row['specialization']) ?></td>
          <td><?= htmlspecialchars($row['doctor_name']) ?></td>
          <td><?= ucfirst($row['status']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<!-- Export Libraries (load only here) -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">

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
    const table = $('#exportTable');
    if (table.length) {
      const dt = table.DataTable({
        dom: 'B',
        buttons: [
          {
            extend: 'csv',
            text: '<i class="bi bi-file-earmark-spreadsheet"></i> CSV',
            className: 'btn btn-success me-2 mb-2'
          },
          {
            extend: 'pdf',
            text: '<i class="bi bi-file-earmark-pdf"></i> PDF',
            className: 'btn btn-danger me-2 mb-2'
          },
          {
            extend: 'print',
            text: '<i class="bi bi-printer"></i> Print',
            className: 'btn btn-secondary mb-2'
          }
        ]
      });

      dt.buttons().container().appendTo('#exportButtons');
    }
  });
</script>

<?php include '../includes/footer.php'; ?>
