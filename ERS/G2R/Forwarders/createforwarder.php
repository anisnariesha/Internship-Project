<?php
session_start();
require_once '../../database.php';

$message = '';
$error = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $forwarderName = trim($_POST['forwarder_name']);
    $iconClass = trim($_POST['icon_class']);
    $actedBy = trim($_POST['acted_by']);
    
    // Validate inputs
    if (empty($forwarderName) || empty($actedBy)) {
        $error = "Forwarder name and acted by fields are required.";
    } else if (!preg_match('/^[a-zA-Z0-9._-]+$/', $forwarderName)) {
        $error = "Forwarder name can only contain letters, numbers, dots, hyphens, and underscores.";
    } else {
        try {
            // Check if forwarder already exists
            $stmt = $conn->prepare("SELECT id FROM forwarders WHERE name = ?");
            $stmt->execute([$forwarderName]);
            
            if ($stmt->fetch()) {
                $error = "A forwarder with this name already exists.";
            } else {
                // Default icon if not provided
                if (empty($iconClass)) {
                    $iconClass = 'bi-envelope';
                }
                
                // Insert new forwarder
                $stmt = $conn->prepare("INSERT INTO forwarders (name, icon_class) VALUES (?, ?)");
                $stmt->execute([$forwarderName, $iconClass]);
                
                // Log the action
                $forwarderId = $conn->lastInsertId();
                $stmt = $conn->prepare("INSERT INTO forwarder_creation_logs (forwarder_id, action, acted_by, timestamp) VALUES (?, 'create', ?, NOW())");
                $stmt->execute([$forwarderId, $actedBy]);
                
                $_SESSION['message'] = "Forwarder '$forwarderName' created successfully!";
                header("Location: createforwarder.php");
                exit;
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}

// Get list of available Bootstrap icons for suggestions
$bootstrapIcons = [
    'bi-envelope', 'bi-people', 'bi-person', 'bi-person-badge', 'bi-person-workspace',
    'bi-motherboard', 'bi-diagram-3', 'bi-folder2-open', 'bi-cash-coin', 'bi-kanban',
    'bi-broadcast-pin', 'bi-gear', 'bi-shield-exclamation', 'bi-question-circle',
    'bi-optical-audio', 'bi-person-lines-fill', 'bi-receipt', 'bi-building',
    'bi-graph-up-arrow', 'bi-person-gear', 'bi-award', 'bi-window', 'bi-cpu',
    'bi-headset', 'bi-cart-check', 'bi-gift', 'bi-life-preserver', 'bi-person-fill-check',
    'bi-wallet', 'bi-plus-circle', 'bi-trash', 'bi-search', 'bi-house-door',
    'bi-arrow-left', 'bi-list', 'bi-check-circle', 'bi-exclamation-triangle'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>G2R | Create New Forwarder</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="fstyle.css?v=1.01">
  <style>
    .icon-preview {
        font-size: 24px;
        margin-right: 10px;
        vertical-align: middle;
    }
    .icon-option {
        padding: 8px;
        cursor: pointer;
        border-radius: 4px;
    }
    .icon-option:hover {
        background-color: #f8f9fa;
    }
    #iconSuggestions {
        max-height: 200px;
        overflow-y: auto;
        position: absolute;
        width: 100%;
        z-index: 1000;
        background: white;
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        display: none;
    }
  </style>
</head>
<body>
  <nav class="d-flex justify-content-between align-items-center p-3 bg-light shadow-sm">
    <a href="forwarders.php" class="btn btn-secondary">
      <i class="bi bi-arrow-left"></i> Back
    </a>
    <div class="container mt-2">
        <h2 class="text-left">Create New Forwarder</h2>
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

    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title mb-0">Forwarder Details</h5>
          </div>
          <div class="card-body">
            <form method="POST" id="createForwarderForm">
              <div class="mb-3">
                <label for="forwarder_name" class="form-label">Forwarder Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="forwarder_name" name="forwarder_name" 
                       placeholder="e.g., g2r_marketing" required pattern="[a-zA-Z0-9._-]+"
                       title="Only letters, numbers, dots, hyphens, and underscores are allowed">
                <div class="form-text">Only use letters, numbers, dots, hyphens, and underscores. No spaces allowed.</div>
              </div>

              <div class="mb-3">
                <label for="icon_class" class="form-label">Icon Class</label>
                <div class="input-group">
                  <span class="input-group-text">
                    <i class="bi bi-envelope" id="iconPreview"></i>
                  </span>
                  <input type="text" class="form-control" id="icon_class" name="icon_class" 
                         placeholder="e.g., bi-people" value="bi-envelope">
                  <button class="btn btn-outline-secondary" type="button" id="toggleIconSuggestions">
                    <i class="bi bi-list"></i>
                  </button>
                </div>
                <div id="iconSuggestions" class="mt-1 p-2">
                  <?php foreach ($bootstrapIcons as $icon): ?>
                    <div class="icon-option" data-icon="<?= $icon ?>">
                      <i class="<?= $icon ?> icon-preview"></i> <?= $icon ?>
                    </div>
                  <?php endforeach; ?>
                </div>
                <div class="form-text">Bootstrap Icon class (default: bi-envelope). <a href="https://icons.getbootstrap.com/" target="_blank">Browse icons</a></div>
              </div>

              <div class="mb-3">
                <label for="acted_by" class="form-label">Action Performed By <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="acted_by" name="acted_by" 
                       placeholder="Enter your name or ID" required>
              </div>

              <div class="d-grid">
                <button type="submit" class="btn btn-success">
                  <i class="bi bi-plus-circle"></i> Create Forwarder
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const iconInput = document.getElementById('icon_class');
      const iconPreview = document.getElementById('iconPreview');
      const iconSuggestions = document.getElementById('iconSuggestions');
      const toggleButton = document.getElementById('toggleIconSuggestions');
      
      // Update icon preview when input changes
      iconInput.addEventListener('input', function() {
        iconPreview.className = 'bi ' + this.value;
      });
      
      // Toggle icon suggestions
      toggleButton.addEventListener('click', function() {
        iconSuggestions.style.display = iconSuggestions.style.display === 'none' ? 'block' : 'none';
      });
      
      // Select icon from suggestions
      const iconOptions = document.querySelectorAll('.icon-option');
      iconOptions.forEach(option => {
        option.addEventListener('click', function() {
          const iconClass = this.getAttribute('data-icon');
          iconInput.value = iconClass;
          iconPreview.className = 'bi ' + iconClass;
          iconSuggestions.style.display = 'none';
        });
      });
      
      // Hide suggestions when clicking outside
      document.addEventListener('click', function(e) {
        if (!iconSuggestions.contains(e.target) && e.target !== toggleButton && e.target !== iconInput) {
          iconSuggestions.style.display = 'none';
        }
      });
      
      // Form validation
      document.getElementById('createForwarderForm').addEventListener('submit', function(e) {
        const forwarderName = document.getElementById('forwarder_name').value;
        if (!/^[a-zA-Z0-9._-]+$/.test(forwarderName)) {
          e.preventDefault();
          alert('Forwarder name can only contain letters, numbers, dots, hyphens, and underscores.');
        }
      });
    });
  </script>
</body>
</html>