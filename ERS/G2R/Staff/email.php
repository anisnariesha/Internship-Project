<?php
    session_start();
    require_once "../../database.php";

    // Pagination settings
    $limit = 10;
    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
    $offset = ($page - 1) * $limit;

    // Search logic
    $search = isset($_POST['search']) ? htmlspecialchars($_POST['search']) : null;

    // Count query
    if ($search) {
        $countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM staff_emails 
            WHERE (deleted_by IS NULL OR deleted_by = '') 
            AND (staff_id LIKE :search OR name LIKE :search OR department LIKE :search)");
        $countStmt->execute(['search' => "%$search%"]);
    } else {
        $countStmt = $conn->query("SELECT COUNT(*) AS total FROM staff_emails WHERE deleted_by IS NULL OR deleted_by = ''");
    }
    $totalEmails = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
    $totalPages = ceil($totalEmails / $limit);

    // Main data query
    if ($search) {
        $sql = "SELECT staff_id, name, email, department, id FROM staff_emails 
                WHERE (deleted_by IS NULL OR deleted_by = '') 
                AND (staff_id LIKE :search OR name LIKE :search OR department LIKE :search)
                ORDER BY staff_id ASC";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['search' => "%$search%"]);
        $result = $stmt;
    } else {
        $sql = "SELECT staff_id, name, email, department, id 
                FROM staff_emails 
                WHERE deleted_by IS NULL OR deleted_by = '' 
                ORDER BY staff_id ASC 
                LIMIT :limit OFFSET :offset";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>G2R | Email List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&display=swap" rel="stylesheet">
    <script>
        function updateClock() {
            const now = new Date();
            const options = {
                weekday: 'long', year: 'numeric', month: 'long', day: 'numeric',
                hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true
            };
            document.getElementById('realtime-clock').textContent = now.toLocaleString('en-US', options);
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>
    <link href="sstyle.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="offcanvas offcanvas-start text-bg-primary" tabindex="-1" id="sidebarMenu">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Menu</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
    </div>

    <main class="container" style="margin-top: 80px;">
        <h2 class="text-center my-4">Staff Email List</h2>

        <div class="row justify-content-center mb-4">
            <div class="col-md-6 col-lg-4">
                <!-- Search Form -->
                <form method="POST" class="d-flex align-items-center justify-content-between position-relative">
                    <div class="input-group">
                        <input type="text" name="search" id="searchInput" class="form-control" placeholder="Enter Staff ID, Name, or Department" value="<?= htmlspecialchars($search) ?>">
                        <?php if (!empty($search)): ?>
                            <button type="button" id="clearSearch" class="btn btn-outline-secondary">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        <?php endif; ?>
                        <button type="submit" class="btn btn-primary">Search</button>
                    </div>
                </form>
            </div>
            <div class="col-md-4 d-flex align-items-center justify-content-center">
                <div class="w-100">
                    <!-- Total -->
                    <div class="alert alert-primary mb-2 text-center">
                        Total Emails: <strong><?= $totalEmails ?></strong>
                    </div>
                    <!-- Clock -->
                    <div class="text-center text-muted" style="font-size: 0.8rem;">
                        <span id="realtime-clock"></span>
                    </div>
                    <!-- Download -->
                    <div class="text-center mt-2">
                        <button onclick="window.print();" class="btn btn-outline-primary btn-sm">Print</button>
                        <a href="exportexcel.php?search=<?= urlencode($_GET['search'] ?? '') ?>&page=staff" class="btn btn-outline-success btn-sm">Download Excel</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Email Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Staff ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th class="text-center">Details</th>
                </tr>
            </thead>
            <tbody>
            <?php $serial = (!$search) ? ($page - 1) * $limit + 1 : 1; ?>
            <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?= $serial++ ?></td>
                    <td><?= htmlspecialchars($row['staff_id']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['department']) ?></td>
                    <td class="text-center">
                        <a href="details.php?id=<?= $row['id'] ?>" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-three-dots-vertical"></i>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
            </table>
        </div>

        <?php if (!$search): ?>
        <div class="text-center mt-3">
            <nav>
                <ul class="pagination justify-content-center">
                    <?php if ($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?= $page - 1 ?>">&laquo; Prev</a>
                        </li>
                    <?php endif; ?>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    <?php if ($page < $totalPages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?= $page + 1 ?>">Next &raquo;</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
        <?php endif; ?>

        <div class="text-center mt-4">
            <button onclick="history.back()" class="btn btn-secondary me-2">
                <i class="bi bi-arrow-left"></i> Back
            </button>
            <a href="staff.php" class="btn btn-primary">
                <i class="bi bi-house-door-fill"></i> Home
            </a>
        </div>
    </main>

    <script>
        document.getElementById('clearSearch')?.addEventListener('click', function () {
            const input = document.getElementById('searchInput');
            input.value = '';
            input.form.submit();
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>