<?php
$pageTitle = 'Department Report';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

// Get employees grouped by department
$stmt = $db->prepare("SELECT department, COUNT(*) as employee_count FROM employees GROUP BY department ORDER BY department");
$stmt->execute();
$departments = $stmt->get_result();

// Get all employees for detailed view
$stmt = $db->prepare("SELECT * FROM employees ORDER BY department, full_name");
$stmt->execute();
$employees = $stmt->get_result();

// Handle CSV export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="department_report_' . date('Y-m-d') . '.csv"');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Department', 'Employee Count']);
    
    // Reset result pointer
    $departments->data_seek(0);
    while ($dept = $departments->fetch_assoc()) {
        fputcsv($output, [
            $dept['department'],
            $dept['employee_count']
        ]);
    }
    
    // Add detailed employee list
    fputcsv($output, []);
    fputcsv($output, ['Employee Code', 'Full Name', 'Email', 'Department', 'Position', 'Status']);
    
    while ($employee = $employees->fetch_assoc()) {
        fputcsv($output, [
            $employee['employee_code'],
            $employee['full_name'],
            $employee['email'],
            $employee['department'],
            $employee['position'],
            $employee['status']
        ]);
    }
    
    fclose($output);
    exit();
}
?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h1 class="h3 mb-0">Department-wise Employee Report</h1>
        <div>
            <button onclick="window.print()" class="btn btn-secondary">
                <i class="bi bi-printer"></i> Print
            </button>
            <a href="department_report.php?export=csv" class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i> Export CSV
            </a>
            <a href="index.php" class="btn btn-primary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-diagram-3"></i> Department Summary
            <span class="float-end text-muted">Generated: <?php echo date('Y-m-d H:i:s'); ?></span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Department</th>
                            <th>Employee Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($departments->num_rows > 0): ?>
                            <?php while ($dept = $departments->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($dept['department']); ?></td>
                                    <td><?php echo $dept['employee_count']; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="2" class="text-center">No departments found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <i class="bi bi-people"></i> Detailed Employee List by Department
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Employee Code</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($employees->num_rows > 0): ?>
                            <?php while ($employee = $employees->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($employee['employee_code']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['email']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['department']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['position']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo strtolower($employee['status']); ?>">
                                            <?php echo $employee['status']; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No employees found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
