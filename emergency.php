<?php
// emergency.php - Emergency Blood Request with PHP backend
require_once 'db.php';

$success = "";
$error   = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $patient_name  = trim(htmlspecialchars($_POST['patientName'] ?? ''));
    $blood_group   = $_POST['bloodGroup'] ?? '';
    $units         = intval($_POST['units'] ?? 0);
    $required_date = $_POST['requiredDate'] ?? '';
    $hospital_name = trim(htmlspecialchars($_POST['hospital_name'] ?? ''));
    $city          = trim(htmlspecialchars($_POST['city'] ?? ''));
    $phone         = trim($_POST['phone'] ?? '');
    $urgency       = $_POST['urgency'] ?? 'Normal';
    $message       = trim(htmlspecialchars($_POST['message'] ?? ''));

    // Server-side validation
    if (empty($patient_name) || !preg_match('/^[A-Za-z ]+$/', $patient_name)) {
        $error = "Please enter a valid patient name (letters only).";
    } elseif (empty($blood_group)) {
        $error = "Please select a blood group.";
    } elseif ($units <= 0) {
        $error = "Units required must be greater than 0.";
    } elseif (empty($required_date) || strtotime($required_date) < strtotime(date('Y-m-d'))) {
        $error = "Please enter a valid future date.";
    } elseif (empty($hospital_name)) {
        $error = "Please enter the hospital name.";
    } elseif (empty($city)) {
        $error = "Please enter the city.";
    } elseif (!preg_match('/^[6-9][0-9]{9}$/', $phone)) {
        $error = "Please enter a valid 10-digit Indian phone number.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO blood_requests (patient_name, blood_group, units, required_date, hospital_name, city, phone, urgency, message)
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$patient_name, $blood_group, $units, $required_date, $hospital_name, $city, $phone, $urgency, $message]);
        $success = "Blood request submitted successfully! We will connect you with a donor shortly. 🩸";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Request Blood</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f8f9fa; }
        label { font-size: 15px; font-weight: 600; margin-bottom: 6px; color: #333; }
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
    <h2 class="fw-bold">Blood Request Form</h2>
    <p class="mb-0">Fill the details to request blood from nearby donors</p>
</section>

<!-- PHP ALERTS -->
<div class="container pt-4">
<?php if ($success): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    ✅ <?php echo $success; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>
<?php if ($error): ?>
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    ❌ <?php echo $error; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>
</div>

<!-- FORM -->
<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-lg-8">

<form class="card shadow p-4 mb-5" method="POST" action="emergency.php" onsubmit="return validateForm()">
    <div class="row g-3">

        <div class="col-md-6">
    <label>Patient Name</label>
    <input type="text" id="patientName" name="patientName" class="form-control form-control-lg"
       placeholder="Enter patient name"
       oninput="this.value = this.value.replace(/[^A-Za-z ]/g, ''); validateName()"
       value="<?php echo htmlspecialchars($_POST['patientName'] ?? ''); ?>">
    <small id="nameError" class="text-danger"></small>
</div>

        <div class="col-md-6">
            <label>Required Blood Group</label>
            <select id="bloodGroup" name="bloodGroup" class="form-select form-select-lg">
    <option value="">Select Blood Group</option>
    <?php foreach(['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $bg): ?>
    <option <?php echo (($_POST['bloodGroup'] ?? '') === $bg) ? 'selected' : ''; ?>><?php echo $bg; ?></option>
    <?php endforeach; ?>
</select>
<small id="bloodError" class="text-danger"></small>
        </div>

        <div class="col-md-6">
            <label>Units Required</label>
            <input type="number" name="units" class="form-control form-control-lg" placeholder="Enter units" required value="<?php echo htmlspecialchars($_POST['units'] ?? ''); ?>">
        </div>

        <div class="col-md-6">
    <label>Required Date</label>
    <input type="date" id="requiredDate" name="requiredDate" class="form-control form-control-lg"
           oninput="validateDate()" value="<?php echo htmlspecialchars($_POST['requiredDate'] ?? ''); ?>">
    <small id="dateError" class="text-danger"></small>
</div>

        <div class="col-md-6">
            <label>Hospital Name</label>
            <input type="text" name="hospital_name" class="form-control form-control-lg" placeholder="Enter hospital name" required value="<?php echo htmlspecialchars($_POST['hospital_name'] ?? ''); ?>">
        </div>

        <div class="col-md-6">
            <label>City</label>
            <input type="text" name="city" class="form-control form-control-lg" placeholder="Enter city" required value="<?php echo htmlspecialchars($_POST['city'] ?? ''); ?>">
        </div>

        <div class="col-md-6">
            <label>Contact number</label>
           <input type="tel" id="phone" name="phone" class="form-control form-control-lg"
                  placeholder="Enter contact number"
                  onkeyup="validatePhone()"
                  oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                  value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
            <small id="phoneError" class="text-danger"></small>       
        </div>

        <div class="col-md-6">
            <label>Urgency</label>
            <select class="form-select form-select-lg" name="urgency">
                <option value="Normal">Normal</option>
                <option value="Emergency">Emergency</option>
            </select>
        </div>

        <div class="col-12">
            <label>Additional Message</label>
            <textarea class="form-control" name="message" rows="3" placeholder="Enter any additional details"><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
        </div>

        <div class="col-12 text-center mt-4">
            <button type="submit" class="btn btn-danger btn-lg px-5">Submit Request</button>
        </div>

    </div>
</form>

        </div>
    </div>
</div>

<script>
function validateName(){
let name = document.getElementById("patientName").value.trim();
let regex = /^[A-Za-z ]+$/;
let field = document.getElementById("patientName");
if(name === ""){
document.getElementById("nameError").innerText = "Name is required";
field.classList.add("is-invalid"); field.classList.remove("is-valid");
return false;
}
if(!regex.test(name)){
document.getElementById("nameError").innerText = "Only letters allowed (A-Z)";
field.classList.add("is-invalid"); field.classList.remove("is-valid");
return false;
}
document.getElementById("nameError").innerText = "";
field.classList.add("is-valid"); field.classList.remove("is-invalid");
return true;
}

function validatePhone(){
let phone = document.getElementById("phone").value;
let regex = /^[6-9][0-9]{9}$/;
let field = document.getElementById("phone");
if(phone === ""){
document.getElementById("phoneError").innerText = "Phone number required";
field.classList.add("is-invalid"); field.classList.remove("is-valid");
return false;
}
if(!regex.test(phone)){
document.getElementById("phoneError").innerText = "Enter valid 10-digit Indian number";
field.classList.add("is-invalid"); field.classList.remove("is-valid");
return false;
}
document.getElementById("phoneError").innerText = "";
field.classList.add("is-valid"); field.classList.remove("is-invalid");
return true;
}

function validateBloodGroup(){
let blood = document.getElementById("bloodGroup").value;
let field = document.getElementById("bloodGroup");
if(blood === ""){
document.getElementById("bloodError").innerText = "Please select blood group";
field.classList.add("is-invalid"); field.classList.remove("is-valid");
return false;
}
document.getElementById("bloodError").innerText = "";
field.classList.add("is-valid"); field.classList.remove("is-invalid");
return true;
}

function validateDate(){
let inputDate = document.getElementById("requiredDate").value;
let error = document.getElementById("dateError");
let field = document.getElementById("requiredDate");
let today = new Date(); today.setHours(0,0,0,0);
let selectedDate = new Date(inputDate);
if(inputDate === ""){
error.innerText = "Please select a date";
field.classList.add("is-invalid"); field.classList.remove("is-valid");
return false;
}
if(selectedDate < today){
error.innerText = "Past date not allowed";
field.classList.add("is-invalid"); field.classList.remove("is-valid");
return false;
}
error.innerText = "";
field.classList.add("is-valid"); field.classList.remove("is-invalid");
return true;
}

function validateForm(){
let isNameValid = validateName();
let isPhoneValid = validatePhone();
let isBloodValid = validateBloodGroup();
let isDateValid = validateDate();
return isNameValid && isPhoneValid && isBloodValid && isDateValid;
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
