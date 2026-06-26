<?php
$pageTitle = 'System Summary Report';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

// Get overall statistics
// Total employees
$stmt = $db->prepare("SELECT COUNT(*) as total FROM employees");
$stmt->execute();
$totalEmployees = $stmt->get_result()->fetch_assoc()['total'];

// Active employees
$stmt = $db->prepare("SELECT COUNT(*) as total FROM employees WHERE status = 'active'");
$stmt->execute();
$activeEmployees = $stmt->get_result()->fetch_assoc()['total'];

// Total assets
$stmt = $db->prepare("SELECT COUNT(*) as total FROM assets");
$stmt->execute();
$totalAssets = $stmt->get_result()->fetch_assoc()['total'];

// Active assets
$stmt = $db->prepare("SELECT COUNT(*) as total FROM assets WHERE status = 'Active'");
$stmt->execute();
$activeAssets = $stmt->get_result()->fetch_assoc()['total'];

// Assigned assets
$stmt = $db->prepare("SELECT COUNT(*) as total FROM assets WHERE assigned_employee_id IS NOT NULL");
$stmt->execute();
$assignedAssets = $stmt->get_result()->fetch_assoc()['total'];

// Asset by type
$stmt = $db->prepare("SELECT asset_type, COUNT(*) as count FROM assets GROUP BY asset_type");
$stmt->execute();
$assetsByType = $stmt->get_result();

// Employee by department
$stmt = $db->prepare("SELECT department, COUNT(*) as count FROM employees GROUP BY department");
$stmt->execute();
$employeesByDept = $stmt->get_result();

// Today's attendance
$today = date('Y-m-d');
$stmt = $db->prepare("SELECT COUNT(*) as total FROM attendance WHERE attendance_date = ?");
$stmt->bind_param("s", $today);
$stmt->execute();
$todayAttendance = $stmt->get_result()->fetch_assoc()['total'];

// Present today
$stmt = $db->prepare("SELECT COUNT(*) as total FROM attendance WHERE attendance_date = ? AND attendance_status = 'Present'");
$stmt->bind_param("s", $today);
$stmt->execute();
$presentToday = $stmt->get_result()->fetch_assoc()['total'];

// Absent today
$stmt = $db->prepare("SELECT COUNT(*) as total FROM attendance WHERE attendance_date = ? AND attendance_status = 'Absent'");
$stmt->bind_param("s", $today);
$stmt->execute();
$absentToday = $stmt->get_result()->fetch_assoc()['total'];

// Late today
$stmt = $db->prepare("SELECT COUNT(*) as total FROM attendance WHERE attendance_date = ? AND attendance_status = 'Late'");
$stmt->bind_param("s", $today);
$stmt->execute();
$lateToday = $stmt->get_result()->fetch_assoc()['total'];

// Handle CSV export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="summary_report_' . date('Y-m-d') . '.csv"');
    
    $output = fopen('php://output', 'w');
    
    fputcsv($output, ['SYSTEM SUMMARY REPORT']);
    fputcsv($output, ['Generated: ' . date('Y-m-d H:i:s')]);
    fputcsv($output, []);
    
    fputcsv($output, ['EMPLOYEE STATISTICS']);
    fputcsv($output, ['Total Employees', $totalEmployees]);
    fputcsv($output, ['Active Employees', $activeEmployees]);
    fputcsv($output, []);
    
    fputcsv($output, ['ASSET STATISTICS']);
    fputcsv($output, ['Total Assets', $totalAssets]);
    fputcsv($output, ['Active Assets', $activeAssets]);
    fputcsv($output, ['Assigned Assets', $assignedAssets]);
    fputcsv($output, []);
    
    fputcsv($output, ['ASSETS BY TYPE']);
    while ($type = $assetsByType->fetch_assoc()) {
        fputcsv($output, [$type['asset_type'], $type['count']]);
    }
    fputcsv($output, []);
    
    fputcsv($output, ['EMPLOYEES BY DEPARTMENT']);
    while ($dept = $employeesByDept->fetch_assoc()) {
        fputcsv($output, [$dept['department'], $dept['count']]);
    }
    fputcsv($output, []);
    
    fputcsv($output, ['TODAY\'S ATTENDANCE']);
    fputcsv($output, ['Total Attendance Records', $todayAttendance]);
    fputcsv($output, ['Present', $presentToday]);
    fputcsv($output, ['Absent', $absentToday]);
    fputcsv($output, ['Late', $lateToday]);
    
    fclose($output);
    exit();
}
?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h1 class="h3 mb-0">System Summary Report</h1>
        <div>
            <button onclick="window.print()" class="btn btn-secondary">
                <i class="bi bi-printer"></i> Print
            </button>
            <a href="summary_report.php?export=csv" class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i> Export CSV
            </a>
            <a href="index.php" class="btn btn-primary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-people"></i> Employee Statistics
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Total Employees:</strong></td>
                            <td><?php echo $totalEmployees; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Active Employees:</strong></td>
                            <td><?php echo $activeEmployees; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Inactive/Terminated:</strong></td>
                            <td><?php echo $totalEmployees - $activeEmployees; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-pc"></i> Asset Statistics
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Total Assets:</strong></td>
                            <td><?php echo $totalAssets; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Active Assets:</strong></td>
                            <td><?php echo $activeAssets; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Assigned Assets:</strong></td>
                            <td><?php echo $assignedAssets; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Unassigned Assets:</strong></td>
                            <td><?php echo $totalAssets - $assignedAssets; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-diagram-3"></i> Assets by Type
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Asset Type</th>
                                <th>Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $assetsByType->data_seek(0);
                            while ($type = $assetsByType->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $type['asset_type']; ?></td>
                                    <td><?php echo $type['count']; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-building"></i> Employees by Department
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Department</th>
                                <th>Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $employeesByDept->data_seek(0);
                            while ($dept = $employeesByDept->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $dept['department']; ?></td>
                                    <td><?php echo $dept['count']; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <i class="bi bi-calendar-check"></i> Today's Attendance (<?php echo formatDate($today); ?>)
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <div class="card stat-card info">
                        <div class="card-body text-center">
                            <h5>Total Records</h5>
                            <h2><?php echo $todayAttendance; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card stat-card success">
                        <div class="card-body text-center">
                            <h5>Present</h5>
                            <h2><?php echo $presentToday; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card stat-card danger">
                        <div class="card-body text-center">
                            <h5>Absent</h5>
                            <h2><?php echo $absentToday; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card stat-card warning">
                        <div class="card-body text-center">
                            <h5>Late</h5>
                            <h2><?php echo $lateToday; ?></h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="text-center mt-4 text-muted">
        <p>Report generated on <?php echo date('Y-m-d H:i:s'); ?></p>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
