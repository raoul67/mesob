<?php
$pageTitle = 'Monthly Attendance Report';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

// Get selected month (default to current month)
$selectedMonth = sanitizeInput($_GET['month'] ?? date('Y-m'));
$monthStart = $selectedMonth . '-01';
$monthEnd = date('Y-m-t', strtotime($monthStart));

// Get all active employees
$stmt = $db->prepare("SELECT id, full_name, employee_code, department FROM employees WHERE status = 'active' ORDER BY department, full_name");
$stmt->execute();
$employees = $stmt->get_result();

// Get attendance data for each employee
$attendanceData = [];
while ($employee = $employees->fetch_assoc()) {
    $employeeId = $employee['id'];
    
    // Get attendance counts for the month
    $stmt = $db->prepare("SELECT 
                         COUNT(*) as total_days,
                         SUM(CASE WHEN attendance_status = 'Present' THEN 1 ELSE 0 END) as present_days,
                         SUM(CASE WHEN attendance_status = 'Absent' THEN 1 ELSE 0 END) as absent_days,
                         SUM(CASE WHEN attendance_status = 'Late' THEN 1 ELSE 0 END) as late_days
                         FROM attendance 
                         WHERE employee_id = ? AND attendance_date BETWEEN ? AND ?");
    $stmt->bind_param("iss", $employeeId, $monthStart, $monthEnd);
    $stmt->execute();
    $stats = $stmt->get_result()->fetch_assoc();
    
    $attendanceData[] = [
        'employee' => $employee,
        'stats' => $stats
    ];
}

// Reset employees result pointer for CSV export
$employees->data_seek(0);

// Handle CSV export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="monthly_attendance_' . $selectedMonth . '.csv"');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Employee', 'Employee Code', 'Department', 'Total Days', 'Present', 'Absent', 'Late', 'Attendance Rate']);
    
    foreach ($attendanceData as $data) {
        $totalDays = intval($data['stats']['total_days']);
        $presentDays = intval($data['stats']['present_days']);
        $attendanceRate = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) . '%' : '0%';
        
        fputcsv($output, [
            $data['employee']['full_name'],
            $data['employee']['employee_code'],
            $data['employee']['department'],
            $totalDays,
            $data['stats']['present_days'],
            $data['stats']['absent_days'],
            $data['stats']['late_days'],
            $attendanceRate
        ]);
    }
    
    fclose($output);
    exit();
}
?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h1 class="h3 mb-0">Monthly Attendance Report</h1>
        <div>
            <button onclick="window.print()" class="btn btn-secondary">
                <i class="bi bi-printer"></i> Print
            </button>
            <a href="monthly_attendance.php?export=csv&month=<?php echo urlencode($selectedMonth); ?>" class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i> Export CSV
            </a>
            <a href="index.php" class="btn btn-primary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>
    
    <div class="card mb-4 no-print">
        <div class="card-header">
            <i class="bi bi-calendar-month"></i> Select Month
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="month" class="form-label">Month</label>
                    <input type="month" class="form-control" id="month" name="month" value="<?php echo htmlspecialchars($selectedMonth); ?>">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Generate Report
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <i class="bi bi-calendar-check"></i> Monthly Attendance Summary - <?php echo date('F Y', strtotime($monthStart)); ?>
            <span class="float-end text-muted">Generated: <?php echo date('Y-m-d H:i:s'); ?></span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Employee Code</th>
                            <th>Department</th>
                            <th>Total Days</th>
                            <th>Present</th>
                            <th>Absent</th>
                            <th>Late</th>
                            <th>Attendance Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($attendanceData)): ?>
                            <?php foreach ($attendanceData as $data): ?>
                                <?php 
                                $totalDays = intval($data['stats']['total_days']);
                                $presentDays = intval($data['stats']['present_days']);
                                $attendanceRate = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0;
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($data['employee']['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($data['employee']['employee_code']); ?></td>
                                    <td><?php echo htmlspecialchars($data['employee']['department']); ?></td>
                                    <td><?php echo $totalDays; ?></td>
                                    <td>
                                        <span class="badge badge-present"><?php echo $data['stats']['present_days']; ?></span>
                                    </td>
                                    <td>
                                        <span class="badge badge-absent"><?php echo $data['stats']['absent_days']; ?></span>
                                    </td>
                                    <td>
                                        <span class="badge badge-late"><?php echo $data['stats']['late_days']; ?></span>
                                    </td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar <?php echo $attendanceRate >= 80 ? 'bg-success' : ($attendanceRate >= 60 ? 'bg-warning' : 'bg-danger'); ?>" 
                                                 role="progressbar" 
                                                 style="width: <?php echo $attendanceRate; ?>%;" 
                                                 aria-valuenow="<?php echo $attendanceRate; ?>" 
                                                 aria-valuemin="0" 
                                                 aria-valuemax="100">
                                                <?php echo $attendanceRate; ?>%
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">No employees found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            <strong>Report Period:</strong> <?php echo formatDate($monthStart); ?> to <?php echo formatDate($monthEnd); ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
