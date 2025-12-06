<?php
include '../includes/auth.php';
include '../includes/db.php';
include '../includes/header.php';

$user_id = $_SESSION['user_id'];
$doctor_id = 1; // 🔁 hardcoded for now (improve later)

$result = $conn->query("SELECT * FROM messages 
    WHERE (sender_id = $user_id AND receiver_id = $doctor_id)
       OR (sender_id = $doctor_id AND receiver_id = $user_id)
    ORDER BY sent_at ASC");
?>

<div class="container mt-5">
    <h4 class="mb-4 text-primary">💬 Chat with Doctor</h4>

    <div class="border rounded p-3 mb-4 bg-light" style="max-height: 400px; overflow-y: auto;">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="mb-2">
                <strong><?= $row['sender_id'] == $user_id ? 'You' : 'Dr. Rahman' ?>:</strong>
                <span><?= nl2br(htmlspecialchars($row['content'])) ?></span><br>
                <small class="text-muted"><?= $row['sent_at'] ?></small>
            </div>
        <?php endwhile; ?>
    </div>

    <form action="../includes/send_message.php" method="POST">
        <input type="hidden" name="receiver_id" value="<?= $doctor_id ?>">
        <div class="mb-3">
            <textarea name="content" class="form-control" rows="3" placeholder="Type your message..." required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Send</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
