<?php
include 'database.php';

// Get search keyword
$search = $_GET['search'] ?? '';
$keyword = '%' . $search . '%';

// Query based on current page (staff or remove)
$page = $_GET['page'] ?? 'staff';

if ($page === 'remove') {
    // Only active (not deleted)
    $stmt = $conn->prepare("SELECT * FROM staff_emails WHERE (deleted_by IS NULL OR deleted_by = '') AND (staff_id LIKE ? OR name LIKE ?) ORDER BY id DESC");
} else {
    // staff.php (all records, including deleted)
    $stmt = $conn->prepare("SELECT * FROM staff_emails WHERE staff_id LIKE ? OR name LIKE ? ORDER BY id DESC");
}

$stmt->execute([$keyword, $keyword]);
$emails = $stmt->fetchAll();

// Output headers for Excel/CSV
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="exported_emails.xls"');
header('Cache-Control: max-age=0');

// Start output buffer
echo "ID\tStaff ID\tName\tEmail\tStatus\tDeleted By\tDeleted At\n";

foreach ($emails as $email) {
    echo $email['id'] . "\t" .
         $email['staff_id'] . "\t" .
         $email['name'] . "\t" .
         $email['email'] . "\t" .
         $email['status'] . "\t" .
         ($email['deleted_by'] ?? '') . "\t" .
         ($email['deleted_at'] ?? '') . "\n";
}

exit;