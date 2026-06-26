<?php
$pageTitle = 'Assign Asset';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

$id = intval($_GET['id'] ?? 0);
$error = '';
$success = '';

// Get asset data
$stmt = $db->prepare("SELECT * FROM assets WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    setFlashMessage('danger', 'Asset not found.');
    header('Location: index.php');
    exit();
}

$asset = $result->fetch_assoc();

// Get active employees for assignment
$stmt = $db->prepare("SELECT id, full_name, employee_code, department FROM employees WHERE status = 'active' ORDER BY full_name");
$stmt->execute();
$employees = $stmt->get_result();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $assignedEmployeeId = intval($_POST['assigned_employee_id'] ?? 0);
    
    // Validation
    if (empty($assignedEmployeeId)) {
        $error = 'Please select an employee to assign this asset to.';
    } else {
        // Update asset assignment
        $stmt = $db->prepare("UPDATE assets SET assigned_employee_id = ? WHERE id = ?");
        $stmt->bind_param("ii", $assignedEmployeeId, $id);
        
        if ($stmt->execute()) {
            setFlashMessage('success', 'Asset assigned successfully.');
            header('Location: index.php');
            exit();
        } else {
            $error = 'Error assigning asset: ' . $stmt->error;
        }
    }
}
?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Assign Asset</h1>
        <a href="index.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-pc"></i> Asset Information
                </div>
                <div class="card-body">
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
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-person-plus"></i> Assign to Employee
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="assigned_employee_id" class="form-label">Select Employee *</label>
                            <select class="form-select" id="assigned_employee_id" name="assigned_employee_id" required>
                                <option value="">Select an employee</option>
                                <?php while ($employee = $employees->fetch_assoc()): ?>
                                    <option value="<?php echo $employee['id']; ?>">
                                        <?php echo htmlspecialchars($employee['full_name'] . ' (' . $employee['employee_code'] . ') - ' . $employee['department']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Assign Asset
                            </button>
                            <a href="index.php" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
