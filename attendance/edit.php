<?php
$pageTitle = 'Edit Attendance';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

$id = intval($_GET['id'] ?? 0);
$error = '';
$success = '';

// Get attendance data
$stmt = $db->prepare("SELECT a.*, e.full_name, e.employee_code 
                     FROM attendance a 
                     JOIN employees e ON a.employee_id = e.id 
                     WHERE a.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    setFlashMessage('danger', 'Attendance record not found.');
    header('Location: index.php');
    exit();
}

$attendance = $result->fetch_assoc();

// Get active employees
$stmt = $db->prepare("SELECT id, full_name, employee_code, department FROM employees WHERE status = 'active' ORDER BY full_name");
$stmt->execute();
$employees = $stmt->get_result();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employeeId = intval($_POST['employee_id'] ?? 0);
    $attendanceDate = sanitizeInput($_POST['attendance_date'] ?? '');
    $checkIn = sanitizeInput($_POST['check_in'] ?? '');
    $checkOut = sanitizeInput($_POST['check_out'] ?? '');
    $attendanceStatus = sanitizeInput($_POST['attendance_status'] ?? 'Present');
    $notes = sanitizeInput($_POST['notes'] ?? '');
    
    // Validation
    if (empty($employeeId) || empty($attendanceDate)) {
        $error = 'Please select an employee and attendance date.';
    } else {
        // Check if attendance already exists for this employee on this date (excluding current record)
        $stmt = $db->prepare("SELECT id FROM attendance WHERE employee_id = ? AND attendance_date = ? AND id != ?");
        $stmt->bind_param("isi", $employeeId, $attendanceDate, $id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = 'Attendance record already exists for this employee on this date.';
        } else {
            // Update attendance
            $stmt = $db->prepare("UPDATE attendance SET employee_id = ?, attendance_date = ?, check_in = ?, check_out = ?, attendance_status = ?, notes = ? WHERE id = ?");
            $stmt->bind_param("isssssi", $employeeId, $attendanceDate, $checkIn, $checkOut, $attendanceStatus, $notes, $id);
            
            if ($stmt->execute()) {
                setFlashMessage('success', 'Attendance updated successfully.');
                header('Location: index.php');
                exit();
            } else {
                $error = 'Error updating attendance: ' . $stmt->error;
            }
        }
    }
}
?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Edit Attendance</h1>
        <a href="index.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
    </div>
    
    <div class="card">
        <div class="card-header">
            <i class="bi bi-calendar-gear"></i> Edit Attendance Information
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
                        <label for="employee_id" class="form-label">Employee *</label>
                        <select class="form-select" id="employee_id" name="employee_id" required>
                            <option value="">Select Employee</option>
                            <?php 
                            // Reset the result pointer
                            $employees->data_seek(0);
                            while ($employee = $employees->fetch_assoc()): ?>
                                <option value="<?php echo $employee['id']; ?>" 
                                        <?php echo (($_POST['employee_id'] ?? $attendance['employee_id']) == $employee['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($employee['full_name'] . ' (' . $employee['employee_code'] . ') - ' . $employee['department']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="attendance_date" class="form-label">Attendance Date *</label>
                        <input type="date" class="form-control" id="attendance_date" name="attendance_date" 
                               value="<?php echo htmlspecialchars($_POST['attendance_date'] ?? $attendance['attendance_date']); ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="check_in" class="form-label">Check In Time</label>
                        <input type="time" class="form-control" id="check_in" name="check_in" 
                               value="<?php echo htmlspecialchars($_POST['check_in'] ?? substr($attendance['check_in'], 0, 5)); ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="check_out" class="form-label">Check Out Time</label>
                        <input type="time" class="form-control" id="check_out" name="check_out" 
                               value="<?php echo htmlspecialchars($_POST['check_out'] ?? substr($attendance['check_out'], 0, 5)); ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="attendance_status" class="form-label">Attendance Status</label>
                        <select class="form-select" id="attendance_status" name="attendance_status">
                            <option value="Present" <?php echo (($_POST['attendance_status'] ?? $attendance['attendance_status']) === 'Present') ? 'selected' : ''; ?>>Present</option>
                            <option value="Absent" <?php echo (($_POST['attendance_status'] ?? $attendance['attendance_status']) === 'Absent') ? 'selected' : ''; ?>>Absent</option>
                            <option value="Late" <?php echo (($_POST['attendance_status'] ?? $attendance['attendance_status']) === 'Late') ? 'selected' : ''; ?>>Late</option>
                        </select>
                    </div>
                    
                    <div class="col-md-12 mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"><?php echo htmlspecialchars($_POST['notes'] ?? $attendance['notes']); ?></textarea>
                    </div>
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update Attendance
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
