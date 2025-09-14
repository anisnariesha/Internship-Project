<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>ERS | Company List</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&display=swap" rel="stylesheet">
  <style>
    html, body {
      height: 100%;
      margin: 0;
      font-family: Sora, sans-serif;
    }

    body {
      background-image: url('main.jpg');
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .dashboard {
      background: rgba(255, 255, 255, 0.95);
      padding: 60px 80px;
      border-radius: 16px;
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
      text-align: center;
      max-width: 900px;
      width: 100%;
      font: 'Sora', sans-serif;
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
      transition: transform 0.2s;
    }

    .tile:hover {
      transform: scale(1.05);
    }

    .tile img {
      width: 180px;
      height: 180px;
      object-fit: contain;
      margin-bottom: 15px;
    }

    .tile-label {
      font-size: 18px;
      font-weight: 600;
    }

    @media (max-width: 768px) {
      .tile {
        width: 90%;
      }
      .tile img {
        width: 150px;
        height: 150px;
      }
    }

    .border-inertia {
      border: 4px solid #e34f01; /* Green for InertiaWave */
    }

    .border-g2r {
      border: 4px solid #007bff; /* Blue for G2R */
    }

    .border-inertia:hover {
      box-shadow: 0 0 10px #e34f01;
    }

    .border-g2r:hover {
      box-shadow: 0 0 10px #007bff;
    }

  </style>
</head>
<body>
    <nav class="position-absolute top-0 end-0 m-3">
    <a href="login.php" class="btn btn-outline-danger" onclick="logout(event)">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
    </nav>
    
  <div class="dashboard">
    <h2 class="mb-5">Choose Company</h2>
    <div class="d-flex justify-content-center flex-wrap">
      <a href="IW/home.php" class="tile border-inertia">
        <img src="IW.png" alt="InertiaWave">
        <div class="tile-label">InertiaWave</div>
      </a>
      <a href="G2R/home.php" class="tile border-g2r">
        <img src="G2R.png" alt="G2R">
        <div class="tile-label">G2R</div>
      </a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>