<?php
    session_start();
    include '../../database.php';

    $searchResults = [];
    $deletedEmails = [];
    $message = $_SESSION['message'] ?? '';
    unset($_SESSION['message']);

    // Handle search
    $deletedMatchCount = 0;

    if (!empty($_GET['search'])) {
        $keyword = '%' . $_GET['search'] . '%';

        // Get active results
        $stmt = $conn->prepare("SELECT * FROM staff_emails WHERE (deleted_by IS NULL OR deleted_by = '') AND (staff_id LIKE ? OR name LIKE ?) ORDER BY id ASC");
        $stmt->execute([$keyword, $keyword]);
        $searchResults = $stmt->fetchAll();

        // If no active results, check if it was deleted
        if (count($searchResults) === 0) {
            $stmt = $conn->prepare("SELECT COUNT(*) FROM staff_emails WHERE deleted_by IS NOT NULL AND deleted_by != '' AND (staff_id LIKE ? OR name LIKE ?)");
            $stmt->execute([$keyword, $keyword]);
            $deletedMatchCount = $stmt->fetchColumn();
        }
    }

    // Handle delete
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email_id'], $_POST['deleted_by'])) {
        $email_id = $_POST['email_id'];
        $deleted_by = trim($_POST['deleted_by']) ?: 'Unknown';

        if (!empty($_POST['deleted_at'])) {
            $customDeletedAt = $_POST['deleted_at'];
            $datetime = date('Y-m-d H:i:s', strtotime($customDeletedAt));
            $stmt = $conn->prepare("UPDATE staff_emails SET deleted_by = ?, deleted_at = ?, status = 'Inactive' WHERE id = ?");
            $stmt->execute([$deleted_by, $datetime, $email_id]);
        } else {
            $stmt = $conn->prepare("UPDATE staff_emails SET deleted_by = ?, deleted_at = NOW(), status = 'Inactive' WHERE id = ?");
            $stmt->execute([$deleted_by, $email_id]);
        }

        $_SESSION['message'] = "Email record marked as deleted.";
        header("Location: remove.php");
        exit;
    }

    // Handle undo delete
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['undo_id'])) {
        $undo_id = $_POST['undo_id'];
        $stmt = $conn->prepare("UPDATE staff_emails SET deleted_by = NULL, deleted_at = NULL, status = 'Active' WHERE id = ?");
        $stmt->execute([$undo_id]);

        $_SESSION['message'] = "Email record has been restored.";
        header("Location: remove.php");
        exit;
    }

    // Pagination setup for deleted emails
    $deletedLimit = 5;
    $deletedPage = isset($_GET['deleted_page']) ? max(1, intval($_GET['deleted_page'])) : 1;
    $deletedOffset = ($deletedPage - 1) * $deletedLimit;

    // Count total deleted emails
    $totalDeletedStmt = $conn->query("SELECT COUNT(*) FROM staff_emails WHERE deleted_by IS NOT NULL AND deleted_by != ''");
    $totalDeleted = $totalDeletedStmt->fetchColumn();
    $totalDeletedPages = ceil($totalDeleted / $deletedLimit);

    // Get paginated and sorted deleted emails
    $deletedStmt = $conn->prepare("SELECT * FROM staff_emails WHERE deleted_by IS NOT NULL AND deleted_by != '' ORDER BY deleted_at DESC, deleted_at ASC LIMIT ? OFFSET ?");
    $deletedStmt->bindParam(1, $deletedLimit, PDO::PARAM_INT);
    $deletedStmt->bindParam(2, $deletedOffset, PDO::PARAM_INT);
    $deletedStmt->execute();
    $deletedEmails = $deletedStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title>G2R | Deleted Email</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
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
                <h2 class="text-left">Deleted Email</h2>
                <hr class="mb-2">
            </div>
            <div class="col-md-6 text-end">
                <button onclick="window.print();" class="btn btn-outline-primary btn-sm me-2">Print</button>
                <a href="exportexcel.php?search=<?= urlencode($_GET['search'] ?? '') ?>&page=remove"
                    class="btn btn-outline-success btn-sm">Download Excel</a>
            </div>
        </nav>

        <!-- Search bar placed below header -->
        <div class="container mt-3">
            <div class="row g-2 align-items-end">
                <div class="col-md-6">
                <form method="GET" class="d-flex align-items-center position-relative" id="searchForm">
                    <div class="position-relative w-100">
                    <input type="text" name="search" id="searchInput" class="form-control pe-5"
                            placeholder="Search by Staff ID or Name"
                            value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">

                    <?php if (!empty($_GET['search'])): ?>
                        <button type="button" id="clearSearch"
                                class="btn btn-sm btn-light position-absolute top-50 end-0 translate-middle-y me-2 border-0">
                        &times;
                        </button>
                    <?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn-primary ms-2">Search</button>
                </form>
                </div>
            </div>
        </div>


        <div class="container mt-3">
            <?php if (!empty($message)): ?>
                <div class="alert alert-success"><?= $message ?></div>
            <?php endif; ?>

            <!-- ACTIVE EMAIL SEARCH TABLE -->
            <?php if (!empty($searchResults)): ?>
                <div class="mb-3">
                    <label for="deleted_by" class="form-label">Enter Your Name (Who is deleting):</label>
                    <input type="text" id="deleted_by" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="deleted_at" class="form-label">Optional: Enter Deletion Date & Time (with seconds)</label>
                    <input type="datetime-local" id="deleted_at" class="form-control" step="1">
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-secondary">
                            <tr>
                                <th>Staff ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($searchResults as $email): ?>
                                <tr>
                                    <td><?= htmlspecialchars($email['staff_id']) ?></td>
                                    <td><?= htmlspecialchars($email['name']) ?></td>
                                    <td><?= htmlspecialchars($email['email']) ?></td>
                                    <td><?= htmlspecialchars($email['status']) ?></td>
                                    <td>
                                        <form method="POST" onsubmit="return confirmRowDeletion(this);">
                                            <input type="hidden" name="email_id" value="<?= $email['id'] ?>">
                                            <input type="hidden" name="deleted_by" class="deleted_by_hidden">
                                            <input type="hidden" name="deleted_at" class="deleted_at_hidden">
                                            <button type="submit" class="btn btn-danger btn-sm rounded">Soft Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php elseif (isset($_GET['search'])): ?>
                <?php if ($deletedMatchCount > 0): ?>
                    <div class="alert alert-danger">Email found but already deleted.</div>
                <?php else: ?>
                    <div class="alert alert-warning">No email found matching your search.</div>
                <?php endif; ?>
            <?php elseif (empty($message)): ?>
                <div class="alert alert-info">Please enter a search term to begin.</div>
            <?php endif; ?>

            <!-- DELETED EMAILS TABLE -->
            <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-secondary">
                        <tr>
                            <th>Staff ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Deleted By</th>
                            <th>Deleted At / Undo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($deletedEmails as $del): ?>
                            <tr>
                                <td><?= htmlspecialchars($del['staff_id']) ?></td>
                                <td><?= htmlspecialchars($del['name']) ?></td>
                                <td><?= htmlspecialchars($del['email']) ?></td>
                                <td><?= htmlspecialchars($del['status']) ?></td>
                                <td><?= htmlspecialchars($del['deleted_by']) ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span><?= htmlspecialchars($del['deleted_at']) ?></span>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="undo_id" value="<?= $del['id'] ?>">
                                            <button type="submit" class="btn btn-warning btn-sm rounded" onclick="return confirm('Restore this email?')">Undo</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($totalDeletedPages > 1): ?>
                <nav class="d-flex justify-content-center mt-3">
                    <ul class="pagination">
                        <?php if ($deletedPage > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['deleted_page' => $deletedPage - 1])) ?>">&laquo; Prev</a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalDeletedPages; $i++): ?>
                            <li class="page-item <?= $i === $deletedPage ? 'active' : '' ?>">
                                <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['deleted_page' => $i])) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($deletedPage < $totalDeletedPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['deleted_page' => $deletedPage + 1])) ?>">Next &raquo;</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>

            <!-- Back & Cancel Buttons -->
            <div class="text-center mt-4">
                <div class="d-grid d-md-inline mb-2 mb-md-0 me-md-2">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-4 py-2" onclick="history.back();">
                        <i class="bi bi-arrow-left"></i> Back
                    </button>
                </div>
                <div class="d-grid d-md-inline">
                    <a href="staff.php" class="btn btn-danger btn-sm px-4 py-2">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </div>
        </div>

        <!-- JS -->
        <script>
            function confirmRowDeletion(form) {
                const deletedByInput = document.getElementById('deleted_by');
                const deletedAtInput = document.getElementById('deleted_at');

                const deletedBy = deletedByInput.value.trim();
                const deletedAt = deletedAtInput.value;

                if (!deletedBy) {
                    alert("Please enter the name of the person performing the delete.");
                    return false;
                }

                form.querySelector('.deleted_by_hidden').value = deletedBy;
                form.querySelector('.deleted_at_hidden').value = deletedAt;

                return confirm(`Are you sure you want to delete this email?\nThis will be logged as deleted by: ${deletedBy}` + (deletedAt ? `\nAt: ${deletedAt}` : ''));
            }

            document.getElementById('clearSearch')?.addEventListener('click', function () {
                const input = document.getElementById('searchInput');
                input.value = '';
                window.location.href = 'remove.php';
            });
        </script>
    </body>
</html>