<?php
include '../includes/auth.php';
include '../includes/db.php';
include '../includes/header.php';

if ($_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $specialization = $_POST['specialization'];
    $education = $_POST['education'];
    $experience = $_POST['experience'];
    $bio = $_POST['bio'];
    $profile_pic = null;

    // Handle file upload
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "../assets/profiles/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $filename = time() . "_" . basename($_FILES["profile_pic"]["name"]);
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
            $profile_pic = $filename;
        } else {
            $error = "❌ File upload failed!";
        }
    }

    // Proceed only if no upload error
    if (!$error) {
        // Check if email already exists
        $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows > 0) {
            $error = "Email already in use!";
        } else {
            // Insert into users table
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'doctor')");
            $stmt->bind_param("sss", $name, $email, $password);
            $stmt->execute();
            $doctor_id = $conn->insert_id;

            // Insert into doctor_profiles table (with name and profile_pic)
            $stmt2 = $conn->prepare("INSERT INTO doctor_profiles (doctor_id, name, specialization, education, experience, bio, profile_pic) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt2->bind_param("issssss", $doctor_id, $name, $specialization, $education, $experience, $bio, $profile_pic);
            $stmt2->execute();

            $success = "✅ Doctor added successfully!";
        }
    }
}
?>

<div class="container mt-5">
    <h3 class="text-success mb-3">➕ Add New Doctor</h3>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Specialization</label>
            <input type="text" name="specialization" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Education</label>
            <input type="text" name="education" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Experience</label>
            <input type="text" name="experience" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Bio</label>
            <textarea name="bio" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label>Profile Picture</label>
            <input type="file" name="profile_pic" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary">Create Doctor</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
