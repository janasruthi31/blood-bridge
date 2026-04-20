<?php
// register.php - Donor Registration with PHP backend
require_once 'db.php';

$success = "";
$error   = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize inputs
    $name           = trim(htmlspecialchars($_POST['name'] ?? ''));
    $phone          = trim($_POST['phone'] ?? '');
    $email          = trim($_POST['email'] ?? '');
    $password       = $_POST['password'] ?? '';
    $gender         = $_POST['gender'] ?? '';
    $dob            = $_POST['dob'] ?? '';
    $age            = intval($_POST['age'] ?? 0);
    $blood_group    = $_POST['bloodGroup'] ?? '';
    $available_time = $_POST['available_time'] ?? '';
    $weight         = intval($_POST['weight'] ?? 60);
    $feedback       = trim(htmlspecialchars($_POST['feedback'] ?? ''));

    // Server-side validation
    if (empty($name) || !preg_match('/^[A-Za-z ]+$/', $name)) {
        $error = "Please enter a valid full name (letters only).";
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $error = "Please enter a valid 10-digit phone number.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 5) {
        $error = "Password must be at least 5 characters.";
    } elseif (empty($blood_group)) {
        $error = "Please select a blood group.";
    } elseif ($age < 18 || $age > 60) {
        $error = "Age must be between 18 and 60.";
    } else {
        // Check duplicate email
        $stmt = $pdo->prepare("SELECT id FROM donors WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "This email is already registered.";
        } else {
            // Handle file upload
            $id_proof_path = "";
            if (!empty($_FILES['id_proof']['name'])) {
                $upload_dir = "uploads/";
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
                $ext       = pathinfo($_FILES['id_proof']['name'], PATHINFO_EXTENSION);
                $filename  = "idproof_" . time() . "_" . uniqid() . "." . $ext;
                $target    = $upload_dir . $filename;
                $allowed   = ['jpg','jpeg','png','pdf'];
                if (in_array(strtolower($ext), $allowed) && move_uploaded_file($_FILES['id_proof']['tmp_name'], $target)) {
                    $id_proof_path = $target;
                }
            }

            // Hash password & insert
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO donors (full_name, phone, email, password, gender, dob, age, blood_group, available_time, weight, feedback, id_proof)
                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $phone, $email, $hashed, $gender, $dob ?: null, $age, $blood_group, $available_time, $weight, $feedback, $id_proof_path]);
            $success = "Registration successful! Welcome to LifeLink, $name 🎉";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Donor Registration</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: Arial; background:#f8f9fa; }
.hero { background:#dc3545; color:white; padding:50px 20px; text-align:center; margin-top: 10px; }
.card { border:none; border-radius:12px; }
.form-control, .form-select { border-radius:8px; padding:10px; }
label { font-weight:600; margin-bottom:5px; }
.weak{color:red;} .medium{color:orange;} .strong{color:green;}
textarea { min-height: 80px; }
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
<h2 class="fw-bold">Donor Registration Form</h2>
<p>Become a lifesaver ❤️</p>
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

<form class="card p-4 shadow" method="POST" action="register.php" enctype="multipart/form-data" onsubmit="return validateForm()">

<div class="row g-3">

<div class="col-md-6">
<label>Full Name</label>
<input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
<small id="nameError" class="text-danger"></small>
</div>

<div class="col-md-6">
<label>Phone</label>
<input type="tel" id="phone" name="phone" class="form-control" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
<small id="phoneError" class="text-danger"></small>
</div>

<div class="col-md-6">
<label>Email</label>
<input type="email" id="email" name="email" class="form-control" onkeyup="validateEmail()" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
<small id="emailError" class="text-danger"></small>
</div>

<div class="col-md-6">
<label>Password</label>
<input type="password" id="password" name="password" class="form-control" onkeyup="checkPassword()">
<p id="strength"></p>
</div>

<div class="col-md-6">
<label>Gender</label><br>
<div class="d-flex gap-3 mt-1">
  <div class="form-check">
    <input class="form-check-input" type="radio" name="gender" value="Male" <?php echo (($_POST['gender'] ?? '') === 'Male') ? 'checked' : ''; ?>>
    <label class="form-check-label">Male</label>
  </div>
  <div class="form-check">
    <input class="form-check-input" type="radio" name="gender" value="Female" <?php echo (($_POST['gender'] ?? '') === 'Female') ? 'checked' : ''; ?>>
    <label class="form-check-label">Female</label>
  </div>
  <div class="form-check">
    <input class="form-check-input" type="radio" name="gender" value="Other" <?php echo (($_POST['gender'] ?? '') === 'Other') ? 'checked' : ''; ?>>
    <label class="form-check-label">Other</label>
  </div>
</div>
</div>

<div class="col-md-6">
<label>Date of Birth</label>
<input type="date" id="dob" name="dob" class="form-control" value="<?php echo htmlspecialchars($_POST['dob'] ?? ''); ?>">
<small id="dobError" class="text-danger"></small>
</div>

<div class="col-md-6">
<label>Age</label>
<input type="number" id="age" name="age" class="form-control" onkeyup="validateAge()" value="<?php echo htmlspecialchars($_POST['age'] ?? ''); ?>">
<small id="ageError" class="text-danger"></small>
</div>

<div class="col-md-6">
<label>Blood Group</label>
<select id="bloodGroup" name="bloodGroup" class="form-select form-select-lg">
    <option value="">Select Blood Group</option>
    <?php foreach(['A+','A-','B+','B-','O+','O-','AB+','AB-'] as $bg): ?>
    <option <?php echo (($_POST['bloodGroup'] ?? '') === $bg) ? 'selected' : ''; ?>><?php echo $bg; ?></option>
    <?php endforeach; ?>
</select>
<small id="bloodError" class="text-danger"></small>
</div>

<div class="col-md-6">
<label>Available Time</label>
<select class="form-select" name="available_time">
<option value="Morning">Morning</option>
<option value="Afternoon">Afternoon</option>
<option value="Evening">Evening</option>
</select>
</div>

<div class="col-md-6">
<label>Upload ID Proof</label>
<input type="file" name="id_proof" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
</div>

<div class="col-md-12">
<label>Weight</label>
<input type="range" class="form-range" min="40" max="120" value="<?php echo $_POST['weight'] ?? 60; ?>" name="weight" oninput="showWeight(this.value)">
<p id="weightValue">Weight: <?php echo $_POST['weight'] ?? 60; ?> kg</p>
</div>

<div class="col-12">
<label>Feedback</label>
<textarea class="form-control" name="feedback"><?php echo htmlspecialchars($_POST['feedback'] ?? ''); ?></textarea>
</div>

</div>

<button type="submit" class="btn btn-danger w-100 mt-4">Submit</button>

</form>

</div>
</div>
</div>

<!-- JS (unchanged from original) -->
<script>
function validateName(){
let name=document.getElementById("name").value;
let regex=/^[A-Za-z ]+$/;
if(!regex.test(name)){
document.getElementById("nameError").innerText="Only letters allowed";
return false;
}
document.getElementById("nameError").innerText="";
return true;
}

function validatePhone(){
let phone=document.getElementById("phone").value;
if(phone.length!=10){
document.getElementById("phoneError").innerText="Enter 10 digits";
return false;
}
document.getElementById("phoneError").innerText="";
return true;
}

function validateEmail(){
let email = document.getElementById("email").value;
if(email === ""){
document.getElementById("emailError").innerText = "Email is required";
return false;
}
let pattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
if(!pattern.test(email)){
document.getElementById("emailError").innerText = "Enter valid email";
return false;
}
document.getElementById("emailError").innerText = "";
return true;
}

function checkPassword(){
let pass=document.getElementById("password").value;
let s=document.getElementById("strength");
if(pass.length<5){ s.innerText="Weak"; s.className="weak"; }
else if(pass.length<8){ s.innerText="Medium"; s.className="medium"; }
else{ s.innerText="Strong"; s.className="strong"; }
}

function showWeight(val){
document.getElementById("weightValue").innerText="Weight: "+val+" kg";
}

function validateDOB(){
let dob = document.getElementById("dob").value;
if(dob === ""){
document.getElementById("dobError").innerText = "Date of Birth is required";
return false;
}
let birthDate = new Date(dob);
let today = new Date();
let age = today.getFullYear() - birthDate.getFullYear();
let m = today.getMonth() - birthDate.getMonth();
if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) age--;
if(age < 18){
document.getElementById("dobError").innerText = "You must be at least 18 years old";
return false;
}
document.getElementById("dobError").innerText = "";
return true;
}

function validateAge(){
let age = document.getElementById("age").value;
if(age.trim() === ""){
document.getElementById("ageError").innerText = "Age is required";
return false;
}
age = Number(age);
if(age < 18){
document.getElementById("ageError").innerText = "You must be at least 18 years old";
return false;
}
if(age > 60){
document.getElementById("ageError").innerText = "Age should be below 60";
return false;
}
document.getElementById("ageError").innerText = "";
return true;
}

function validateBloodGroup(){
let blood = document.getElementById("bloodGroup").value;
if(blood === ""){
document.getElementById("bloodError").innerText = "Please select blood group";
return false;
}
document.getElementById("bloodError").innerText = "";
return true;
}

function validateForm(){
return validateName() && validatePhone() && validateDOB();
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
