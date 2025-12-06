<?php
include '../includes/auth.php';
include '../includes/db.php';
include '../includes/header.php';

$doctor_id = $_SESSION['user_id'];

// Get existing profile
$query = $conn->query("SELECT * FROM doctor_profiles WHERE doctor_id = $doctor_id");
$data = $query->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $specialization = $_POST['specialization'];
    $education = $_POST['education'];
    $experience = $_POST['experience'];
    $bio = $_POST['bio'];

    // Upload profile picture
    $profile_pic = $data['profile_pic'] ?? null;
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === 0) {
        $target_dir = "../assets/profiles/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        $ext = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
        $new_name = 'doctor_' . $doctor_id . '.' . $ext;
        $target_file = $target_dir . $new_name;

        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target_file)) {
            $profile_pic = $new_name;
        }
    }

    // Insert or update
    $stmt = $conn->prepare("INSERT INTO doctor_profiles 
        (doctor_id, specialization, education, experience, bio, profile_pic)
        VALUES (?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE specialization=?, education=?, experience=?, bio=?, profile_pic=?");

    $stmt->bind_param("issssssssss",
        $doctor_id, $specialization, $education, $experience, $bio, $profile_pic,
        $specialization, $education, $experience, $bio, $profile_pic
    );

    if ($stmt->execute()) {
        echo '<div class="alert alert-success container mt-3">✅ Profile updated successfully!</div>';
    } else {
        echo '<div class="alert alert-danger container mt-3">❌ Error: ' . $stmt->error . '</div>';
    }
}
?>

<div class="container mt-5">
    <h3 class="text-info mb-4">👨‍⚕️ Edit Profile</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Specialization</label>
            <input type="text" name="specialization" class="form-control" value="<?= $data['specialization'] ?? '' ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Education</label>
            <textarea name="education" class="form-control"><?= $data['education'] ?? '' ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Experience</label>
            <textarea name="experience" class="form-control"><?= $data['experience'] ?? '' ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Bio</label>
            <textarea name="bio" class="form-control"><?= $data['bio'] ?? '' ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Profile Picture</label>
            <input type="file" name="profile_pic" class="form-control">
        </div>
        <button type="submit" class="btn btn-info">💾 Save Profile</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
