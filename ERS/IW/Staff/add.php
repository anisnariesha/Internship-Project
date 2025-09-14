<?php
    session_start();
    include '../../IWdatabase.php';

    $successMessage = "";
    $errorMessage = "";
    $email = $created_by = "";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $email = $_POST['email'];
        $created_by = $_POST['created_by'];

        $stmt = $conn->prepare("INSERT INTO staff_emails (email, created_by) 
                                VALUES (?, ?)");
        if ($stmt->execute([$email, $created_by])) {
            $successMessage = "Email added successfully!";
            $email = $created_by = "";
        } else {
            $errorMessage = "Failed to add email.";
        }
    }
?>

<!DOCTYPE html>
    <html lang="en">
        <head>
            <meta charset="UTF-8">
            <title>IW | Add Email</title>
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
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="e.g. user@inerwave.com.my" value="<?= htmlspecialchars($email) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Created By</label>
                                <input type="text" name="created_by" class="form-control" placeholder="Admin Name" value="<?= htmlspecialchars($created_by) ?>" required>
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