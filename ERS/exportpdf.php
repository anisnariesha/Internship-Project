<?php
require_once 'vendor/autoload.inc.php';
require_once 'database.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);

// Fetch data
$sql = "SELECT * FROM staff_emails";
$result = $conn->query($sql);

ob_start();
?>
<style>
    table { width: 100%; border-collapse: collapse; font-size: 12px; }
    th, td { border: 1px solid #000; padding: 5px; text-align: left; }
    th { background-color: #e2f0d9; }
</style>
<h2>Staff Email List</h2>
<table>
    <thead>
        <tr>
            <th>Staff ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Status</th>
            <th>Created At</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= htmlspecialchars($row['staff_id']) ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars(ucfirst($row['status'])) ?></td>
                <td><?= htmlspecialchars(date('Y-m-d H:i:s', strtotime($row['created_at']))) ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php
$html = ob_get_clean();

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("staff_email_list.pdf", ["Attachment" => false]);
exit;