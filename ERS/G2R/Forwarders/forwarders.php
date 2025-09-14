<?php
session_start();
require_once '../../database.php';

// Search logic
$staff = null;
$totalAssigned = 0;
$assignedForwarders = [];


// Update the search query to only find active staff
if (!empty($_GET['staff_search'])) {
  $keyword = '%' . $_GET['staff_search'] . '%';
  $stmt = $conn->prepare("SELECT * FROM staff_emails WHERE (staff_id LIKE ? OR name LIKE ? OR email LIKE ?) AND status = 'active'");
  $stmt->execute([$keyword, $keyword, $keyword]);
  $matchedStaff = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // Get selected staff if ID passed
  if (isset($_GET['staff_id'])) {
    foreach ($matchedStaff as $s) {
      if ($s['staff_id'] === $_GET['staff_id']) {
        $staff = $s;
        break;
      }
    }
  } elseif (count($matchedStaff) === 1) {
    $staff = $matchedStaff[0];
  }

  if ($staff) {
    $stmt = $conn->prepare("
      SELECT f.name
      FROM (
        SELECT forwarders_id, MAX(timestamp) as latest
        FROM staff_forwarder_logs
        WHERE staff_id = ?
        GROUP BY forwarders_id
      ) latest
      JOIN staff_forwarder_logs logs
        ON logs.forwarders_id = latest.forwarders_id AND logs.timestamp = latest.latest
      JOIN forwarders f ON f.id = logs.forwarders_id
      WHERE logs.staff_id = ? AND logs.action = 'add'
    ");
    $stmt->execute([$staff['staff_id'], $staff['staff_id']]);
    $assignedForwarders = $stmt->fetchAll(PDO::FETCH_COLUMN);
    $totalAssigned = count($assignedForwarders);
  }
}

// Fetch forwarders from database with icons
try {
    $stmt = $conn->query("SELECT name, icon_class FROM forwarders WHERE deleted = 0 ORDER BY name");
    $forwarders = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (PDOException $e) {
    // Fallback to hardcoded list if database query fails
    $forwarders = [
      'g2r_all' => 'bi-people',
      'g2r_management' => 'bi-person-workspace',
      'g2r_it' => 'bi-motherboard',
      'g2r_cme' => 'bi-diagram-3',
      'g2r_hr' => 'bi-person-badge',
      'g2r_dossier' => 'bi-folder2-open',
      'g2r_finance' => 'bi-cash-coin',
      'g2r_pmo' => 'bi-kanban',
      'g2r_ibc' => 'bi-broadcast-pin',
      'g2r_admin' => 'bi-gear',
      'g2r_safety' => 'bi-shield-exclamation',
      'enquiries' => 'bi-question-circle',
      'g2r_fiber' => 'bi-optical-audio',
      'g2r_slt' => 'bi-person-lines-fill',
      'g2r_acc' => 'bi-receipt',
      'g2r_central' => 'bi-building',
      'g2r_bd' => 'bi-graph-up-arrow',
      'g2r_hra' => 'bi-person-gear',
      'g2r_iso' => 'bi-award',
      'g2r_jendela' => 'bi-window',
      'g2r_tc' => 'bi-cpu',
      'helpdesk' => 'bi-headset',
      'procurement' => 'bi-cart-check',
      'yayasan.g2r' => 'bi-gift',
      'tulevahelpdesk' => 'bi-life-preserver',
      'yayasan.pma' => 'bi-person-fill-check',
      'g2r_payroll' => 'bi-wallet',
      'g2r_payrolls' => 'bi-wallet'
    ];
}

// Get total forwarders count
try {
    $totalForwardersStmt = $conn->query("SELECT COUNT(*) FROM forwarders WHERE deleted = 0");
    $totalForwarders = $totalForwardersStmt->fetchColumn();
} catch (PDOException $e) {
    $totalForwarders = count($forwarders); // Fallback to count of hardcoded list
}

// Get total active staff emails count
try {
    $totalStaffEmailsStmt = $conn->query("SELECT COUNT(*) FROM staff_emails WHERE status = 'active'");
    $totalStaffEmails = $totalStaffEmailsStmt->fetchColumn();
} catch (PDOException $e) {
    $totalStaffEmails = 0; // Fallback to 0 if query fails
}

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = 12;
$total = count($forwarders);
$totalPages = ceil($total / $perPage);
$start = ($page - 1) * $perPage;

// Get current page items
$currentPageItems = array_slice($forwarders, $start, $perPage, true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>G2R | Forwarders List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="fstyle.css">
  <style>
    .kpi-card {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }
    .kpi-card:hover {
      transform: translateY(-5px);
    }
    .kpi-icon {
      font-size: 2.5rem;
      margin-bottom: 10px;
    }
    .kpi-number {
      font-size: 2rem;
      font-weight: bold;
      margin-bottom: 5px;
    }
    .kpi-label {
      font-size: 0.9rem;
      opacity: 0.9;
    }
  </style>
</head>
<body>
  <!-- Sidebar Navigation -->
  <div class="sidebar">
    <h4 class="mb-4 text-center">ERS</h4>
    <ul class="nav flex-column">
      <li class="nav-item">
        <a class="nav-link" href="addSforwarder.php">
          <i class="bi bi-person-plus"></i> Assign Staff to Forwarders
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="createforwarder.php">
          <i class="bi bi-plus-circle"></i> Create New Forwarder
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="removeSforwarder.php">
          <i class="bi bi-person-dash"></i> Remove Staff from Forwarder
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="deleteforwarder.php">
          <i class="bi bi-trash"></i> Delete Forwarder
        </a>
      </li>
      <li class="nav-item mt-4">
        <a class="nav-link" href="../home.php">
          <i class="bi bi-house-door"></i> Home
        </a>
      </li>
    </ul>
  </div>

  <!-- Main Content Area -->
  <div class="main-content">
    <!-- Top Header with Search -->
    <div class="top-header">
      <div class="container d-flex align-items-center justify-content-between">
      <!-- Hamburger -->
      <button id="sidebarToggle" class="btn btn-outline-secondary d-md-none" type="button">
        <i class="bi bi-list"></i>
      </button>

      <!-- Search Form -->
      <form method="GET" class="d-flex flex-grow-1 ms-3">
        <input type="text" name="staff_search" class="form-control me-2"
              placeholder="Search Staff ID, Name or Email"
              value="<?= htmlspecialchars($_GET['staff_search'] ?? '') ?>" required>
        <button class="btn btn-primary" type="submit">
          <i class="bi bi-search"></i> 
        </button>
      </form>
    </div>
    </div>

    <!-- Dashboard Content -->
    <div class="container dashboard">
      <h2 class="text-center mb-4">G2R Email Repository System</h2>

      <!-- KPI Cards -->
      <div class="row mb-4">
        <div class="col-md-6 mb-2">
          <div class="kpi-card text-center">
            <i class="bi bi-envelope kpi-icon"></i>
            <div class="kpi-number"><?= $totalForwarders ?></div>
            <div class="kpi-label">Total Forwarders</div>
          </div>
        </div>
        <div class="col-md-6 mb-2">
          <div class="kpi-card text-center">
            <i class="bi bi-people kpi-icon"></i>
            <div class="kpi-number"><?= $totalStaffEmails ?></div>
            <div class="kpi-label">Active Staff Emails</div>
          </div>
        </div>
      </div>

      <div class="section-title">List of Forwarders</div>
      <div class="row g-4">
        <?php
        $counter = $start + 1;
        foreach ($currentPageItems as $name => $icon):
        ?>
        <div class="col-6 col-md-2 position-relative">
          <div class="position-absolute top-0 start-0 translate-middle badge-number">
            <?= $counter++ ?>
          </div>
          <a href="display_forwarders.php?type=<?= urlencode($name) ?>" class="tile d-block mt-4">
            <i class="bi <?= $icon ?>"></i>
            <div class="tile-label">
              <?= htmlspecialchars($name) ?>
            </div>
          </a>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Pagination -->
      <div class="d-flex justify-content-center mt-4">
        <nav>
          <ul class="pagination">
            <?php if ($page > 1): ?>
            <li class="page-item">
              <a class="page-link" href="?page=<?= $page - 1 ?><?= !empty($_GET['staff_search']) ? '&staff_search=' . urlencode($_GET['staff_search']) : '' ?>">Previous</a>
            </li>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
              <a class="page-link" href="?page=<?= $i ?><?= !empty($_GET['staff_search']) ? '&staff_search=' . urlencode($_GET['staff_search']) : '' ?>"><?= $i ?></a>
            </li>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
            <li class="page-item">
              <a class="page-link" href="?page=<?= $page + 1 ?><?= !empty($_GET['staff_search']) ? '&staff_search=' . urlencode($_GET['staff_search']) : '' ?>">Next</a>
            </li>
            <?php endif; ?>
          </ul>
        </nav>
      </div>

      <!-- Manage Forwarders Section -->
      <div class="section-title mt-5">Manage Forwarders</div>
      <div class="row g-4">
        <div class="col-6 col-md-3">
          <a href="addSforwarder.php" class="tile d-block text-center">
            <i class="bi bi-person-plus fs-2"></i>
            <div class="tile-label">Assign Staff to Forwarder</div>
          </a>
        </div>
        <div class="col-6 col-md-3">
          <a href="createforwarder.php" class="tile d-block text-center">
            <i class="bi bi-plus-circle fs-2"></i>
            <div class="tile-label">Create New Forwarder</div>
          </a>
        </div>
        <div class="col-6 col-md-3">
          <a href="removeSforwarder.php" class="tile d-block text-center">
            <i class="bi bi-person-dash fs-2"></i>
            <div class="tile-label">Remove Staff from Forwarder</div>
          </a>
        </div>
        <div class="col-6 col-md-3">
          <a href="deleteforwarder.php" class="tile d-block text-center">
            <i class="bi bi-trash fs-2"></i>
            <div class="tile-label">Delete Forwarder</div>
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Modals -->
  <?php if ($staff): ?>
  <!-- Staff Info Modal -->
  <div class="modal fade" id="searchResultModal" tabindex="-1" aria-labelledby="searchResultModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Staff Forwarder Info</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p><strong>Staff ID:</strong> <?= htmlspecialchars($staff['staff_id']) ?></p>
          <p><strong>Name:</strong> <?= htmlspecialchars($staff['name']) ?></p>
          <p><strong>Email:</strong> <?= htmlspecialchars($staff['email']) ?></p>
          <p><strong>Total Forwarders Assigned:</strong> <?= $totalAssigned ?></p>

          <?php if ($totalAssigned > 0): ?>
            <strong>Assigned Forwarders:</strong>
            <ul class="mt-2">
              <?php foreach ($assignedForwarders as $fwd): ?>
                <li><?= htmlspecialchars($fwd) ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            <i class="bi bi-arrow-left"></i> Back
          </button>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <?php if (!empty($matchedStaff) && count($matchedStaff) > 1): ?>
  <!-- Search Results Modal -->
  <div class="modal fade" id="selectStaffModal" tabindex="-1" aria-labelledby="selectStaffModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Multiple Staff Found</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <table class="table table-bordered table-sm">
            <thead>
              <tr>
                <th>Staff ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($matchedStaff as $s): ?>
                <tr <?= (isset($_GET['staff_id']) && $_GET['staff_id'] === $s['staff_id']) ? 'class="table-success"' : '' ?>>
                  <td><?= htmlspecialchars($s['staff_id']) ?></td>
                  <td><?= htmlspecialchars($s['name']) ?></td>
                  <td><?= htmlspecialchars($s['email']) ?></td>
                  <td>
                    <a href="?staff_search=<?= urlencode($_GET['staff_search']) ?>&staff_id=<?= urlencode($s['staff_id']) ?><?= isset($_GET['page']) ? '&page=' . $_GET['page'] : '' ?>" class="btn btn-sm btn-outline-primary">
                      View
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Show modals on page load
    window.addEventListener('DOMContentLoaded', () => {
      <?php if ($staff): ?>
        const staffInfoModal = new bootstrap.Modal(document.getElementById('searchResultModal'));
        staffInfoModal.show();
      <?php endif; ?>
      
      <?php if (!empty($matchedStaff) && count($matchedStaff) > 1 && !isset($_GET['staff_id'])): ?>
        const searchResultsModal = new bootstrap.Modal(document.getElementById('selectStaffModal'));
        searchResultsModal.show();
      <?php endif; ?>
    });
  </script>

  <script>
  document.getElementById('sidebarToggle').addEventListener('click', function () {
    document.querySelector('.sidebar').classList.toggle('collapsed');
    document.querySelector('.main-content').classList.toggle('expanded');
  });
</script>

</body>
</html>