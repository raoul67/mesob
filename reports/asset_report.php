<?php
$pageTitle = 'Asset Report';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

// Get all assets with assigned employee info
$stmt = $db->prepare("SELECT a.*, e.full_name as assigned_to, e.employee_code 
                     FROM assets a 
                     LEFT JOIN employees e ON a.assigned_employee_id = e.id 
                     ORDER BY a.asset_type, a.asset_name");
$stmt->execute();
$assets = $stmt->get_result();

// Handle CSV export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="asset_report_' . date('Y-m-d') . '.csv"');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Asset Code', 'Asset Name', 'Type', 'Serial Number', 'Assigned To', 'Purchase Date', 'Status', 'Created At']);
    
    while ($asset = $assets->fetch_assoc()) {
        fputcsv($output, [
            $asset['asset_code'],
            $asset['asset_name'],
            $asset['asset_type'],
            $asset['serial_number'],
            $asset['assigned_to'] ?? 'Not Assigned',
            $asset['purchase_date'],
            $asset['status'],
            $asset['created_at']
        ]);
    }
    
    fclose($output);
    exit();
}
?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h1 class="h3 mb-0">IT Asset Inventory Report</h1>
        <div>
            <button onclick="window.print()" class="btn btn-secondary">
                <i class="bi bi-printer"></i> Print
            </button>
            <a href="asset_report.php?export=csv" class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i> Export CSV
            </a>
            <a href="index.php" class="btn btn-primary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <i class="bi bi-pc"></i> Asset Inventory Report
            <span class="float-end text-muted">Generated: <?php echo date('Y-m-d H:i:s'); ?></span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Asset Code</th>
                            <th>Asset Name</th>
                            <th>Type</th>
                            <th>Serial Number</th>
                            <th>Assigned To</th>
                            <th>Purchase Date</th>
                            <th>Status</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($assets->num_rows > 0): ?>
                            <?php while ($asset = $assets->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($asset['asset_code']); ?></td>
                                    <td><?php echo htmlspecialchars($asset['asset_name']); ?></td>
                                    <td><?php echo $asset['asset_type']; ?></td>
                                    <td><?php echo htmlspecialchars($asset['serial_number'] ?? 'N/A'); ?></td>
                                    <td>
                                        <?php if ($asset['assigned_to']): ?>
                                            <?php echo htmlspecialchars($asset['assigned_to']); ?> 
                                            (<?php echo htmlspecialchars($asset['employee_code']); ?>)
                                        <?php else: ?>
                                            <span class="text-muted">Not Assigned</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $asset['purchase_date'] ? formatDate($asset['purchase_date']) : 'N/A'; ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo strtolower($asset['status']); ?>">
                                            <?php echo $asset['status']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo formatDateTime($asset['created_at']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">No assets found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            <strong>Total Assets:</strong> <?php echo $assets->num_rows; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
