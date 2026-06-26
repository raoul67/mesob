<?php
$pageTitle = 'Attendance Details';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

$id = intval($_GET['id'] ?? 0);

// Get attendance data
$stmt = $db->prepare("SELECT a.*, e.full_name, e.employee_code, e.department, e.position 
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
?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Attendance Details</h1>
        <div>
            <a href="edit.php?id=<?php echo $attendance['id']; ?>" class="btn btn-warning">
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
                    <i class="bi bi-person"></i> Employee Information
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 100px; height: 100px; font-size: 40px;">
                            <?php echo strtoupper(substr($attendance['full_name'], 0, 2)); ?>
                        </div>
                    </div>
                    
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Employee Code:</strong></td>
                            <td><?php echo htmlspecialchars($attendance['employee_code']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Full Name:</strong></td>
                            <td><?php echo htmlspecialchars($attendance['full_name']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Department:</strong></td>
                            <td><?php echo htmlspecialchars($attendance['department']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Position:</strong></td>
                            <td><?php echo htmlspecialchars($attendance['position']); ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-calendar-check"></i> Attendance Information
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Attendance Date:</strong></td>
                            <td><?php echo formatDate($attendance['attendance_date']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Check In:</strong></td>
                            <td><?php echo $attendance['check_in'] ? date('H:i:s', strtotime($attendance['check_in'])) : 'N/A'; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Check Out:</strong></td>
                            <td><?php echo $attendance['check_out'] ? date('H:i:s', strtotime($attendance['check_out'])) : 'N/A'; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td>
                                <span class="badge badge-<?php echo strtolower($attendance['attendance_status']); ?>">
                                    <?php echo $attendance['attendance_status']; ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Notes:</strong></td>
                            <td><?php echo htmlspecialchars($attendance['notes'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Recorded On:</strong></td>
                            <td><?php echo formatDateTime($attendance['created_at']); ?></td>
                        </tr>
                    </table>
                    
                    <?php if ($attendance['attendance_status'] === 'Present'): ?>
                        <div class="alert alert-success mt-3">
                            <i class="bi bi-check-circle"></i> Employee was present on this date.
                        </div>
                    <?php elseif ($attendance['attendance_status'] === 'Absent'): ?>
                        <div class="alert alert-danger mt-3">
                            <i class="bi bi-x-circle"></i> Employee was absent on this date.
                        </div>
                    <?php elseif ($attendance['attendance_status'] === 'Late'): ?>
                        <div class="alert alert-warning mt-3">
                            <i class="bi bi-clock"></i> Employee was late on this date.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
