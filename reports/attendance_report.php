<?php
$pageTitle = 'Attendance Report';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

// Search and filter
$dateFrom = sanitizeInput($_GET['date_from'] ?? date('Y-m-01')); // First day of current month
$dateTo = sanitizeInput($_GET['date_to'] ?? date('Y-m-t')); // Last day of current month
$status = sanitizeInput($_GET['status'] ?? '');

// Build query
$where = ["1=1"];
$params = [];
$types = "";

if (!empty($dateFrom)) {
    $where[] = "a.attendance_date >= ?";
    $params[] = $dateFrom;
    $types .= "s";
}

if (!empty($dateTo)) {
    $where[] = "a.attendance_date <= ?";
    $params[] = $dateTo;
    $types .= "s";
}

if (!empty($status)) {
    $where[] = "a.attendance_status = ?";
    $params[] = $status;
    $types .= "s";
}

$whereClause = implode(" AND ", $where);

// Get attendance records
$query = "SELECT a.*, e.full_name, e.employee_code, e.department 
          FROM attendance a 
          JOIN employees e ON a.employee_id = e.id 
          WHERE $whereClause 
          ORDER BY a.attendance_date DESC, e.full_name";
$stmt = $db->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$attendance = $stmt->get_result();

// Handle CSV export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="attendance_report_' . date('Y-m-d') . '.csv"');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Employee', 'Employee Code', 'Department', 'Date', 'Check In', 'Check Out', 'Status', 'Notes']);
    
    while ($record = $attendance->fetch_assoc()) {
        fputcsv($output, [
            $record['full_name'],
            $record['employee_code'],
            $record['department'],
            $record['attendance_date'],
            $record['check_in'],
            $record['check_out'],
            $record['attendance_status'],
            $record['notes']
        ]);
    }
    
    fclose($output);
    exit();
}
?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h1 class="h3 mb-0">Attendance Report</h1>
        <div>
            <button onclick="window.print()" class="btn btn-secondary">
                <i class="bi bi-printer"></i> Print
            </button>
            <a href="attendance_report.php?export=csv&date_from=<?php echo urlencode($dateFrom); ?>&date_to=<?php echo urlencode($dateTo); ?>&status=<?php echo urlencode($status); ?>" class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i> Export CSV
            </a>
            <a href="index.php" class="btn btn-primary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>
    
    <div class="card mb-4 no-print">
        <div class="card-header">
            <i class="bi bi-funnel"></i> Filter Attendance Records
        </div>
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="date_from" class="form-label">From Date</label>
                    <input type="date" class="form-control" id="date_from" name="date_from" value="<?php echo htmlspecialchars($dateFrom); ?>">
                </div>
                <div class="col-md-3">
                    <label for="date_to" class="form-label">To Date</label>
                    <input type="date" class="form-control" id="date_to" name="date_to" value="<?php echo htmlspecialchars($dateTo); ?>">
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">All Status</option>
                        <option value="Present" <?php echo $status === 'Present' ? 'selected' : ''; ?>>Present</option>
                        <option value="Absent" <?php echo $status === 'Absent' ? 'selected' : ''; ?>>Absent</option>
                        <option value="Late" <?php echo $status === 'Late' ? 'selected' : ''; ?>>Late</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Apply Filter
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <i class="bi bi-calendar-check"></i> Attendance Report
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
                            <th>Date</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Status</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($attendance->num_rows > 0): ?>
                            <?php while ($record = $attendance->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($record['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($record['employee_code']); ?></td>
                                    <td><?php echo htmlspecialchars($record['department']); ?></td>
                                    <td><?php echo formatDate($record['attendance_date']); ?></td>
                                    <td><?php echo $record['check_in'] ? date('H:i:s', strtotime($record['check_in'])) : 'N/A'; ?></td>
                                    <td><?php echo $record['check_out'] ? date('H:i:s', strtotime($record['check_out'])) : 'N/A'; ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo strtolower($record['attendance_status']); ?>">
                                            <?php echo $record['attendance_status']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($record['notes'] ?? ''); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">No attendance records found for the selected period.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            <strong>Total Records:</strong> <?php echo $attendance->num_rows; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
