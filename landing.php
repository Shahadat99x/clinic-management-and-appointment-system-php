<?php
if (!isset($_SESSION)) session_start();
include 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Smart Appointment Booking | Secure Doctor Appointments Online</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Book verified doctors online in seconds. Fast, secure, and convenient appointment booking system powered by PHP & MySQL.">
  <link rel="icon" href="favicon.ico" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
    }
    .hero {
      background: linear-gradient(135deg, #007bff, #00c3ff);
      color: white;
      padding: 80px 0;
      text-align: center;
    }
    .section-title {
      font-weight: 700;
      margin-bottom: 1rem;
    }
    .feature-icon {
      font-size: 2rem;
      color: #007bff;
    }
    .trusted-icon {
      font-size: 1.2rem;
    }
    .doctor-img {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 50%;
    }
    .carousel-item {
      padding: 30px;
    }
  </style>
</head>
<body>

<!-- Hero Section -->
<section class="hero">
  <div class="container">
    <h1 class="display-4 fw-bold">Smart Appointment Booking</h1>
    <p class="lead">Book your doctor in 30 seconds. Hassle-free & secure.</p>
    <div class="d-grid gap-2 d-md-flex justify-content-md-center mb-3">
      <a href="/App/login.php" class="btn btn-light btn-lg me-md-2">
        <i class="bi bi-box-arrow-in-right"></i> Patient Login
      </a>
      <a href="/App/login.php?role=doctor" class="btn btn-outline-light btn-lg">
        <i class="bi bi-person-badge"></i> Doctor Login
      </a>
    </div>
    <p class="trusted-icon">
      <i class="bi bi-shield-check me-2"></i> Secure & Verified Doctors
      <i class="bi bi-clock-history ms-4 me-2"></i> 24/7 Availability
      <i class="bi bi-people ms-4 me-2"></i> Trusted by 500+ Patients
    </p>
  </div>
</section>

<!-- How It Works -->
<section class="py-5 text-center bg-white">
  <div class="container">
    <h2 class="section-title">How It Works</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="p-3">
          <div class="feature-icon mb-2"><i class="bi bi-search"></i></div>
          <h5>1. Select Specialization</h5>
          <p>Choose from a list of medical specialties based on your issue.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-3">
          <div class="feature-icon mb-2"><i class="bi bi-person-check"></i></div>
          <h5>2. Choose a Doctor</h5>
          <p>Pick from available verified doctors and see their details.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="p-3">
          <div class="feature-icon mb-2"><i class="bi bi-calendar-check"></i></div>
          <h5>3. Book Instantly</h5>
          <p>Select a date & time and get confirmation instantly via email.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Why Choose Us -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center section-title">Why Choose Us</h2>
    <div class="row g-4 mt-4">
      <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 text-center">
          <i class="bi bi-lightning-charge text-primary fs-2 mb-2"></i>
          <h5>Fast Booking</h5>
          <p>Complete your appointment in under a minute with minimal clicks.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 text-center">
          <i class="bi bi-shield-lock text-primary fs-2 mb-2"></i>
          <h5>Secure & Private</h5>
          <p>All data is protected and encrypted.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 text-center">
          <i class="bi bi-envelope-check text-primary fs-2 mb-2"></i>
          <h5>Email Confirmation</h5>
          <p>Receive confirmation and appointment reminders directly via email.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Our Trusted Doctors Carousel -->
<section class="py-5 bg-white">
  <div class="container">
    <h2 class="text-center section-title mb-4">Our Trusted Doctors</h2>
    <div id="doctorCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner text-center">
        <?php
        $result = $conn->query("SELECT * FROM doctor_profiles ORDER BY id DESC LIMIT 10");
        $first = true;
        while ($row = $result->fetch_assoc()): ?>
          <div class="carousel-item <?= $first ? 'active' : '' ?>">
            <img src="assets/img/doctors/<?= htmlspecialchars($row['profile_pic']) ?>" class="doctor-img mb-2" alt="<?= htmlspecialchars($row['name']) ?>">
            <h6><?= htmlspecialchars($row['name']) ?></h6>
            <p class="text-muted"><?= htmlspecialchars($row['specialization']) ?><br><?= htmlspecialchars($row['degree']) ?></p>
            <small>⭐ Verified Doctor</small>
          </div>
          <?php $first = false; endwhile; ?>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#doctorCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon bg-dark rounded-circle" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#doctorCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon bg-dark rounded-circle" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="py-4 bg-dark text-white text-center">
  <div class="container">
    <p class="mb-1">&copy; <?= date('Y') ?> Appointment Booking System</p>
    <p class="mb-0">Built with <span style="color: red;">&hearts;</span> using PHP & Bootstrap</p>
  </div>
</footer>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>