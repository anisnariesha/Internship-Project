<?php
session_start();
require_once '../../database.php';

// List of forwarder names
$stmt = $conn->query("SELECT name FROM forwarders WHERE deleted = 0 ORDER BY name");
$forwarders = $stmt->fetchAll(PDO::FETCH_COLUMN);

if (empty($forwarders)) {
    // Fallback to hardcoded list if database is empty
    $forwarders = [
      'g2r_all', 'g2r_management', 'g2r_it', 'g2r_cme', 'g2r_hr',
      'g2r_dossier', 'g2r_finance', 'g2r_pmo', 'g2r_ibc', 'g2r_admin',
      'g2r_safety', 'enquiries', 'g2r_fiber', 'g2r_slt', 'g2r_acc',
      'g2r_central', 'g2r_bd', 'g2r_hra', 'g2r_iso', 'g2r_jendela',
      'g2r_tc', 'helpdesk', 'procurement', 'yayasan.g2r',
      'tulevahelpdesk', 'yayasan.pma', 'g2r_payroll', 'g2r_payrolls'
    ];
}

$staff = null;
$message = '';

if (!empty($_GET['search'])) {
  $keyword = '%' . $_GET['search'] . '%';
  $stmt = $conn->prepare("SELECT * FROM staff_emails WHERE (staff_id LIKE ? OR email LIKE ?) AND status = 'active'");
  $stmt->execute([$keyword, $keyword]);
  $staff = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$staff) {
    $message = "No active staff found matching your search.";
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['staff_id']) && !empty($_POST['forwarders']) && !empty($_POST['acted_by'])) {
  $staff_id = $_POST['staff_id'];
  $acted_by = $_POST['acted_by'];
  $selectedForwarders = $_POST['forwarders'];

  foreach ($selectedForwarders as $fwd) {
    $stmt = $conn->prepare("SELECT id FROM forwarders WHERE name = ?");
    $stmt->execute([$fwd]);
    $forwarder = $stmt->fetch();

    if ($forwarder) {
      $forwarder_id = $forwarder['id'];

      // Insert into staff_forwarders
      $stmt = $conn->prepare("INSERT IGNORE INTO staff_forwarders (staff_id, forwarders_id) VALUES (?, ?)");
      $stmt->execute([$staff_id, $forwarder_id]);

      // Insert log into staff_forwarder_logs
      $stmt = $conn->prepare("INSERT INTO staff_forwarder_logs (staff_id, forwarders_id, action, acted_by, timestamp) VALUES (?, ?, 'add', ?, NOW())");
      $stmt->execute([$staff_id, $forwarder_id, $acted_by]);
    }
  }

  $_SESSION['message'] = "Forwarders successfully assigned and logged.";
  header("Location: addSforwarder.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>G2R | Add Staff to Forwarders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="fstyle.css?v=1.01">

</head>
<body>
  <nav class="d-flex justify-content-between align-items-center p-3 bg-light shadow-sm">
    <a href="forwarders.php" class="btn btn-secondary">
      <i class="bi bi-arrow-left"></i> Back
    </a>
    <div class="container mt-2">
        <h2 class="text-left">Assign Staff to Forwarders</h2>
        <!-- Draws a horizontal line -->
        <hr class="mb-2">
    </div>
  </nav>

  <div class="container mt-5">
    <?php if (!empty($_SESSION['message'])): ?>
      <div class="alert alert-success"><?= $_SESSION['message'] ?></div>
      <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <?php if ($message): ?>
      <div class="alert alert-warning"><?= $message ?></div>
    <?php endif; ?>

    <!-- Search form -->
    <form class="mb-4" method="GET">
      <div class="row g-2 align-items-center">
        <div class="col-md-8">
          <input type="text" name="search" class="form-control" placeholder="Search by Staff ID or Email" required>
        </div>
        <div class="col-md-4">
          <button type="submit" class="btn btn-primary w-100">Search</button>
        </div>
      </div>
    </form>

    <!-- Display and assign forwarders -->
    <form method="POST">
      <?php if ($staff): ?>
        <div class="mb-3">
          <strong>Staff ID:</strong> <?= htmlspecialchars($staff['staff_id']) ?><br>
          <strong>Name:</strong> <?= htmlspecialchars($staff['name']) ?><br>
          <strong>Email:</strong> <?= htmlspecialchars($staff['email']) ?>
          <input type="hidden" name="staff_id" value="<?= htmlspecialchars($staff['staff_id']) ?>">
        </div>

        <div class="mb-3">
          <label for="acted_by" class="form-label">Action Performed By:</label>
          <input type="text" name="acted_by" id="acted_by" class="form-control" placeholder="Enter your name or ID" required>
        </div>
      <?php endif; ?>

      <div class="row">
        <?php $index = 1; ?>
        <?php foreach ($forwarders as $fwd): ?>
          <div class="col-6 col-md-3 mb-3 position-relative">
            <div class="position-absolute top-50 start-0 translate-middle badge-number">
              <?= $index ?>
            </div>
            <div class="form-check ms-4 mt-2">
              <input class="form-check-input" type="checkbox" name="forwarders[]" value="<?= htmlspecialchars($fwd) ?>" id="<?= $fwd ?>" <?= $staff ? '' : 'disabled' ?>>
              <label class="form-check-label" for="<?= $fwd ?>"><?= $fwd ?></label>
            </div>
          </div>
          <?php $index++; ?>
        <?php endforeach; ?>
      </div>

      <?php if ($staff): ?>
        <div class="mt-4 text-end">
          <button type="submit" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Add Forwarders
          </button>
        </div>
      <?php endif; ?>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>