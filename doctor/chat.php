<?php
include '../includes/auth.php';
include '../includes/db.php';
include '../includes/header.php';

if ($_SESSION['role'] !== 'doctor') {
    header("Location: ../login.php");
    exit;
}

$doctor_id = $_SESSION['user_id'];
$patient_id = $_GET['patient_id'] ?? 0;

if (!$patient_id) {
    echo '<div class="alert alert-danger container mt-5">❌ No patient selected.</div>';
    include '../includes/footer.php';
    exit;
}

// Fetch messages between doctor and patient
$result = $conn->query("SELECT * FROM messages 
    WHERE (sender_id = $doctor_id AND receiver_id = $patient_id)
       OR (sender_id = $patient_id AND receiver_id = $doctor_id)
    ORDER BY sent_at ASC");
?>

<div class="container mt-5">
    <h4 class="mb-4 text-primary">💬 Chat with Patient #<?= $patient_id ?></h4>

    <div class="border rounded p-3 mb-4 bg-light" style="max-height: 400px; overflow-y: auto;">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="mb-3">
                <strong><?= $row['sender_id'] == $doctor_id ? 'You' : 'Patient' ?>:</strong>
                <span><?= nl2br(htmlspecialchars($row['content'])) ?></span><br>
                <small class="text-muted"><?= $row['sent_at'] ?></small>
            </div>
        <?php endwhile; ?>
    </div>

    <form action="../includes/send_message.php" method="POST">
        <input type="hidden" name="receiver_id" value="<?= $patient_id ?>">
        <div class="mb-3">
            <textarea name="content" class="form-control" rows="3" placeholder="Type your message..." required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Send</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
