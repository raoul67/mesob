<?php
$pageTitle = 'Add Asset';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

$error = '';
$success = '';

// Get active employees for assignment
$stmt = $db->prepare("SELECT id, full_name, employee_code FROM employees WHERE status = 'active' ORDER BY full_name");
$stmt->execute();
$employees = $stmt->get_result();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $assetCode = sanitizeInput($_POST['asset_code'] ?? '');
    $assetName = sanitizeInput($_POST['asset_name'] ?? '');
    $assetType = sanitizeInput($_POST['asset_type'] ?? '');
    $serialNumber = sanitizeInput($_POST['serial_number'] ?? '');
    $assignedEmployeeId = !empty($_POST['assigned_employee_id']) ? intval($_POST['assigned_employee_id']) : null;
    $purchaseDate = sanitizeInput($_POST['purchase_date'] ?? '');
    $status = sanitizeInput($_POST['status'] ?? 'Active');
    
    // Validation
    if (empty($assetCode) || empty($assetName) || empty($assetType)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Check if asset code already exists
        $stmt = $db->prepare("SELECT id FROM assets WHERE asset_code = ?");
        $stmt->bind_param("s", $assetCode);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = 'Asset code already exists.';
        } else {
            // Check if serial number already exists
            if (!empty($serialNumber)) {
                $stmt = $db->prepare("SELECT id FROM assets WHERE serial_number = ?");
                $stmt->bind_param("s", $serialNumber);
                $stmt->execute();
                if ($stmt->get_result()->num_rows > 0) {
                    $error = 'Serial number already exists.';
                }
            }
            
            if (empty($error)) {
                // Insert asset
                $stmt = $db->prepare("INSERT INTO assets (asset_code, asset_name, asset_type, serial_number, assigned_employee_id, purchase_date, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssiss", $assetCode, $assetName, $assetType, $serialNumber, $assignedEmployeeId, $purchaseDate, $status);
                
                if ($stmt->execute()) {
                    setFlashMessage('success', 'Asset added successfully.');
                    header('Location: index.php');
                    exit();
                } else {
                    $error = 'Error adding asset: ' . $stmt->error;
                }
            }
        }
    }
}
?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Add Asset</h1>
        <a href="index.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
    </div>
    
    <div class="card">
        <div class="card-header">
            <i class="bi bi-pc"></i> Asset Information
        </div>
        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="asset_code" class="form-label">Asset Code *</label>
                        <input type="text" class="form-control" id="asset_code" name="asset_code" 
                               value="<?php echo htmlspecialchars($_POST['asset_code'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="asset_name" class="form-label">Asset Name *</label>
                        <input type="text" class="form-control" id="asset_name" name="asset_name" 
                               value="<?php echo htmlspecialchars($_POST['asset_name'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="asset_type" class="form-label">Asset Type *</label>
                        <select class="form-select" id="asset_type" name="asset_type" required>
                            <option value="">Select Type</option>
                            <option value="Computer" <?php echo (($_POST['asset_type'] ?? '') === 'Computer') ? 'selected' : ''; ?>>Computer</option>
                            <option value="Printer" <?php echo (($_POST['asset_type'] ?? '') === 'Printer') ? 'selected' : ''; ?>>Printer</option>
                            <option value="Network Device" <?php echo (($_POST['asset_type'] ?? '') === 'Network Device') ? 'selected' : ''; ?>>Network Device</option>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="serial_number" class="form-label">Serial Number</label>
                        <input type="text" class="form-control" id="serial_number" name="serial_number" 
                               value="<?php echo htmlspecialchars($_POST['serial_number'] ?? ''); ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="assigned_employee_id" class="form-label">Assign To Employee</label>
                        <select class="form-select" id="assigned_employee_id" name="assigned_employee_id">
                            <option value="">Not Assigned</option>
                            <?php while ($employee = $employees->fetch_assoc()): ?>
                                <option value="<?php echo $employee['id']; ?>" 
                                        <?php echo (($_POST['assigned_employee_id'] ?? '') == $employee['id'] ? 'selected' : ''); ?>>
                                    <?php echo htmlspecialchars($employee['full_name'] . ' (' . $employee['employee_code'] . ')'); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="purchase_date" class="form-label">Purchase Date</label>
                        <input type="date" class="form-control" id="purchase_date" name="purchase_date" 
                               value="<?php echo htmlspecialchars($_POST['purchase_date'] ?? ''); ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="Active" <?php echo (($_POST['status'] ?? '') === 'Active') ? 'selected' : ''; ?>>Active</option>
                            <option value="Maintenance" <?php echo (($_POST['status'] ?? '') === 'Maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                            <option value="Retired" <?php echo (($_POST['status'] ?? '') === 'Retired') ? 'selected' : ''; ?>>Retired</option>
                        </select>
                    </div>
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Save Asset
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
