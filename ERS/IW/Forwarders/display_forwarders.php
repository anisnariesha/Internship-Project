<?php
session_start();
require_once "../../IWdatabase.php";

// get forwarder name from URL
$type = isset($_GET['type']) ? $_GET['type'] : '';

// Simple error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>IW | Email in Forwarders</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google font: Sora -->
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@100..800&display=swap" rel="stylesheet">
    <link rel='stylesheet' href='fstyle.css'>
</head>
<body>
    <div class="container py-5">
        <h2 class="mb-4 text-center">Forwarders List: 
            <span class="text-primary">
                <?= htmlspecialchars($type) ?>
            </span>
        </h2>

        <?php
        if (!empty($type)) {
            try {
                // First get the forwarder ID from the name
                $stmt = $conn->prepare("SELECT id FROM forwarders WHERE name = ?");
                $stmt->execute([$type]);
                $forwarder = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($forwarder) {
                    $forwarder_id = $forwarder['id'];
                    
                    // Get all staff currently assigned to this forwarder using staff_forwarders table
$stmt = $conn->prepare("
    SELECT sf.email 
    FROM staff_forwarders sf
    LEFT JOIN (
        SELECT email, forwarders_id, MAX(timestamp) as latest_timestamp
        FROM staff_forwarder_logs
        WHERE forwarders_id = ?
        GROUP BY email, forwarders_id
    ) latest ON sf.email = latest.email AND sf.forwarders_id = latest.forwarders_id
    LEFT JOIN staff_forwarder_logs logs 
        ON logs.email = latest.email 
        AND logs.forwarders_id = latest.forwarders_id 
        AND logs.timestamp = latest.latest_timestamp
    WHERE sf.forwarders_id = ?
    AND (logs.action IS NULL OR logs.action = 'add')
    ORDER BY sf.email ASC
");
$stmt->execute([$forwarder_id, $forwarder_id]);
                    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    if (count($result) > 0) {
                        echo '<table class="table table-bordered table-striped">';
                        echo '<thead class="table-dark"><tr><th>#</th><th>Email</th></tr></thead>';
                        echo '<tbody>';
                        $i = 1;
                        foreach ($result as $row) {
                            echo '<tr>';
                            echo '<td>' . $i++ . '</td>';
                            echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                            echo '</tr>';
                        }
                        echo '</tbody></table>';
                    } else {
                        echo '<div class="alert alert-warning text-center">No active staff found for <strong>' . htmlspecialchars($type) . '</strong>.</div>';
                    }
                } else {
                    echo '<div class="alert alert-danger text-center">Forwarder not found.</div>';
                }
            } catch (PDOException $e) {
                echo '<div class="alert alert-danger">Database error: ' . htmlspecialchars($e->getMessage()) . '</div>';
                // For debugging, you can uncomment the next line:
                // echo '<div class="alert alert-info">SQL Query: ' . $stmt->queryString . '</div>';
            }
        } else {
            echo '<div class="alert alert-danger text-center">No forwarder type selected.</div>';
        }
        ?>

        <div class="text-center mt-4">
            <a href="forwarders.php" class="btn btn-secondary">         
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>
</body>
</html>