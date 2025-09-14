<?php
    session_start();
    require_once "../../database.php";

    // Pagination settings
    $limit = 10;
    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
    $offset = ($page - 1) * $limit;

    // Search logic
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';

    // Handle status change
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email_id'], $_POST['new_status'])) {
        $email_id = $_POST['email_id'];
        $new_status = $_POST['new_status'];

        $stmt = $conn->prepare("UPDATE staff_emails SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $email_id]);

        $_SESSION['flash'] = "Status updated successfully!";
        header("Location: status.php" . ($search ? "?search=" . urlencode($search) : ""));
        exit;
    }

    // Count query
    if ($search) {
        $countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM staff_emails 
            WHERE (deleted_by IS NULL OR deleted_by = '') 
            AND (staff_id LIKE :search OR name LIKE :search OR email LIKE :search)");
        $countStmt->execute(['search' => "%$search%"]);
    } else {
        $countStmt = $conn->query("SELECT COUNT(*) AS total FROM staff_emails WHERE deleted_by IS NULL OR deleted_by = ''");
    }
    $totalEmails = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
    $totalPages = ceil($totalEmails / $limit);

    // Main query
    if ($search) {
        $stmt = $conn->prepare("SELECT id, staff_id, name, email, status 
            FROM staff_emails 
            WHERE (deleted_by IS NULL OR deleted_by = '') 
            AND (staff_id LIKE :search OR name LIKE :search OR email LIKE :search) 
            ORDER BY id ASC 
            LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
    } else {
        $stmt = $conn->prepare("SELECT id, staff_id, name, email, status 
            FROM staff_emails 
            WHERE deleted_by IS NULL OR deleted_by = '' 
            ORDER BY id ASC 
            LIMIT :limit OFFSET :offset");
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    $emails = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>G2R | Email Status</title>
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
                <a href="staff.php" class="btn btn-secondary d-flex align-items-center">
                    <i class="bi bi-arrow-left me-1"></i> Back
                </a>  
                <div class="container mt-2">
                    <h2 class="text-left">Email Status</h2>
                    <hr class="mb-2">
                </div>
            </nav>
            
            <div class="container mt-5">
                <!-- Search Bar -->
                <?php if (isset($_SESSION['flash'])): ?>
                    <div class="alert alert-success text-center">
                        <?= $_SESSION['flash'] ?>
                        <?php unset($_SESSION['flash']); ?>
                    </div>
                <?php endif; ?>

                <!-- Search Form -->
                <form method="GET" class="d-flex justify-content-center mb-3">
                    <input type="text" name="search" class="form-control w-50 me-2" placeholder="Search by Staff ID, Name, or Email" value="<?= htmlspecialchars($search) ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>

                <!-- Table -->
                <table class="table table-bordered table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Staff ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($emails) > 0): ?>
                            <?php foreach ($emails as $email): ?>
                                <tr>
                                    <td class="align-middle"><?= htmlspecialchars($email['id']) ?></td>
                                    <td class="align-middle"><?= htmlspecialchars($email['staff_id']) ?></td>
                                    <td class="align-middle"><?= htmlspecialchars($email['name']) ?></td>
                                    <td class="align-middle"><?= htmlspecialchars($email['email']) ?></td>
                                    <td class="align-middle"><?= ucfirst($email['status']) ?></td>
                                    <td>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="email_id" value="<?= $email['id'] ?>">
                                            <input type="hidden" name="new_status" value="active">
                                            <button type="submit" class="btn btn-success btn-sm">Activate</button>
                                        </form>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="email_id" value="<?= $email['id'] ?>">
                                            <input type="hidden" name="new_status" value="inactive">
                                            <button type="submit" class="btn btn-danger btn-sm">Deactivate</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">No emails found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <nav class="d-flex justify-content-center mt-3">
                        <ul class="pagination">
                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>">&laquo; Prev</a>
                                </li>
                            <?php endif; ?>
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                            <?php if ($page < $totalPages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>">Next &raquo;</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                <?php endif; ?>

                <!-- Navigation Buttons -->
                <div class="text-center mt-4">
                    <a href="remove.php" class="btn btn-secondary me-2">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                    <a href="staff.php" class="btn btn-danger">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </div>

            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        </body>
    </html>