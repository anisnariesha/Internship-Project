<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>G2R | Home</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Google Font: Sora -->
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&display=swap" rel="stylesheet">
  <style>
    html, body {
      height: 100%;
      margin: 0;
      font-family: Sora, sans-serif;
    }

    body {
      background-image: url(../g2rbg.jpg);
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .dashboard {
      background: rgba(255, 255, 255, 0.95);
      padding: 40px 50px;
      border-radius: 16px;
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
      text-align: center;
      max-width: 900px;
      width: 100%;
    }

    .tile {
      background: #fff;
      border-radius: 12px;
      padding: 40px 25px;
      margin: 20px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
      text-decoration: none;
      color: #333;
      display: inline-block;
      width: 240px;
      height: 240px;
      transition: transform 0.2s;
      text-align: center;
    }

    .tile:hover {
      transform: scale(1.05);
    }

    .tile i {
      font-size: 64px;
      color: #007bff;
      margin-bottom: 20px;
    }

    .tile-label {
      font-size: 20px;
      font-weight: 600;
    }

    @media (max-width: 768px) {
      .tile {
        width: 90%;
        height: auto;
        padding: 30px 20px;
      }
      .tile i {
        font-size: 48px;
      }
    }

    .border-staff,
    .border-forwarders {
      border: 4px solid #ffffff;
    }
  </style>
</head>
<body>

  <div class="dashboard">
    <!-- Header row with Back button and title -->
    <div class="row align-items-center mb-4">
      <div class="col-auto">
        <a href="../index.php" class="btn btn-secondary">
          <i class="bi bi-arrow-left"></i> Back
        </a>
      </div>
      <div class="col text-center">
        <h2 class="mb-0">G2R Email Repository System</h2>
      </div>
      <div class="col-auto d-none d-md-block"><!-- Spacer to balance layout --></div>
    </div>

    <!-- Cards -->
    <div class="d-flex justify-content-center flex-wrap">
      <a href="Staff/staff.php" class="tile border-staff">
        <i class="bi bi-person"></i>
        <div class="tile-label">Staff</div>
      </a>
      <a href="Forwarders/forwarders.php" class="tile border-forwarders">
        <i class="bi bi-people"></i>
        <div class="tile-label">Forwarders</div>
      </a>
    </div>
  </div>

</body>
</html>