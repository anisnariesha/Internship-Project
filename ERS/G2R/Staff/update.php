<?php
  session_start();
  include '../../database.php';

  $record = null;
  $updateSuccess = false;

  // Search by name or staff_id
  if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['search'])) {
      $searchTerm = '%' . $_GET['search'] . '%';
      $stmt = $conn->prepare("SELECT * FROM staff_emails WHERE staff_id LIKE ? OR name LIKE ? LIMIT 1");
      $stmt->execute([$searchTerm, $searchTerm]);
      $record = $stmt->fetch();
  }

  // Or fetch by ID (after update redirect)
  if (!$record && isset($_GET['id'])) {
      $stmt = $conn->prepare("SELECT * FROM staff_emails WHERE id = ?");
      $stmt->execute([$_GET['id']]);
      $record = $stmt->fetch();
  }

  // Handle update submission
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $id = $_POST['id'];
      $staff_id = $_POST['staff_id'];
      $name = $_POST['name'];
      $email = $_POST['email'];
      $department = $_POST['department'];
      $region = $_POST['region'];
      $status = $_POST['status'];

      $stmt = $conn->prepare("UPDATE staff_emails SET staff_id = ?, name = ?, email = ?, department = ?, region = ?, status = ? WHERE id = ?");
      $updateSuccess = $stmt->execute([$staff_id, $name, $email, $department, $region, $status, $id]);

      if ($updateSuccess) {
          $searchParam = urlencode($staff_id);
          header("Location: update.php?search=$searchParam&updated=1");
          exit;
      }
  }
?>
<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="UTF-8">
      <title>G2R | Update Email</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
      <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&display=swap" rel="stylesheet">
      <link rel='stylesheet' href='sstyle.css'>
    </head>
    <body>
      <nav class="d-flex justify-content-between align-items-center p-3 bg-light shadow-sm">
        <div class="container mt-2">
          <h2 class="text-left">Update Details</h2>
          <!-- Draws a horizontal line -->
          <hr class="mb-2">
        </div>
      </nav> 

      <div class="container mt-2">
        <?php if (isset($_GET['updated'])): ?>
          <div class="alert alert-success">Record updated successfully!</div>
        <?php endif; ?>

        <!-- Search Bar -->
        <div class="row mb-2">
          <div class="col">
            <form method="GET" class="d-flex align-items-center" id="searchForm" style="position: relative; max-width: 100%;">
              <div class="position-relative flex-grow-1">
                <input type="text" name="search" id="searchInput" class="form-control pe-4" placeholder="Enter Staff ID or Name" required value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                <span id="clearSearch" class="position-absolute top-50 end-0 translate-middle-y me-2 text-muted" role="button" style="cursor:pointer; font-size: 1.2rem; display: none;">&times;</span>
              </div>
              <button type="submit" class="btn btn-primary ms-2">Search</button>
            </form>
          </div>
        </div>

        <?php if (!$record && isset($_GET['search'])): ?>
          <div class="alert alert-warning">No matching staff found.</div>
        <?php endif; ?>

        <div class="row">
          <!-- Left Panel -->
          <div class="col-md-6">
            <div class="card mb-4">
              <div class="card-header bg-primary text-white">
                Staff Details
              </div>
              <div class="card-body">
                <?php if ($record): ?>
                  <p><strong>Staff ID:</strong> <?= htmlspecialchars($record['staff_id']) ?></p>
                  <p><strong>Name:</strong> <?= htmlspecialchars($record['name']) ?></p>
                  <p><strong>Email:</strong> <?= htmlspecialchars($record['email']) ?></p>
                  <p><strong>Department:</strong> <?= htmlspecialchars($record['department']) ?></p>
                  <p><strong>Region:</strong> <?= htmlspecialchars($record['region']) ?></p>
                  <p><strong>Status:</strong> <?= htmlspecialchars($record['status']) ?></p>
                <?php else: ?>
                  <p>No record selected. Please search to view staff details.</p>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <!-- Right Panel -->
          <div class="col-md-6">
            <div class="card">
              <div class="card-header bg-primary text-white">
                Edit Email Record
              </div>
              <div class="card-body <?= !$record ? 'form-disabled' : '' ?>">
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $record['id'] ?? '' ?>">
                    <div class="mb-3">
                      <label class="form-label">Staff ID</label>
                      <input type="text" name="staff_id" class="form-control" value="<?= htmlspecialchars($record['staff_id'] ?? '') ?>" required <?= !$record ? 'readonly' : '' ?>>
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Name</label>
                      <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($record['name'] ?? '') ?>" required <?= !$record ? 'readonly' : '' ?>>
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Email</label>
                      <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($record['email'] ?? '') ?>" required <?= !$record ? 'readonly' : '' ?>>
                    </div>
                    <div class="row mb-3">
                      <div class="col-md-6">
                        <label class="form-label">Department</label>
                        <!-- Department Select -->
                        <select name="department" class="form-select" required <?= !$record ? 'disabled' : '' ?>>
                          <option disabled <?= !isset($record['department']) ? 'selected' : '' ?>>Select Department</option>
                          <?php
                            $departments = ["HR", "ITSI", "FN", "CEOFF", "CME", "IBC", "PMO", "Safety", "Go_To_Market"];
                            foreach ($departments as $d) {
                                $selected = isset($record['department']) && $record['department'] === $d ? 'selected' : '';
                                echo "<option value=\"$d\" $selected>$d</option>";
                            }
                          ?>
                        </select>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label">Region</label>
                        <!-- Region Select -->
                        <select name="region" class="form-select" required <?= !$record ? 'disabled' : '' ?>>
                          <option disabled <?= !isset($record['region']) ? 'selected' : '' ?>>Select Region</option>
                          <?php
                            $regions = ["CENTRAL", "HQ", "SOUTHERN"];
                            foreach ($regions as $r) {
                                $selected = isset($record['region']) && $record['region'] === $r ? 'selected' : '';
                                echo "<option value=\"$r\" $selected>$r</option>";
                            }
                          ?>
                        </select>
                      </div>
                    </div>

                    <div class="mb-3">
                      <label class="form-label">Status</label>
                      <!-- Status Select -->
                      <select name="status" class="form-select" required <?= !$record ? 'disabled' : '' ?>>
                        <option disabled <?= !isset($record['status']) ? 'selected' : '' ?>>Select Status</option>
                        <option value="active" <?= (isset($record['status']) && $record['status'] === 'active') ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= (isset($record['status']) && $record['status'] === 'inactive') ? 'selected' : '' ?>>Inactive</option>
                      </select>
                    </div>
                      <div class="text mt-4">
                        <div class="d-grid d-md-inline mb-2 mb-md-0 me-md-2">
                          <button type="button" class="btn btn-outline-secondary btn-sm px-4 py-2 rounded-2" onclick="history.back();">
                            <i class="bi bi-arrow-left"></i> Back
                          </button>
                        </div>
                        <div class="d-grid d-md-inline mb-2 mb-md-0 me-md-2">
                            <button type="submit" class="btn btn-primary btn-sm px-4 py-2 rounded-2" <?= !$record ? 'disabled' : '' ?>>
                                <i class="bi bi-pencil-square"></i> Update
                            </button>
                        </div>
                        <div class="d-grid d-md-inline">
                            <a href="staff.php" class="btn btn-danger btn-sm px-4 py-2 rounded-2">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                        </div>
                      </div>
                  </form>
              </div>
            </div>
          </div>
        </div>
      </div>
      <script>
        const input = document.getElementById('searchInput');
        const clearBtn = document.getElementById('clearSearch');

        function toggleClearBtn() {
          clearBtn.style.display = input.value.length > 0 ? 'inline' : 'none';
        }

        input.addEventListener('input', toggleClearBtn);
        window.addEventListener('load', toggleClearBtn);

        clearBtn.addEventListener('click', () => {
          input.value = '';
          toggleClearBtn();
          const url = new URL(window.location.href);
          url.searchParams.delete('search');
          url.searchParams.delete('updated');
          window.location.href = url.pathname;
        });
      </script>

      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
  </html>