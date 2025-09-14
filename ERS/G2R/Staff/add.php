<?php
    session_start();
    include '../../database.php';

    $successMessage = "";
    $errorMessage = "";
    $staff_id = $name = $email = $status = $created_by = $department = $region = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $staff_id = $_POST['staff_id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $status = $_POST['status'];
        $created_by = $_POST['created_by'];
        $department = $_POST['department'];
        $region = $_POST['region'];

        $stmt = $conn->prepare("INSERT INTO staff_emails (staff_id, name, email, status, created_by, department, region) 
                                VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$staff_id, $name, $email, $status, $created_by, $department, $region])) {
            $successMessage = "Email added successfully!";
            $staff_id = $name = $email = $status = $created_by = $department = $region = "";
        } else {
            $errorMessage = "Failed to add email.";
        }
    }
?>

<!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>G2R | Add Email</title>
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
                <div class="container mt-2">
                    <h2 class="text-left">Add New Staff Email</h2>
                    <!-- Draws a horizontal line -->
                    <hr class="mb-2">
                </div>
            </nav>             

            <div class="container-fluid">
                <div class="form-container">
                    <div class="text-center">
                        <div class="form-subtitle">Fill in the information below to register a new staff email record.</div>
                    </div>

                    <?php if ($successMessage): ?>
                        <div class="alert alert-success">
                            <?= $successMessage ?>
                        </div>
                    <?php elseif ($errorMessage): ?>
                        <div class="alert alert-danger">
                            <?= $errorMessage ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="row g-3">
                            <!-- All input fields -->
                            <div class="col-md-6">
                                <label class="form-label">Staff ID</label>
                                <input type="text" name="staff_id" class="form-control" placeholder="e.g. G2R2025XXX" value="<?= htmlspecialchars($staff_id) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" placeholder="e.g. ALI BIN ABU" value="<?= htmlspecialchars($name) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="e.g. user@g2r.com.my" value="<?= htmlspecialchars($email) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Created By</label>
                                <input type="text" name="created_by" class="form-control" placeholder="Admin Name" value="<?= htmlspecialchars($created_by) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="" disabled selected>Select Status</option>
                                    <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Department</label>
                                <select name="department" class="form-select" required>
                                    <option value="" disabled selected>Select Department</option>
                                    <option value="HR" <?= $department === 'HR' ? 'selected' : '' ?>>HR</option>
                                    <option value="ITSI" <?= $department === 'ITSI' ? 'selected' : '' ?>>ITSI</option>
                                    <option value="FN" <?= $department === 'FN' ? 'selected' : '' ?>>FN</option>
                                    <option value="CEOFF" <?= $department === 'CEOFF' ? 'selected' : '' ?>>CEOFF</option>
                                    <option value="TECH-CME" <?= $department === 'CME' ? 'selected' : '' ?>>TECH-CME</option>
                                    <option value="TECH-IBC" <?= $department === 'IBC' ? 'selected' : '' ?>>TECH-IBC</option>
                                    <option value="TECH-PMO" <?= $department === 'PMO' ? 'selected' : '' ?>>TECH-PMO</option>
                                    <option value="Safety" <?= $department === 'Safety' ? 'selected' : '' ?>>Security</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Region</label>
                                <select name="region" class="form-select" required>
                                    <option value="" disabled selected>Select Region</option>
                                    <option value="CENTRAL" <?= $region === 'CENTRAL' ? 'selected' : '' ?>>CENTRAL</option>
                                    <option value="HQ" <?= $region === 'HQ' ? 'selected' : '' ?>>HQ</option>
                                    <option value="SOUTHERN" <?= $region === 'SOUTHERN' ? 'selected' : '' ?>>SOUTHERN</option>
                                    <option value="EASTERN" <?= $region === 'EASTERN' ? 'selected' : '' ?>>EASTERN</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Button -->
                        <div class="text-center mt-4">
                            <div class="d-grid d-md-inline mb-2 mb-md-0 me-md-2">
                                <button type="button" class="btn btn-outline-secondary btn-sm px-4 py-2 rounded-2" onclick="history.back();">
                                    <i class="bi bi-arrow-left"></i> Back
                                </button>
                            </div>
                            <div class="d-grid d-md-inline mb-2 mb-md-0 me-md-2">
                                <a href="staff.php" class="btn btn-danger btn-sm px-4 py-2 rounded-2">
                                    <i class="bi bi-x-circle"></i> Cancel
                                </a>
                            </div>
                            <div class="d-grid d-md-inline">
                                <button type="submit" class="btn btn-primary btn-sm px-4 py-2 rounded-2">
                                    <i class="bi bi-play-circle-fill"></i> Submit
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </body>
    </html>