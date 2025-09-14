<?php
    session_start();
    require_once "../../database.php";

    if (!isset($_GET['id']) || empty($_GET['id'])) {
        echo "Invalid email ID.";
        exit;
    }

    $id = intval($_GET['id']);
    $sql = "SELECT * FROM staff_emails WHERE id = :id AND (deleted_by IS NULL OR deleted_by = '')";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['id' => $id]);
    $email = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$email) {
        echo "Email not found or has been deleted.";
        exit;
    }
?>

<!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>G2R | Email Details</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
            <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&display=swap" rel="stylesheet">
            <link href="sstyle.css" rel="stylesheet">
        </head>
        <body>

        <div class="details-card">
            <div class="details-title">📧 Email Details</div>

            <div class="detail-item"><i class="bi bi-person-badge"></i><strong>Staff ID:</strong> <?= htmlspecialchars($email['staff_id']) ?></div>
            <div class="detail-item"><i class="bi bi-person"></i><strong>Name:</strong> <?= htmlspecialchars($email['name']) ?></div>
            <div class="detail-item"><i class="bi bi-envelope"></i><strong>Email:</strong> <?= htmlspecialchars($email['email']) ?></div>
            <div class="detail-item"><i class="bi bi-check-circle"></i><strong>Status:</strong> <?= ucfirst(htmlspecialchars($email['status'])) ?></div>
            <div class="detail-item"><i class="bi bi-diagram-3"></i><strong>Department:</strong> <?= htmlspecialchars($email['department'] ?? 'N/A') ?></div>
            <div class="detail-item"><i class="bi bi-geo-alt"></i><strong>Region:</strong> <?= htmlspecialchars($email['region'] ?? 'N/A') ?></div>

            <?php if (!empty($email['created_at']) && $email['created_at'] !== '0000-00-00 00:00:00'): ?>
                <div class="detail-item"><i class="bi bi-calendar-check"></i><strong>Created At:</strong> <?= date('d M Y, h:i A', strtotime($email['created_at'])) ?></div>
            <?php endif; ?>

            <div class="detail-item"><i class="bi bi-person-lines-fill"></i><strong>Created By:</strong> <?= !empty($email['created_by']) ? htmlspecialchars($email['created_by']) : 'N/A' ?></div>

            <div class="text-center mt-4">
                <div class="d-grid d-md-inline mb-2 mb-md-0 me-md-2">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-4 py-2" onclick="history.back();">
                        <i class="bi bi-arrow-left"></i> Back
                    </button>
                </div>
                <div class="d-grid d-md-inline">
                    <a href="staff.php" class="btn btn-primary btn-sm px-4 py-2">
                        <i class="bi bi-house-door-fill"></i> Home
                    </a>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        </body>
    </html>