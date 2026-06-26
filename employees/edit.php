<?php
$pageTitle = 'Edit Employee';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

$id = intval($_GET['id'] ?? 0);
$error = '';
$success = '';

// Get employee data
$stmt = $db->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    setFlashMessage('danger', 'Employee not found.');
    header('Location: index.php');
    exit();
}

$employee = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employeeCode = sanitizeInput($_POST['employee_code'] ?? '');
    $fullName = sanitizeInput($_POST['full_name'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $department = sanitizeInput($_POST['department'] ?? '');
    $position = sanitizeInput($_POST['position'] ?? '');
    $status = sanitizeInput($_POST['status'] ?? 'active');
    
    // Validation
    if (empty($employeeCode) || empty($fullName) || empty($email) || empty($department) || empty($position)) {
        $error = 'Please fill in all required fields.';
    } elseif (!validateEmail($email)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Check if employee code already exists (excluding current employee)
        $stmt = $db->prepare("SELECT id FROM employees WHERE employee_code = ? AND id != ?");
        $stmt->bind_param("si", $employeeCode, $id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = 'Employee code already exists.';
        } else {
            // Check if email already exists (excluding current employee)
            $stmt = $db->prepare("SELECT id FROM employees WHERE email = ? AND id != ?");
            $stmt->bind_param("si", $email, $id);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                $error = 'Email already exists.';
            } else {
                // Update employee
                $stmt = $db->prepare("UPDATE employees SET employee_code = ?, full_name = ?, email = ?, phone = ?, department = ?, position = ?, status = ? WHERE id = ?");
                $stmt->bind_param("sssssssi", $employeeCode, $fullName, $email, $phone, $department, $position, $status, $id);
                
                if ($stmt->execute()) {
                    setFlashMessage('success', 'Employee updated successfully.');
                    header('Location: index.php');
                    exit();
                } else {
                    $error = 'Error updating employee: ' . $stmt->error;
                }
            }
        }
    }
}
?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Edit Employee</h1>
        <a href="index.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
    </div>
    
    <div class="card">
        <div class="card-header">
            <i class="bi bi-person-gear"></i> Edit Employee Information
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
                        <label for="employee_code" class="form-label">Employee Code *</label>
                        <input type="text" class="form-control" id="employee_code" name="employee_code" 
                               value="<?php echo htmlspecialchars($_POST['employee_code'] ?? $employee['employee_code']); ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="full_name" class="form-label">Full Name *</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" 
                               value="<?php echo htmlspecialchars($_POST['full_name'] ?? $employee['full_name']); ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo htmlspecialchars($_POST['email'] ?? $employee['email']); ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone" 
                               value="<?php echo htmlspecialchars($_POST['phone'] ?? $employee['phone']); ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="department" class="form-label">Department *</label>
                        <input type="text" class="form-control" id="department" name="department" 
                               value="<?php echo htmlspecialchars($_POST['department'] ?? $employee['department']); ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="position" class="form-label">Position *</label>
                        <input type="text" class="form-control" id="position" name="position" 
                               value="<?php echo htmlspecialchars($_POST['position'] ?? $employee['position']); ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="active" <?php echo (($_POST['status'] ?? $employee['status']) === 'active') ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo (($_POST['status'] ?? $employee['status']) === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                            <option value="terminated" <?php echo (($_POST['status'] ?? $employee['status']) === 'terminated') ? 'selected' : ''; ?>>Terminated</option>
                        </select>
                    </div>
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update Employee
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
