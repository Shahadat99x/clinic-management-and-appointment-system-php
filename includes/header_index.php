<?php
if (!isset($_SESSION)) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Doctors Point | Smart Appointment Booking</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    .navbar-custom {
      background: linear-gradient(to right, #0d47a1, #1976d2);
    }
    .navbar-brand img {
      height: 40px;
      margin-right: 10px;
    }
    .btn-modern {
      border-radius: 30px;
      padding: 6px 18px;
      font-weight: 500;
      font-size: 14px;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm">
  <div class="container">
    <!-- Logo + Brand -->
    <a class="navbar-brand d-flex align-items-center" href="/App/index.php">
      <img src="/App/assets/img/logo.png" alt="Doctors Point">
      <span class="fw-bold">Doctors Point</span>
    </a>

    <!-- Toggler for mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Collapsible content -->
    <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
      <div class="d-flex gap-2 mt-2 mt-lg-0">
        <a href="/App/track.php" class="btn btn-warning btn-modern text-dark">
          <i class="bi bi-search"></i> Track Appointment
        </a>
        <a href="/App/register.php" class="btn btn-success btn-modern">Register</a>
        <a href="/App/login.php" class="btn btn-light btn-modern">Patient Login</a>
        <a href="/App/login.php?role=doctor" class="btn btn-outline-light btn-modern">Doctor Login</a>
        <!-- Admin Login intentionally hidden -->
      </div>
    </div>
  </div>
</nav>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
