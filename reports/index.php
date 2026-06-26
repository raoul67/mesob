<?php
$pageTitle = 'Reports';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

// Get flash message
$flash = getFlashMessage();
?>

<div class="main-content">
    <?php if ($flash): ?>
        <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $flash['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Reports</h1>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-people"></i> Employee Reports
                </div>
                <div class="card-body">
                    <h5>Employee Directory Report</h5>
                    <p class="text-muted">Complete list of all employees with their details.</p>
                    <a href="employee_report.php" class="btn btn-primary">
                        <i class="bi bi-file-earmark-text"></i> Generate Report
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-diagram-3"></i> Department Report
                </div>
                <div class="card-body">
                    <h5>Department-wise Employee Report</h5>
                    <p class="text-muted">Employees grouped by department with counts.</p>
                    <a href="department_report.php" class="btn btn-primary">
                        <i class="bi bi-file-earmark-text"></i> Generate Report
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-pc"></i> Asset Reports
                </div>
                <div class="card-body">
                    <h5>IT Asset Inventory Report</h5>
                    <p class="text-muted">Complete list of all assets with their status and assignments.</p>
                    <a href="asset_report.php" class="btn btn-primary">
                        <i class="bi bi-file-earmark-text"></i> Generate Report
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-calendar-check"></i> Attendance Reports
                </div>
                <div class="card-body">
                    <h5>Attendance Report</h5>
                    <p class="text-muted">Complete attendance records with filtering options.</p>
                    <a href="attendance_report.php" class="btn btn-primary">
                        <i class="bi bi-file-earmark-text"></i> Generate Report
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-calendar-month"></i> Monthly Attendance
                </div>
                <div class="card-body">
                    <h5>Monthly Attendance Report</h5>
                    <p class="text-muted">Monthly attendance summary for all employees.</p>
                    <a href="monthly_attendance.php" class="btn btn-primary">
                        <i class="bi bi-file-earmark-text"></i> Generate Report
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-clipboard-data"></i> Summary Report
                </div>
                <div class="card-body">
                    <h5>System Summary Report</h5>
                    <p class="text-muted">Overall system statistics and summary.</p>
                    <a href="summary_report.php" class="btn btn-primary">
                        <i class="bi bi-file-earmark-text"></i> Generate Report
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
