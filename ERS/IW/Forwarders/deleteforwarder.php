<?php
session_start();
require_once '../../IWdatabase.php';

$message = '';
$error = '';
$forwarders = [];

// Fetch all active forwarders from database
try {
    $stmt = $conn->query("SELECT id, name, icon_class FROM forwarders WHERE deleted = 0 ORDER BY name");
    $forwarders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Database error: " . $e->getMessage();
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $forwarderId = $_POST['forwarder_id'] ?? '';
    $confirmation = trim($_POST['confirmation'] ?? '');
    $actedBy = trim($_POST['acted_by'] ?? '');
    
    // Validate inputs
    if (empty($forwarderId) || empty($confirmation) || empty($actedBy)) {
        $error = "All fields are required.";
    } else if ($confirmation !== 'delete') {
        $error = "Confirmation failed. You must type 'delete' to proceed.";
    } else {
        try {
            // Check if forwarder exists and is not already deleted
            $stmt = $conn->prepare("SELECT id, name FROM forwarders WHERE id = ? AND deleted = 0");
            $stmt->execute([$forwarderId]);
            $forwarder = $stmt->fetch();
            
            if (!$forwarder) {
                $error = "Forwarder not found or already deleted.";
            } else {
                // Soft delete the forwarder (set deleted flag to 1)
                $stmt = $conn->prepare("UPDATE forwarders SET deleted = 1 WHERE id = ?");
                $stmt->execute([$forwarderId]);
                
                // Log the deletion action
                $stmt = $conn->prepare("INSERT INTO forwarder_deletion_logs (forwarder_id, action, acted_by, timestamp) VALUES (?, 'delete', ?, NOW())");
                $stmt->execute([$forwarderId, $actedBy]);
                
                $_SESSION['message'] = "Forwarder '{$forwarder['name']}' has been successfully deleted!";
                header("Location: deleteforwarder.php");
                exit;
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>IW | Delete Forwarder</title>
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
        <h2 class="text-left">Delete Forwarder</h2>
        <hr class="mb-2">
    </div>
  </nav>

  <div class="container mt-5">
    <?php if (!empty($_SESSION['message'])): ?>
      <div class="alert alert-success"><?= $_SESSION['message'] ?></div>
      <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <?php if (empty($forwarders)): ?>
      <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> No forwarders available for deletion.
      </div>
    <?php else: ?>
      <div class="row justify-content-center">
        <div class="col-md-8">
          <div class="card">
            <div class="card-header">
              <h5 class="card-title mb-0">Select Forwarder to Delete</h5>
            </div>
            <div class="card-body">
              <form method="POST" id="deleteForwarderForm">
                <div class="mb-3">
                  <label for="forwarder_id" class="form-label">Forwarder <span class="text-danger">*</span></label>
                  <select class="form-select" id="forwarder_id" name="forwarder_id" required>
                    <option value="">-- Select a forwarder --</option>
                    <?php foreach ($forwarders as $fwd): ?>
                      <option value="<?= $fwd['id'] ?>">
                        <?= htmlspecialchars($fwd['name']) ?> 
                        <?php if (!empty($fwd['icon_class'])): ?>
                          (<?= $fwd['icon_class'] ?>)
                        <?php endif; ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="mb-3">
                  <label for="acted_by" class="form-label">Action Performed By <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="acted_by" name="acted_by" 
                         placeholder="Enter your name or ID" required>
                </div>

                <div class="text-end">
                  <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal">
                    <i class="bi bi-trash"></i> Delete Forwarder
                  </button>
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
                        <p>This action will <strong>soft delete</strong> the selected forwarder.</p>
                        <p><strong>What happens after deletion?</strong></p>
                        <ul>
                          <li>The forwarder will be removed from display</li>
                          <li>It will no longer appear in the forwarders list</li>
                          <li>It will be removed from assignment options</li>
                          <li>Historical data will be preserved in the database</li>
                        </ul>
                        <p>Please type <strong>delete</strong> to confirm:</p>
                        <input type="text" id="deleteConfirmationInput" class="form-control" placeholder="Type 'delete' here">
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-danger" onclick="submitIfConfirmed()">Confirm & Delete</button>
                      </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function submitIfConfirmed() {
      const input = document.getElementById('deleteConfirmationInput');
      const form = document.getElementById('deleteForwarderForm');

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