<?php
$pageTitle = 'Record Attendance';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

$error = '';
$success = '';

// Get active employees
$stmt = $db->prepare("SELECT id, full_name, employee_code, department FROM employees WHERE status = 'active' ORDER BY full_name");
$stmt->execute();
$employees = $stmt->get_result();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employeeId = intval($_POST['employee_id'] ?? 0);
    $attendanceDate = sanitizeInput($_POST['attendance_date'] ?? date('Y-m-d'));
    $checkIn = sanitizeInput($_POST['check_in'] ?? '');
    $checkOut = sanitizeInput($_POST['check_out'] ?? '');
    $attendanceStatus = sanitizeInput($_POST['attendance_status'] ?? 'Present');
    $notes = sanitizeInput($_POST['notes'] ?? '');
    
    // Validation
    if (empty($employeeId) || empty($attendanceDate)) {
        $error = 'Please select an employee and attendance date.';
    } else {
        // Check if attendance already exists for this employee on this date
        $stmt = $db->prepare("SELECT id FROM attendance WHERE employee_id = ? AND attendance_date = ?");
        $stmt->bind_param("is", $employeeId, $attendanceDate);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = 'Attendance record already exists for this employee on this date.';
        } else {
            // Insert attendance
            $stmt = $db->prepare("INSERT INTO attendance (employee_id, attendance_date, check_in, check_out, attendance_status, notes) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssss", $employeeId, $attendanceDate, $checkIn, $checkOut, $attendanceStatus, $notes);
            
            if ($stmt->execute()) {
                setFlashMessage('success', 'Attendance recorded successfully.');
                header('Location: index.php');
                exit();
            } else {
                $error = 'Error recording attendance: ' . $stmt->error;
            }
        }
    }
}
?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Record Attendance</h1>
        <a href="index.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
    </div>
    
    <div class="card">
        <div class="card-header">
            <i class="bi bi-calendar-check"></i> Attendance Information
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
                            <?php while ($employee = $employees->fetch_assoc()): ?>
                                <option value="<?php echo $employee['id']; ?>">
                                    <?php echo htmlspecialchars($employee['full_name'] . ' (' . $employee['employee_code'] . ') - ' . $employee['department']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="attendance_date" class="form-label">Attendance Date *</label>
                        <input type="date" class="form-control" id="attendance_date" name="attendance_date" 
                               value="<?php echo htmlspecialchars($_POST['attendance_date'] ?? date('Y-m-d')); ?>" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="check_in" class="form-label">Check In Time</label>
                        <input type="time" class="form-control" id="check_in" name="check_in" 
                               value="<?php echo htmlspecialchars($_POST['check_in'] ?? ''); ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="check_out" class="form-label">Check Out Time</label>
                        <input type="time" class="form-control" id="check_out" name="check_out" 
                               value="<?php echo htmlspecialchars($_POST['check_out'] ?? ''); ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="attendance_status" class="form-label">Attendance Status</label>
                        <select class="form-select" id="attendance_status" name="attendance_status">
                            <option value="Present" <?php echo (($_POST['attendance_status'] ?? '') === 'Present') ? 'selected' : ''; ?>>Present</option>
                            <option value="Absent" <?php echo (($_POST['attendance_status'] ?? '') === 'Absent') ? 'selected' : ''; ?>>Absent</option>
                            <option value="Late" <?php echo (($_POST['attendance_status'] ?? '') === 'Late') ? 'selected' : ''; ?>>Late</option>
                        </select>
                    </div>
                    
                    <div class="col-md-12 mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>
                    </div>
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Record Attendance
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
