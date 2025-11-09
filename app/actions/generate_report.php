<?php
// Load our application's core file
require_once __DIR__ . '/../core/init.php';

// FIX #1: Use a more reliable path to load the Dompdf library
require_once __DIR__ . '/../lib/dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Get the week and year from the URL
$selectedWeek = (int)($_GET['week'] ?? date('W'));
$selectedYear = (int)($_GET['year'] ?? date('Y'));
$params = [$selectedWeek, $selectedYear];

// Fetch detailed payment data for the selected week
$stmt = $pdo->prepare("
    SELECT 
        m.id,
        m.name,
        COALESCE(p.amount, m.contribution_amount) as total_due,
        COALESCE(p.amount_paid, 0) as amount_paid,
        COALESCE(p.status, 'Pending') as status,
        p.notes
    FROM members m
    LEFT JOIN payments p ON m.id = p.member_id 
        AND p.payment_week = ? 
        AND p.payment_year = ?
    WHERE m.status = 'Active'
    ORDER BY m.name ASC
");
$stmt->execute($params);
$paymentList = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate summary stats
$reportStats = [
    'total_due' => 0,
    'total_collected' => 0
];

foreach ($paymentList as $row) {
    $reportStats['total_due'] += $row['total_due'];
    $reportStats['total_collected'] += $row['amount_paid'];
}

// --- Generate the HTML content for the PDF ---
$html = "
<!DOCTYPE html>
<html>
<head>
<meta http-equiv='Content-Type' content='text/html; charset=utf-8'/>
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; line-height: 1.6; }
    .summary { margin: 20px 0; }
    .summary p { margin: 5px 0; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    .text-right { text-align: right; }
    .text-center { text-align: center; }
</style>
</head>
<body>
    <div style='display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;'>
        <h2 style='margin: 0;'>PayCircle Report - Week: {$selectedWeek}, Year: {$selectedYear}</h2>
        <div style='display: flex; gap: 20px;'>
            <div style='text-align: right;'>
                <div>Total to be Collected</div>
                <div style='font-weight: bold;'>" . formatCurrency($reportStats['total_due']) . "</div>
            </div>
            <div style='text-align: right;'>
                <div>Total Collected</div>
                <div style='font-weight: bold;'>" . formatCurrency($reportStats['total_collected']) . "</div>
            </div>
            <div style='text-align: right;'>
                <div>Pending Amount</div>
                <div style='font-weight: bold;'>" . formatCurrency($reportStats['total_due'] - $reportStats['total_collected']) . "</div>
            </div>
        </div>
    </div>
    
    <table>
        <tr>
            <th>Member Name</th>
            <th class='text-right'>Paid</th>
            <th class='text-right'>Due</th>
            <th class='text-center'>Status</th>
        </tr>";

if (count($paymentList) > 0) {
    foreach ($paymentList as $payment) {
        $statusClass = strtolower($payment['status']);
        $formattedPaid = formatCurrency($payment['amount_paid']);
        $formattedDue = formatCurrency($payment['total_due']);
        $statusText = $payment['status'];
        
        $html .= "
            <tr>
                <td>" . htmlspecialchars($payment['name']) . "</td>
                <td class='text-right'>{$formattedPaid}</td>
                <td class='text-right'>{$formattedDue}</td>
                <td class='text-center'>{$statusText}</td>
            </tr>";
    }
} else {
    $html .= "<tr><td colspan='4' style='text-align:center; padding: 15px;'>No payment data found for this period.</td></tr>";
}

$html .= "
        </tbody>
    </table>
</body>
</html>
";

// --- Create the PDF ---
$options = new Options();
$options->set('defaultFont', 'DejaVu Sans');
$options->set('isHtml5ParserEnabled', true);
$dompdf = new Dompdf($options);

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');

// FIX #2: Corrected the typo from $dompopdf to $dompdf
$dompdf->render();

$filename = "PayCircle_Report_W{$selectedWeek}_{$selectedYear}.pdf";

// Stream the file to the browser to force a download
$dompdf->stream($filename, ["Attachment" => true]);