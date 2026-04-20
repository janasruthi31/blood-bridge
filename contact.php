<?php // contact.php ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Contact Us - LifeLink Blood Bank</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: linear-gradient(135deg, #ffd6d6); }
label { font-weight: 600; margin-bottom: 6px; }
.hero { background:#dc3545; color:white; padding:35px; text-align:center; margin-top:10px; }
.dropdown-menu { border-radius: 12px; overflow: hidden; }
.dropdown-item { transition: 0.3s; }
.dropdown-item:hover { background-color: #da3445; color: white; padding-left: 18px; }
</style>
</head>
<body>

<!-- ================ NAVBAR ================ -->
<nav class="navbar navbar-expand-lg navbar-dark bg-danger sticky-top shadow">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="blood.jpg" alt="logo" style="width:40px;" class="rounded-pill me-2">
      <span class="fw-bold">LifeLink</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle fw-semibold" href="#" role="button" data-bs-toggle="dropdown">Forms</a>
          <ul class="dropdown-menu dropdown-menu-end shadow border-0">
            <li><a class="dropdown-item py-2" href="register.php">📝 Donor Registration</a></li>
            <li><a class="dropdown-item py-2" href="emergency.php">🚑 Emergency Request</a></li>
            <li><a class="dropdown-item py-2" href="search.php">🔍 Search Blood</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="rules.php">Eligibility</a></li>
        <li class="nav-item"><a class="nav-link" href="camp.php">Camp</a></li>
        <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO SECTION -->
<section class="hero">
    <h2 class="fw-bold">Contact Us</h2>
    <p class="mb-0">We are here to help you 24/7</p>
</section>

<br><br>

<!-- CONTACT CARD -->
<div class="card shadow-lg mb-5" style="max-width: 720px; margin:auto;">
  <div class="row g-0 align-items-center">
    <div class="col-md-4">
      <img src="contact1.png" class="img-fluid rounded-start" alt="Blood Bank">
    </div>
    <div class="col-md-8">
      <div class="card-body">
        <h4 class="card-title text-danger fw-bold mb-3">Blood Bank Details</h4>
        <p><strong>Address:</strong><br>LifeLink Blood Bank,<br>Main Road, Chennai, Tamil Nadu</p>
        <p><strong>Phone:</strong><br>+91 98765 43210</p>
        <p><strong>Email:</strong><br>lifelinkbloodbank@gmail.com</p>
        <p><strong>Working Hours:</strong><br>24 Hours Emergency Service</p>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
