<?php
// admin-dashboard.php - Protected Admin Dashboard
session_start();
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header("Location: admin-login.php");
    exit;
}
require_once 'db.php';

// Handle status update for blood requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $req_id    = intval($_POST['req_id']);
    $newStatus = $_POST['new_status'];
    $allowed   = ['Pending','Fulfilled','Cancelled'];
    if (in_array($newStatus, $allowed)) {
        $pdo->prepare("UPDATE blood_requests SET status=? WHERE id=?")->execute([$newStatus, $req_id]);
    }
    header("Location: admin-dashboard.php");
    exit;
}

// Handle donor delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_donor'])) {
    $donor_id = intval($_POST['donor_id']);
    $pdo->prepare("DELETE FROM donors WHERE id=?")->execute([$donor_id]);
    header("Location: admin-dashboard.php");
    exit;
}

// Fetch stats
$total_donors   = $pdo->query("SELECT COUNT(*) FROM donors")->fetchColumn();
$total_requests = $pdo->query("SELECT COUNT(*) FROM blood_requests")->fetchColumn();
$pending        = $pdo->query("SELECT COUNT(*) FROM blood_requests WHERE status='Pending'")->fetchColumn();
$fulfilled      = $pdo->query("SELECT COUNT(*) FROM blood_requests WHERE status='Fulfilled'")->fetchColumn();

// Fetch donors
$donors   = $pdo->query("SELECT * FROM donors ORDER BY created_at DESC")->fetchAll();
// Fetch requests
$requests = $pdo->query("SELECT * FROM blood_requests ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Dashboard - LifeLink</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
body { background: #f4f6fb; font-family: Arial, sans-serif; }
.sidebar { background: #dc3545; min-height: 100vh; padding: 20px 0; }
.sidebar a { color: rgba(255,255,255,0.85); display: block; padding: 12px 24px; text-decoration: none; transition: 0.2s; }
.sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.15); color: white; }
.sidebar .brand { color: white; font-size: 1.3rem; font-weight: 700; padding: 16px 24px 24px; border-bottom: 1px solid rgba(255,255,255,0.2); margin-bottom: 10px; }
.stat-card { border: none; border-radius: 12px; }
.table th { font-weight: 600; }
.badge-admin { background: rgba(220,53,69,0.1); color: #dc3545; border: 1px solid rgba(220,53,69,0.2); border-radius: 50px; padding: 5px 14px; font-size: 13px; font-weight: 600; }
</style>
</head>
<body>

<div class="container-fluid">
<div class="row">

  <!-- SIDEBAR -->
  <div class="col-md-2 sidebar px-0">
    <div class="brand">🩸 LifeLink Admin</div>
    <a href="#overview" class="active"><i class="bi bi-speedometer2 me-2"></i>Overview</a>
    <a href="#donors"><i class="bi bi-people me-2"></i>Donors</a>
    <a href="#requests"><i class="bi bi-clipboard-pulse me-2"></i>Requests</a>
    <a href="index.php" class="mt-4"><i class="bi bi-house me-2"></i>Main Site</a>
    <a href="logout.php" class="text-warning"><i class="bi bi-box-arrow-left me-2"></i>Logout</a>
  </div>

  <!-- MAIN CONTENT -->
  <div class="col-md-10 p-4">

    <!-- TOPBAR -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="fw-bold text-danger mb-0"><i class="bi bi-speedometer2 me-2"></i>Admin Dashboard</h4>
      <span class="badge-admin">👤 <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
    </div>

    <!-- STAT CARDS -->
    <div class="row g-4 mb-5" id="overview">
      <div class="col-md-3">
        <div class="card stat-card shadow-sm border-0 text-center p-3">
          <h2 class="text-danger"><?php echo $total_donors; ?></h2>
          <p class="text-muted mb-0">Total Donors</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card stat-card shadow-sm border-0 text-center p-3">
          <h2 class="text-primary"><?php echo $total_requests; ?></h2>
          <p class="text-muted mb-0">Blood Requests</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card stat-card shadow-sm border-0 text-center p-3">
          <h2 class="text-warning"><?php echo $pending; ?></h2>
          <p class="text-muted mb-0">Pending Requests</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card stat-card shadow-sm border-0 text-center p-3">
          <h2 class="text-success"><?php echo $fulfilled; ?></h2>
          <p class="text-muted mb-0">Fulfilled</p>
        </div>
      </div>
    </div>

    <!-- DONORS TABLE -->
    <div class="card shadow-sm border-0 mb-5" id="donors">
      <div class="card-header bg-danger text-white fw-bold">
        <i class="bi bi-people me-2"></i>Registered Donors
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover table-bordered mb-0">
            <thead class="table-light">
              <tr>
                <th>#</th><th>Name</th><th>Phone</th><th>Email</th>
                <th>Blood Group</th><th>Age</th><th>Gender</th><th>Registered</th><th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($donors)): ?>
              <tr><td colspan="9" class="text-center text-muted py-4">No donors registered yet.</td></tr>
              <?php else: foreach($donors as $i => $d): ?>
              <tr>
                <td><?php echo $i+1; ?></td>
                <td><?php echo htmlspecialchars($d['full_name']); ?></td>
                <td><?php echo htmlspecialchars($d['phone']); ?></td>
                <td><?php echo htmlspecialchars($d['email']); ?></td>
                <td><span class="badge bg-danger"><?php echo htmlspecialchars($d['blood_group']); ?></span></td>
                <td><?php echo htmlspecialchars($d['age']); ?></td>
                <td><?php echo htmlspecialchars($d['gender']); ?></td>
                <td><?php echo date('d M Y', strtotime($d['created_at'])); ?></td>
                <td>
                  <form method="POST" onsubmit="return confirm('Delete this donor?')">
                    <input type="hidden" name="donor_id" value="<?php echo $d['id']; ?>">
                    <button type="submit" name="delete_donor" class="btn btn-sm btn-outline-danger">
                      <i class="bi bi-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- BLOOD REQUESTS TABLE -->
    <div class="card shadow-sm border-0 mb-5" id="requests">
      <div class="card-header bg-danger text-white fw-bold">
        <i class="bi bi-clipboard-pulse me-2"></i>Blood Requests
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover table-bordered mb-0">
            <thead class="table-light">
              <tr>
                <th>#</th><th>Patient</th><th>Blood</th><th>Units</th>
                <th>Hospital</th><th>City</th><th>Phone</th><th>Date</th><th>Urgency</th><th>Status</th><th>Update</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($requests)): ?>
              <tr><td colspan="11" class="text-center text-muted py-4">No requests submitted yet.</td></tr>
              <?php else: foreach($requests as $i => $r): ?>
              <tr>
                <td><?php echo $i+1; ?></td>
                <td><?php echo htmlspecialchars($r['patient_name']); ?></td>
                <td><span class="badge bg-danger"><?php echo htmlspecialchars($r['blood_group']); ?></span></td>
                <td><?php echo htmlspecialchars($r['units']); ?></td>
                <td><?php echo htmlspecialchars($r['hospital_name']); ?></td>
                <td><?php echo htmlspecialchars($r['city']); ?></td>
                <td><?php echo htmlspecialchars($r['phone']); ?></td>
                <td><?php echo htmlspecialchars($r['required_date']); ?></td>
                <td>
                  <?php $u = $r['urgency']; ?>
                  <span class="badge <?php echo $u === 'Emergency' ? 'bg-danger' : 'bg-secondary'; ?>"><?php echo htmlspecialchars($u); ?></span>
                </td>
                <td>
                  <?php $s = $r['status']; ?>
                  <span class="badge <?php echo $s==='Fulfilled'?'bg-success':($s==='Cancelled'?'bg-secondary':'bg-warning text-dark'); ?>">
                    <?php echo htmlspecialchars($s); ?>
                  </span>
                </td>
                <td>
                  <form method="POST" class="d-flex gap-1">
                    <input type="hidden" name="req_id" value="<?php echo $r['id']; ?>">
                    <select name="new_status" class="form-select form-select-sm">
                      <option value="Pending" <?php echo $s==='Pending'?'selected':''; ?>>Pending</option>
                      <option value="Fulfilled" <?php echo $s==='Fulfilled'?'selected':''; ?>>Fulfilled</option>
                      <option value="Cancelled" <?php echo $s==='Cancelled'?'selected':''; ?>>Cancelled</option>
                    </select>
                    <button type="submit" name="update_status" class="btn btn-sm btn-danger">✓</button>
                  </form>
                </td>
              </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div><!-- /main -->
</div><!-- /row -->
</div><!-- /container -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
