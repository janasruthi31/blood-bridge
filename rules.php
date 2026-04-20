<?php // rules.php ?>
<!DOCTYPE html>
<html>
<head>
<title>Eligibility Rules</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.hero { height: 200px; display: flex; align-items: center; justify-content: center; color: white; text-align: center; margin-top: 10px; }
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
        <li class="nav-item"><a class="nav-link active" href="rules.php">Eligibility</a></li>
        <li class="nav-item"><a class="nav-link" href="camp.php">Camp</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO SECTION -->
<div class="hero py-5 bg-danger text-white text-center">
    <div class="container">
        <h1 class="fw-bold">Eligibility Rules</h1>
        <p class="lead">Know if you are eligible to save lives</p>
    </div>
</div>

<!-- CONTENT -->
<div class="container mt-4">
  <h2 class="text-center text-danger mb-3">Blood Donation Eligibility</h2>
  <div class="table-responsive mb-4">
    <table class="table table-bordered table-striped table-hover text-center">
      <thead class="table-danger">
        <tr><th>Criteria</th><th>Requirement</th></tr>
      </thead>
      <tbody>
        <tr><td>Age</td><td>18 - 65 years</td></tr>
        <tr><td>Weight</td><td>Minimum 45 - 50 kg</td></tr>
        <tr><td>Health</td><td>Must be healthy & no infection</td></tr>
        <tr><td>Hemoglobin</td><td>Normal level required</td></tr>
        <tr><td>Donation Gap</td><td>Men: 3 months <br> Women: 4 months</td></tr>
        <tr><td>Before Donation</td><td>Eat food, drink water & sleep well</td></tr>
      </tbody>
    </table>
  </div>

  <h2 class="text-center text-danger mb-4">Who Should NOT Donate Blood</h2>
  <div class="table-responsive">
    <table class="table table-bordered table-striped table-hover text-center">
      <thead class="table-danger">
        <tr><th>Category</th><th>Conditions</th></tr>
      </thead>
      <tbody>
        <tr>
          <td>Serious Diseases</td>
          <td>HIV / AIDS <br> Hepatitis B or C <br> Cancer <br> Heart Disease <br> Severe Lung Disease</td>
        </tr>
        <tr>
          <td>Blood Problems</td>
          <td>Severe Anemia <br> Low Hemoglobin <br> Bleeding Disorders</td>
        </tr>
        <tr>
          <td>Temporary Conditions</td>
          <td>Fever or Infection <br> Recent Surgery <br> Pregnancy <br> Recent Tattoo (6 months) <br> Uncontrolled BP or Diabetes</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
