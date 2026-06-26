<?php
$pageTitle = 'Employee Profile';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

$id = intval($_GET['id'] ?? 0);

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

// Get assigned assets
$stmt = $db->prepare("SELECT * FROM assets WHERE assigned_employee_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$assignedAssets = $stmt->get_result();

// Get attendance history (last 10 records)
$stmt = $db->prepare("SELECT * FROM attendance WHERE employee_id = ? ORDER BY attendance_date DESC LIMIT 10");
$stmt->bind_param("i", $id);
$stmt->execute();
$attendanceHistory = $stmt->get_result();
?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Employee Profile</h1>
        <div>
            <a href="edit.php?id=<?php echo $employee['id']; ?>" class="btn btn-warning">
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
                            <?php echo strtoupper(substr($employee['full_name'], 0, 2)); ?>
                        </div>
                    </div>
                    
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Employee Code:</strong></td>
                            <td><?php echo htmlspecialchars($employee['employee_code']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Full Name:</strong></td>
                            <td><?php echo htmlspecialchars($employee['full_name']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Email:</strong></td>
                            <td><?php echo htmlspecialchars($employee['email']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Phone:</strong></td>
                            <td><?php echo htmlspecialchars($employee['phone'] ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Department:</strong></td>
                            <td><?php echo htmlspecialchars($employee['department']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Position:</strong></td>
                            <td><?php echo htmlspecialchars($employee['position']); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td>
                                <span class="badge badge-<?php echo strtolower($employee['status']); ?>">
                                    <?php echo $employee['status']; ?>
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Joined:</strong></td>
                            <td><?php echo formatDate($employee['created_at']); ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-pc"></i> Assigned Assets
                </div>
                <div class="card-body p-0">
                    <?php if ($assignedAssets->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Asset Code</th>
                                        <th>Asset Name</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($asset = $assignedAssets->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($asset['asset_code']); ?></td>
                                            <td><?php echo htmlspecialchars($asset['asset_name']); ?></td>
                                            <td><?php echo $asset['asset_type']; ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo strtolower($asset['status']); ?>">
                                                    <?php echo $asset['status']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center p-4">
                            <p class="text-muted mb-0">No assets assigned to this employee.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-calendar-check"></i> Recent Attendance
                </div>
                <div class="card-body p-0">
                    <?php if ($attendanceHistory->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Check In</th>
                                        <th>Check Out</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($attendance = $attendanceHistory->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo formatDate($attendance['attendance_date']); ?></td>
                                            <td><?php echo $attendance['check_in'] ? date('H:i:s', strtotime($attendance['check_in'])) : 'N/A'; ?></td>
                                            <td><?php echo $attendance['check_out'] ? date('H:i:s', strtotime($attendance['check_out'])) : 'N/A'; ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo strtolower($attendance['attendance_status']); ?>">
                                                    <?php echo $attendance['attendance_status']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center p-4">
                            <p class="text-muted mb-0">No attendance records found.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
