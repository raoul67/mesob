<?php
$pageTitle = 'Asset Details';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

$id = intval($_GET['id'] ?? 0);

// Get asset data
$stmt = $db->prepare("SELECT a.*, e.full_name as assigned_to, e.employee_code 
                     FROM assets a 
                     LEFT JOIN employees e ON a.assigned_employee_id = e.id 
                     WHERE a.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    setFlashMessage('danger', 'Asset not found.');
    header('Location: index.php');
    exit();
}

$asset = $result->fetch_assoc();
?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Asset Details</h1>
        <div>
            <a href="edit.php?id=<?php echo $asset['id']; ?>" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="index.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-pc"></i> Asset Information
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 100px; height: 100px; font-size: 40px;">
                            <i class="bi bi-<?php echo $asset['asset_type'] === 'Computer' ? 'laptop' : ($asset['asset_type'] === 'Printer' ? 'printer' : 'router'); ?>"></i>
                        </div>
                    </div>
                    
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Asset Code:</strong></td>
                            <td><?php echo htmlspecialchars($asset['asset_code']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Asset Name:</strong></td>
                            <td><?php echo htmlspecialchars($asset['asset_name']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Type:</strong></td>
                            <td><?php echo $asset['asset_type']; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Serial Number:</strong></td>
                            <td><?php echo htmlspecialchars($asset['serial_number'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Assigned To:</strong></td>
                            <td>
                                <?php if ($asset['assigned_to']): ?>
                                    <?php echo htmlspecialchars($asset['assigned_to']); ?> 
                                    (<?php echo htmlspecialchars($asset['employee_code']); ?>)
                                <?php else: ?>
                                    <span class="text-muted">Not Assigned</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Purchase Date:</strong></td>
                            <td><?php echo $asset['purchase_date'] ? formatDate($asset['purchase_date']) : 'N/A'; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td>
                                <span class="badge badge-<?php echo strtolower($asset['status']); ?>">
                                    <?php echo $asset['status']; ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Added:</strong></td>
                            <td><?php echo formatDateTime($asset['created_at']); ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-info-circle"></i> Additional Information
                </div>
                <div class="card-body">
                    <h5>Asset Assignment</h5>
                    <?php if ($asset['assigned_to']): ?>
                        <p>This asset is currently assigned to <strong><?php echo htmlspecialchars($asset['assigned_to']); ?></strong> (<?php echo htmlspecialchars($asset['employee_code']); ?>).</p>
                        <a href="index.php?unassign=<?php echo $asset['id']; ?>" class="btn btn-warning">
                            <i class="bi bi-x-circle"></i> Unassign Asset
                        </a>
                    <?php else: ?>
                        <p>This asset is not currently assigned to any employee.</p>
                        <a href="assign.php?id=<?php echo $asset['id']; ?>" class="btn btn-primary">
                            <i class="bi bi-person-plus"></i> Assign to Employee
                        </a>
                    <?php endif; ?>
                    
                    <hr>
                    
                    <h5>Asset Status</h5>
                    <p>Current status: <strong><?php echo $asset['status']; ?></strong></p>
                    <?php if ($asset['status'] === 'Maintenance'): ?>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle"></i> This asset is currently under maintenance.
                        </div>
                    <?php elseif ($asset['status'] === 'Retired'): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-x-circle"></i> This asset has been retired and is no longer in use.
                        </div>
                    <?php else: ?>
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle"></i> This asset is active and in use.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
