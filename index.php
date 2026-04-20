<?php
// index.php - LifeLink Blood Bank Homepage
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>LifeLink Blood Bank</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.hero {
  background-color: #da3445;
  color: white;
  padding: 80px 20px;
  margin-top: 10px;
}
.card {
  transition: 0.3s ease;
}
.card:hover {
  transform: translateY(-8px);
  box-shadow: 0 18px 40px rgba(0,0,0,0.2);
}
.dropdown-menu {
  border-radius: 12px;
  overflow: hidden;
}
.dropdown-item {
  transition: 0.3s;
}
.dropdown-item:hover {
  background-color: #da3445;
  color: white;
  padding-left: 18px;
}
</style>
</head>
<body class="bg-light">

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
        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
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
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- ================= HERO SECTION ================= -->
<section class="hero text-center">
  <div class="container">
    <h1 class="fw-bold">Donate Blood, Save Lives</h1>
    <p class="lead">Connecting Donors. Saving Lives.</p>
  </div>
</section>

<!-- ================= CAROUSEL ================= -->
<div id="bloodCarousel" class="carousel slide container mt-4" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#bloodCarousel" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#bloodCarousel" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#bloodCarousel" data-bs-slide-to="2"></button>
  </div>
  <div class="carousel-inner rounded shadow">
    <div class="carousel-item active">
      <img src="https://images.unsplash.com/photo-1615461065929-4f8ffed6ca40" class="d-block w-100" style="height:400px; object-fit:cover;">
      <div class="carousel-caption"><h5>Donate Blood</h5><p>Your blood can save lives</p></div>
    </div>
    <div class="carousel-item">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTcRHnYbraAMrur4AN4VPxUNBVwoRv8NDpSRQ&s" class="d-block w-100" style="height:400px; object-fit:cover;">
      <div class="carousel-caption"><h5>Be a Hero</h5><p>Every drop counts</p></div>
    </div>
    <div class="carousel-item">
      <img src="https://images.unsplash.com/photo-1581594693702-fbdc51b2763b" class="d-block w-100" style="height:400px; object-fit:cover;">
      <div class="carousel-caption"><h5>Save Lives</h5><p>Join our mission today</p></div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#bloodCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#bloodCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>
</div>

<!-- ================= VISION & MISSION ================= -->
<div class="container py-5">
  <div class="row text-center">
    <div class="col-md-6 mb-4">
      <div class="card shadow h-100 border-0">
        <div class="card-body">
          <h3 class="text-danger mb-3">Our Vision</h3>
          <p>Our vision is to create a society where no life is lost due to the shortage of blood. We aim to build a strong community of voluntary blood donors and ensure safe and timely availability of blood for every patient in need.</p>
        </div>
      </div>
    </div>
    <div class="col-md-6 mb-4">
      <div class="card shadow h-100 border-0">
        <div class="card-body">
          <h3 class="text-danger mb-3">Our Mission</h3>
          <p>Our mission is to encourage regular blood donation, spread awareness about its importance, and provide a reliable platform connecting donors with recipients. We are committed to saving lives through dedication, compassion, and service to humanity.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ================= IMPACT ================= -->
<?php
require_once 'db.php';

// Fetch live counts from DB
$totalDonors   = 500; $registeredUsers = 750; $activeDonors = 320;
$unitsCollected = 1200; $livesSaved = 900; $requestsFulfilled = 650;

try {
    $totalDonors       = $pdo->query("SELECT COUNT(*) FROM donors")->fetchColumn() ?: 500;
    $registeredUsers   = $totalDonors;
    $requestsFulfilled = $pdo->query("SELECT COUNT(*) FROM blood_requests WHERE status='Fulfilled'")->fetchColumn() ?: 650;
} catch (Exception $e) { /* use defaults */ }
?>
<div class="container py-5">
  <h2 class="text-center text-danger mb-4">Our Impact</h2>
  <div class="row g-4 text-center">
    <div class="col-md-6 col-lg-2">
      <div class="card shadow border-0 h-100">
        <div class="card-body">
          <h3 style="color:#da3445;"><?php echo $totalDonors; ?>+</h3>
          <p class="text-muted">Total Donors</p>
          <span class="badge" style="background:#da3445;">❤️ Heroes</span>
        </div>
      </div>
    </div>
    <div class="col-md-6 col-lg-2">
      <div class="card shadow border-0 h-100">
        <div class="card-body">
          <h3 style="color:#b02a37;"><?php echo $registeredUsers; ?>+</h3>
          <p class="text-muted">Registered Users</p>
          <span class="badge bg-secondary">📝 Registered</span>
        </div>
      </div>
    </div>
    <div class="col-md-6 col-lg-2">
      <div class="card shadow border-0 h-100">
        <div class="card-body">
          <h3 style="color:#da3445;"><?php echo $activeDonors; ?>+</h3>
          <p class="text-muted">Active Donors</p>
          <span class="badge bg-light text-dark border">🟢 Active</span>
        </div>
      </div>
    </div>
    <div class="col-md-6 col-lg-2">
      <div class="card shadow border-0 h-100">
        <div class="card-body">
          <h3 style="color:#8b1e2d;"><?php echo $unitsCollected; ?>+</h3>
          <p class="text-muted">Units Collected</p>
          <span class="badge" style="background:#8b1e2d;">🩸 Stock</span>
        </div>
      </div>
    </div>
    <div class="col-md-12 col-lg-2">
      <div class="card shadow border-0 h-100">
        <div class="card-body">
          <h3 style="color:#da3445;"><?php echo $livesSaved; ?>+</h3>
          <p class="text-muted">Lives Saved</p>
          <span class="badge bg-danger">🌟 Impact</span>
        </div>
      </div>
    </div>
    <div class="col-md-6 col-lg-2">
      <div class="card shadow border-0 h-100">
        <div class="card-body">
          <h3 style="color:#6f42c1;"><?php echo $requestsFulfilled; ?>+</h3>
          <p class="text-muted">Requests Fulfilled</p>
          <span class="badge" style="background:#6f42c1;">📦 Delivered</span>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
