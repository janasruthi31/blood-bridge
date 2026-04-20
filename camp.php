<?php // camp.php ?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Blood Donation Camp Info</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: Arial, sans-serif; }
.hero { background:#dc3545; color:white; padding:35px; margin-bottom:40px; text-align:center; margin-top: 10px; }
.card { box-shadow: 0 4px 10px rgba(0,0,0,0.1); border-radius:10px; }
.card-header { font-weight:bold; text-align:center; }
table th { width:40%; }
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
        <li class="nav-item"><a class="nav-link active" href="camp.php">Camp</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<div class="hero">
<h1>Upcoming Blood Donation Camp</h1>
<p>Be a Hero, Donate Blood</p>
</div>

<!-- IMAGE -->
<div class="container text-center my-4">
<img src="donate1.jpg" class="img-fluid rounded" width="250">
</div>

<div class="container">
  <!-- CAMP DETAILS -->
  <div class="card mb-5">
    <div class="card-header bg-danger text-white">Camp Details</div>
    <div class="card-body p-0">
      <table class="table mb-0">
        <tbody>
          <tr><th>Location</th><td>Chennai City Hospital</td></tr>
          <tr><th>Date</th><td>25 March 2026</td></tr>
          <tr><th>Time</th><td>9:00 AM - 4:00 PM</td></tr>
          <tr><th>Organized By</th><td>LifeLink Blood Bank</td></tr>
          <tr><th>Doctor Available</th><td>Yes</td></tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- HORIZONTAL CARDS -->
  <div class="row text-center">
    <div class="col-md-4 mb-4">
      <div class="card h-100">
        <div class="card-header bg-danger text-white">Who Can Donate?</div>
        <div class="card-body">
          <ul>
            <li>Age between 18 – 60 years</li>
            <li>Minimum weight 50 kg</li>
            <li>Healthy individuals</li>
            <li>No recent illness or surgery</li>
          </ul>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card h-100">
        <div class="card-header bg-danger text-white">Instructions</div>
        <div class="card-body">
          <ul>
            <li>Eat healthy food before coming</li>
            <li>Drink plenty of water</li>
            <li>Bring ID proof</li>
            <li>Avoid alcohol 24 hours before donation</li>
          </ul>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card h-100">
        <div class="card-header bg-danger text-white">Benefits</div>
        <div class="card-body">
          <ul>
            <li>Free health checkup</li>
            <li>Donation certificate</li>
            <li>Helps save lives</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
