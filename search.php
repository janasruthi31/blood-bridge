<?php
// search.php - Search Blood with PHP backend
require_once 'db.php';

$success  = "";
$error    = "";
$results  = [];
$searched = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $blood_group   = $_POST['bloodGroup'] ?? '';
    $units         = intval($_POST['units'] ?? 0);
    $state         = $_POST['state'] ?? '';
    $city          = trim(htmlspecialchars($_POST['city'] ?? ''));
    $required_date = $_POST['date'] ?? '';
    $urgency       = $_POST['urgency'] ?? 'Normal';

    // Server-side validation
    if (empty($blood_group)) {
        $error = "Please select a blood group.";
    } elseif ($units <= 0) {
        $error = "Units must be greater than 0.";
    } elseif (empty($state)) {
        $error = "Please select a state.";
    } elseif (empty($city) || !preg_match('/^[A-Za-z ]+$/', $city)) {
        $error = "City name should contain only letters.";
    } elseif (!empty($required_date) && strtotime($required_date) < strtotime(date('Y-m-d'))) {
        $error = "Required date cannot be in the past.";
    } else {
        // Save search log
        $stmt = $pdo->prepare("INSERT INTO blood_searches (blood_group, units, state, city, required_date, urgency) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$blood_group, $units, $state, $city, $required_date ?: null, $urgency]);

        // Search matching donors
        $stmt = $pdo->prepare("SELECT full_name, phone, blood_group, age, gender FROM donors WHERE blood_group = ? ORDER BY created_at DESC");
        $stmt->execute([$blood_group]);
        $results  = $stmt->fetchAll();
        $searched = true;

        if (empty($results)) {
            $success = "Search recorded! No exact donors found right now — we'll notify you when one is available.";
        } else {
            $success = count($results) . " donor(s) found for blood group " . htmlspecialchars($blood_group) . "!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Search Blood</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: Arial, sans-serif; background:#f8f9fa; }
.hero { background:#dc3545; color:white; padding:35px; text-align:center; margin-top:10px; }
label { font-weight:600; }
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
          <a class="nav-link active dropdown-toggle fw-semibold" href="#" role="button" data-bs-toggle="dropdown">Forms</a>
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

<!-- HERO -->
<section class="hero">
    <h2 class="fw-bold">Find Blood Donor</h2>
    <p class="mb-0">Search for available blood</p>
</section>

<!-- PHP ALERTS -->
<div class="container pt-4">
<?php if ($success): ?>
  <div class="alert alert-success alert-dismissible fade show">
    ✅ <?php echo $success; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>
<?php if ($error): ?>
  <div class="alert alert-danger alert-dismissible fade show">
    ❌ <?php echo $error; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>
</div>

<!-- FORM -->
<div class="container py-4">
<div class="row justify-content-center">
<div class="col-lg-8">

<form class="card shadow p-4 mb-5" method="POST" action="search.php" onsubmit="return validateSearchForm(event)">
<div class="row g-3">

<div class="col-md-6">
<label>Blood Group</label>
<select id="bloodGroup" name="bloodGroup" class="form-select form-select-lg" required>
<option value="">Select Blood Group</option>
<?php foreach(['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $bg): ?>
<option <?php echo (($_POST['bloodGroup'] ?? '') === $bg) ? 'selected' : ''; ?>><?php echo $bg; ?></option>
<?php endforeach; ?>
</select>
</div>

<div class="col-md-6">
<label>Units Required</label>
<input type="number" id="units" name="units" class="form-control form-control-lg" placeholder="Enter units" required value="<?php echo htmlspecialchars($_POST['units'] ?? ''); ?>">
</div>

<div class="col-md-6">
<label>State</label>
<select id="state" name="state" class="form-select form-select-lg" required>
<option value="">Select State</option>
<?php foreach(['Tamil Nadu','Kerala','Karnataka','Andhra Pradesh'] as $st): ?>
<option <?php echo (($_POST['state'] ?? '') === $st) ? 'selected' : ''; ?>><?php echo $st; ?></option>
<?php endforeach; ?>
</select>
</div>

<div class="col-md-6">
<label>City</label>
<input type="text" id="city" name="city" class="form-control form-control-lg" placeholder="Enter City" required value="<?php echo htmlspecialchars($_POST['city'] ?? ''); ?>">
</div>

<div class="col-md-6">
<label>Required Date</label>
<input type="date" id="date" name="date" class="form-control form-control-lg" value="<?php echo htmlspecialchars($_POST['date'] ?? ''); ?>">
</div>

<div class="col-md-6">
<label>Urgency</label>
<select name="urgency" class="form-select form-select-lg">
<option value="Normal">Normal</option>
<option value="Emergency">Emergency</option>
</select>
</div>

<div class="col-12 text-center mt-4">
<button type="submit" class="btn btn-danger btn-lg px-4">Search Blood</button>
</div>

</div>
</form>

<!-- SEARCH RESULTS -->
<?php if ($searched && !empty($results)): ?>
<div class="card shadow p-4 mb-5">
  <h5 class="text-danger mb-3">🩸 Matching Donors Found</h5>
  <div class="table-responsive">
    <table class="table table-bordered table-hover text-center">
      <thead class="table-danger">
        <tr>
          <th>#</th>
          <th>Name</th>
          <th>Blood Group</th>
          <th>Age</th>
          <th>Gender</th>
          <th>Contact</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($results as $i => $donor): ?>
        <tr>
          <td><?php echo $i+1; ?></td>
          <td><?php echo htmlspecialchars($donor['full_name']); ?></td>
          <td><span class="badge bg-danger"><?php echo htmlspecialchars($donor['blood_group']); ?></span></td>
          <td><?php echo htmlspecialchars($donor['age']); ?></td>
          <td><?php echo htmlspecialchars($donor['gender']); ?></td>
          <td><?php echo htmlspecialchars($donor['phone']); ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

</div>
</div>
</div>

<!-- JS (unchanged from original) -->
<script>
function validateSearchForm(event) {
    event.preventDefault();
    var blood = document.getElementById("bloodGroup").value;
    var units = document.getElementById("units").value;
    var state = document.getElementById("state").value;
    var city = document.getElementById("city").value.trim();
    var date = document.getElementById("date").value;

    if (blood === "") { alert("Please select a blood group."); return false; }
    if (units <= 0) { alert("Units must be greater than 0."); return false; }
    if (state === "") { alert("Please select a state."); return false; }
    var cityPattern = /^[A-Za-z ]+$/;
    if (!cityPattern.test(city)) { alert("City name should contain only letters."); return false; }
    if (date !== "") {
        var today = new Date().toISOString().split("T")[0];
        if (date < today) { alert("Required date cannot be in the past."); return false; }
    }
    event.target.submit();
    return true;
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
