<!DOCTYPE html>
  <html lang="en">
    <head>
      <meta charset="UTF-8">
      <title>IW | Control Panel</title>
      <!-- Bootstrap CSS -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
      <!-- Bootstrap Icons -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
      <!-- Google font: Sora -->
      <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&display=swap" rel="stylesheet">
      <link rel='stylesheet' href='sstyle.css'>
    </head>
    <body>
        <nav class="d-flex justify-content-between align-items-center p-3 bg-light shadow-sm">
          <!-- Left: Back button -->
          <a href="../home.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
          </a>
        </nav>

      <div class="container dashboard">
        <h2 class="text-center mb-5">
          IW Email Repository System
        </h2>
        <div class="section-title">
          List of Forwarders
        </div>
        <div class="row g-4">
            <div class="col-6 col-md-3">
                <a href="email.php" class="tile d-block text-center">
                <i class="bi bi-person fs-2"></i>
                <div class="tile-label">List of Staff Email</div>
                </a>
            </div>
        </div>

        <!-- Manage Email Section -->
        <div class="section-title mt-5">Manage Email</div>
        <div class="row g-4">
            <!-- Create New Email -->
            <div class="col-6 col-md-3">
                <a href="add.php" class="tile d-block text-center">
                <i class="bi bi-plus-square fs-2"></i>
                <div class="tile-label">Add Email</div>
                </a>
            </div>

            <!-- Delete Email -->
            <div class="col-6 col-md-3">
                <a href="remove.php" class="tile d-block text-center">
                <i class="bi bi-trash fs-2"></i>
                <div class="tile-label">Deleted Email</div>
                </a>
            </div>
        </div>
      </div>
      
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
  </html>