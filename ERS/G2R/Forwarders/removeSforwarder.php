<?php
session_start();
require_once '../../database.php';

$staff = null;
$assignedForwarders = [];
$message = '';

if (!empty($_GET['search'])) {
  $keyword = '%' . $_GET['search'] . '%';
  $stmt = $conn->prepare("SELECT * FROM staff_emails WHERE staff_id LIKE ? OR name LIKE ? OR email LIKE ?");
  $stmt->execute([$keyword, $keyword, $keyword]);
  $staff = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($staff) {
    // Fetch only forwarders where the latest action is 'add'
    $stmt = $conn->prepare("
      SELECT f.id AS forwarders_id, f.name
      FROM (
        SELECT staff_id, forwarders_id, MAX(timestamp) AS latest
        FROM staff_forwarder_logs
        GROUP BY staff_id, forwarders_id
      ) latest_logs
      JOIN staff_forwarder_logs logs
        ON logs.staff_id = latest_logs.staff_id
        AND logs.forwarders_id = latest_logs.forwarders_id
        AND logs.timestamp = latest_logs.latest
      JOIN forwarders f ON logs.forwarders_id = f.id
      WHERE logs.staff_id = ? AND logs.action = 'add'
    ");
    $stmt->execute([$staff['staff_id']]);
    $assignedForwarders = $stmt->fetchAll(PDO::FETCH_ASSOC);
  } else {
    $message = "No staff found matching your search.";
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['staff_id'], $_POST['acted_by'], $_POST['confirmation'], $_POST['forwarders'])) {
  if (trim($_POST['confirmation']) !== 'delete') {
    $_SESSION['message'] = "Confirmation failed. You must type 'delete' to proceed.";
    header("Location: remove_staff_from_forwarder.php?search=" . urlencode($_POST['staff_id']));
    exit;
  }

  $staff_id = $_POST['staff_id'];
  $acted_by = $_POST['acted_by'];
  $forwarders = $_POST['forwarders'];

  foreach ($forwarders as $fwd_id) {
    // Log the removal only (no physical delete, soft delete concept)
    $stmt = $conn->prepare("INSERT INTO staff_forwarder_logs (staff_id, forwarders_id, action, acted_by, timestamp) VALUES (?, ?, 'remove', ?, NOW())");
    $stmt->execute([$staff_id, $fwd_id, $acted_by]);
  }

  $_SESSION['message'] = "Forwarders successfully removed.";
  header("Location: removeSforwarder.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>G2R | Remove Staff from Forwarders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&display=swap" rel="stylesheet">
  <link href="fstyle.css" rel="stylesheet">
</head>
<body>
  <nav class="d-flex justify-content-between align-items-center p-3 bg-light shadow-sm">
    <a href="forwarders.php" class="btn btn-secondary">
      <i class="bi bi-arrow-left"></i> Back
    </a>
    <div class="container mt-2">
        <h2 class="text-left">Remove Staff from Forwarders</h2>
        <!-- Draws a horizontal line -->
        <hr class="mb-2">
    </div>
  </nav>
  <div class="container mt-4">    
    <?php if (!empty($_SESSION['message'])): ?>
      <div class="alert alert-warning"><?= $_SESSION['message'] ?></div>
      <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <?php if ($message): ?>
      <div class="alert alert-danger"><?= $message ?></div>
    <?php endif; ?>

    <!-- Search form -->
    <form class="mb-4" method="GET">
      <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Search by Staff ID, Name, or Email" required>
        <button type="submit" class="btn btn-primary">Search</button>
      </div>
    </form>

    <?php if ($staff): ?>
      <form method="POST">
        <input type="hidden" name="staff_id" value="<?= htmlspecialchars($staff['staff_id']) ?>">

        <div class="mb-3">
          <strong>Staff ID:</strong> <?= htmlspecialchars($staff['staff_id']) ?><br>
          <strong>Name:</strong> <?= htmlspecialchars($staff['name']) ?><br>
          <strong>Email:</strong> <?= htmlspecialchars($staff['email']) ?>
        </div>

        <?php if (count($assignedForwarders) > 0): ?>
          <div class="mb-3">
            <label class="form-label">Select Forwarders to Remove:</label>
            <div class="row">
              <?php foreach ($assignedForwarders as $index => $fwd): ?>
                <div class="col-md-4">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="forwarders[]" value="<?= $fwd['forwarders_id'] ?>" id="fwd<?= $index ?>">
                    <label class="form-check-label" for="fwd<?= $index ?>"><?= htmlspecialchars($fwd['name']) ?></label>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="mb-3">
            <label for="acted_by" class="form-label">Action Performed By:</label>
            <input type="text" name="acted_by" id="acted_by" class="form-control" placeholder="Enter your name or ID" required>
          </div>

          <div class="text-end">
            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal">
              <i class="bi bi-trash"></i> Remove Selected Forwarders
            </button>
          </div>

        <?php else: ?>
          <div class="alert alert-info">This staff is not assigned to any forwarders.</div>
        <?php endif; ?>
      </form>
    <?php endif; ?>
  </div>

  <!-- Modal for delete confirmation -->
  <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Deletion</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p>This action will remove the selected forwarders for this staff.</p>
          <p>Please type <strong>delete</strong> to confirm:</p>
          <input type="text" id="deleteConfirmationInput" class="form-control" placeholder="Type 'delete' here">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" onclick="submitIfConfirmed()">Confirm & Remove</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    function submitIfConfirmed() {
      const input = document.getElementById('deleteConfirmationInput');
      const form = document.querySelector('form[method="POST"]');

      if (input.value.trim().toLowerCase() === 'delete') {
        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'confirmation';
        hiddenInput.value = 'delete';
        form.appendChild(hiddenInput);

        form.submit();
      } else {
        alert("You must type 'delete' to proceed.");
      }
    }
  </script>
</body>
</html>