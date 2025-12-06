<?php
if (!isset($_SESSION)) session_start();
include 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Doctors Point | Smart Appointment Booking</title>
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
    .doctor-img {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 50%;
    }
    .section-title {
      font-weight: 700;
    }
    .carousel-item {
      padding: 30px;
    }
  </style>
</head>
<body>

<?php include 'includes/header_index.php'; ?>

<!-- Hero Section -->
<section class="hero">
  <div class="container">
    <h1 class="display-4 fw-bold">Smart Appointment Booking</h1>
    <p class="lead">Secure, fast, and hassle-free way to connect with doctors.</p>
    <a href="/App/login.php" class="btn btn-light btn-lg mt-2"><i class="bi bi-calendar-plus"></i> Book an Appointment</a>
    <p class="mt-3">
      <i class="bi bi-shield-check me-2"></i> Verified Doctors
      <i class="bi bi-clock ms-4 me-2"></i> 24/7 Availability
      <i class="bi bi-people ms-4 me-2"></i> Trusted by 500+ Patients
    </p>
  </div>
</section>

<!-- How It Works -->
<section class="py-5 text-center bg-white">
  <div class="container">
    <h2 class="section-title">How It Works</h2>
    <div class="row g-4 mt-4">
      <div class="col-md-4">
        <i class="bi bi-search fs-2 text-primary"></i>
        <h5 class="mt-2">1. Select Specialization</h5>
        <p>Choose based on your medical need or health issue.</p>
      </div>
      <div class="col-md-4">
        <i class="bi bi-person-check fs-2 text-primary"></i>
        <h5 class="mt-2">2. Choose a Doctor</h5>
        <p>Pick a verified doctor from the list that matches your needs.</p>
      </div>
      <div class="col-md-4">
        <i class="bi bi-calendar-check fs-2 text-primary"></i>
        <h5 class="mt-2">3. Book Instantly</h5>
        <p>Select time & get an instant confirmation via email.</p>
      </div>
    </div>
  </div>
</section>

<!-- Our Trusted Doctors -->
<section class="py-5 bg-white">
  <div class="container">
    <h2 class="text-center section-title mb-4">Our Trusted Doctors</h2>
    <div id="doctorCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner text-center">
        <?php
        $doctors = $conn->query("SELECT * FROM doctor_profiles ORDER BY doctor_id DESC LIMIT 10");
        $first = true;
        while ($doc = $doctors->fetch_assoc()):
          $image = !empty($doc['profile_pic']) ? "assets/profiles/" . $doc['profile_pic'] : "https://via.placeholder.com/100?text=No+Image";
        ?>
          <div class="carousel-item <?= $first ? 'active' : '' ?>">
            <img src="<?= $image ?>" class="doctor-img mb-2" alt="<?= htmlspecialchars($doc['name']) ?>">
            <h6 class="fw-bold"><?= htmlspecialchars($doc['name']) ?></h6>
            <p class="text-muted mb-0"><?= htmlspecialchars($doc['specialization']) ?></p>
            <small><?= htmlspecialchars($doc['education']) ?> - <?= htmlspecialchars($doc['experience']) ?></small><br>
            <small><?= htmlspecialchars($doc['bio']) ?></small>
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

<?php include 'includes/footer_index.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
