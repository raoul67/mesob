<?php
$pageTitle = 'Employee Report';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

// Get all employees
$stmt = $db->prepare("SELECT * FROM employees ORDER BY department, full_name");
$stmt->execute();
$employees = $stmt->get_result();

// Handle CSV export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="employee_report_' . date('Y-m-d') . '.csv"');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Employee Code', 'Full Name', 'Email', 'Phone', 'Department', 'Position', 'Status', 'Created At']);
    
    while ($employee = $employees->fetch_assoc()) {
        fputcsv($output, [
            $employee['employee_code'],
            $employee['full_name'],
            $employee['email'],
            $employee['phone'],
            $employee['department'],
            $employee['position'],
            $employee['status'],
            $employee['created_at']
        ]);
    }
    
    fclose($output);
    exit();
}
?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h1 class="h3 mb-0">Employee Report</h1>
        <div>
            <button onclick="window.print()" class="btn btn-secondary">
                <i class="bi bi-printer"></i> Print
            </button>
            <a href="employee_report.php?export=csv" class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i> Export CSV
            </a>
            <a href="index.php" class="btn btn-primary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <i class="bi bi-people"></i> Employee Directory Report
            <span class="float-end text-muted">Generated: <?php echo date('Y-m-d H:i:s'); ?></span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Employee Code</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th>Status</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($employees->num_rows > 0): ?>
                            <?php while ($employee = $employees->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($employee['employee_code']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['email']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['phone'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($employee['department']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['position']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo strtolower($employee['status']); ?>">
                                            <?php echo $employee['status']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo formatDateTime($employee['created_at']); ?></td>
                                </tr>
                            <?php endwhile; ?>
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
            <strong>Total Employees:</strong> <?php echo $employees->num_rows; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
