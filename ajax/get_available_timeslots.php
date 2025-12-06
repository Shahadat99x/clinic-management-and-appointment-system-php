<?php
include '../includes/auth.php';
include '../includes/db.php';
include '../includes/header.php';

$success = $error = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name             = trim($_POST['name']);
    $email            = trim($_POST['email']);
    $service          = trim($_POST['service']);
    $date             = $_POST['appointment_date'];
    $time             = $_POST['appointment_time'];
    $specialization   = $_POST['specialization'];
    $doctor_name      = $_POST['doctor_name'];
    $problem_details  = trim($_POST['problem_details']);
    $user_id          = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO appointments (user_id, name, email, service, appointment_date, appointment_time, specialization, doctor_name, problem_details) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssssss", $user_id, $name, $email, $service, $date, $time, $specialization, $doctor_name, $problem_details);

    if ($stmt->execute()) {
        require_once '../includes/send_email.php';
        sendBookingEmail($email, $name, $date, $time, $doctor_name);
        $success = "✅ Appointment booked successfully!";
    } else {
        $error = "❌ Error: " . $stmt->error;
    }
}
?>

<div class="mx-auto" style="max-width: 700px;">
    <div class="card shadow-lg border-0 p-4">
        <h3 class="mb-4 text-primary">
            <i class="bi bi-calendar-plus"></i> Book an Appointment
        </h3>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success; ?></div>
        <?php elseif ($error): ?>
            <div class="alert alert-danger"><?= $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Name:</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email:</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Service:</label>
                <select name="service" class="form-select" required>
                    <option value="">-- Select Service --</option>
                    <option value="Consultation">Consultation</option>
                    <option value="Therapy">Therapy</option>
                    <option value="Follow-up">Follow-up</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Specialization:</label>
                <select name="specialization" id="specialization" class="form-select" required onchange="updateDoctors()">
                    <option value="">-- Select Specialization --</option>
                    <?php
                    $specs = $conn->query("SELECT DISTINCT specialization FROM doctor_profiles ORDER BY specialization");
                    while ($row = $specs->fetch_assoc()):
                    ?>
                        <option value="<?= htmlspecialchars($row['specialization']) ?>"><?= htmlspecialchars($row['specialization']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Preferred Doctor:</label>
                <select name="doctor_name" id="doctor_name" class="form-select" required>
                    <option value="">-- Select Doctor --</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Date:</label>
                <input type="date" name="appointment_date" id="appointment_date" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Time:</label>
                <select name="appointment_time" id="appointment_time" class="form-select" required>
                    <option value="">-- Select Time --</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Describe your issue (optional):</label>
                <textarea name="problem_details" class="form-control" placeholder="Briefly describe your symptoms or issue..." rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-check-circle"></i> Book Now
            </button>
        </form>

        <div class="mt-4 text-center">
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">
                ← Back to Dashboard
            </a>
        </div>
    </div>
</div>

<script>
function updateDoctors() {
    const specialization = document.getElementById("specialization").value;
    const doctorSelect = document.getElementById("doctor_name");

    doctorSelect.innerHTML = '<option value="">Loading...</option>';

    fetch('../ajax/get_doctors.php?specialization=' + encodeURIComponent(specialization))
        .then(response => response.json())
        .then(data => {
            doctorSelect.innerHTML = '<option value="">-- Select Doctor --</option>';
            data.forEach(doctor => {
                const option = document.createElement('option');
                option.value = doctor.name;
                option.text = doctor.name;
                doctorSelect.appendChild(option);
            });
        })
        .catch(error => {
            doctorSelect.innerHTML = '<option value="">Error loading doctors</option>';
            console.error(error);
        });
}

// Fetch available time slots dynamically
function fetchTimeSlots() {
    const doctor = document.getElementById("doctor_name").value;
    const date = document.getElementById("appointment_date").value;
    const timeSelect = document.getElementById("appointment_time");

    if (doctor && date) {
        timeSelect.innerHTML = '<option value="">Loading...</option>';

        fetch('../ajax/get_available_timeslots.php?doctor=' + encodeURIComponent(doctor) + '&date=' + encodeURIComponent(date))
            .then(response => response.json())
            .then(data => {
                timeSelect.innerHTML = '<option value="">-- Select Time --</option>';
                data.forEach(slot => {
                    const option = document.createElement('option');
                    option.value = slot;
                    option.text = slot;
                    timeSelect.appendChild(option);
                });

                if (data.length === 0) {
                    timeSelect.innerHTML = '<option value="">❌ No available slots</option>';
                }
            })
            .catch(error => {
                timeSelect.innerHTML = '<option value="">Error loading time slots</option>';
                console.error(error);
            });
    }
}

document.getElementById("doctor_name").addEventListener("change", fetchTimeSlots);
document.getElementById("appointment_date").addEventListener("change", fetchTimeSlots);
document.getElementById("specialization").addEventListener("change", function () {
    document.getElementById("appointment_time").innerHTML = '<option value="">-- Select Time --</option>';
});
</script>

<?php include '../includes/footer.php'; ?>
