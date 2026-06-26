<?php
$pageTitle = 'Dashboard';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

// Get dashboard statistics
// Total employees
$stmt = $db->prepare("SELECT COUNT(*) as total FROM employees");
$stmt->execute();
$totalEmployees = $stmt->get_result()->fetch_assoc()['total'];

// Total assets
$stmt = $db->prepare("SELECT COUNT(*) as total FROM assets");
$stmt->execute();
$totalAssets = $stmt->get_result()->fetch_assoc()['total'];

// Total computers
$stmt = $db->prepare("SELECT COUNT(*) as total FROM assets WHERE asset_type = 'Computer'");
$stmt->execute();
$totalComputers = $stmt->get_result()->fetch_assoc()['total'];

// Total printers
$stmt = $db->prepare("SELECT COUNT(*) as total FROM assets WHERE asset_type = 'Printer'");
$stmt->execute();
$totalPrinters = $stmt->get_result()->fetch_assoc()['total'];

// Total network devices
$stmt = $db->prepare("SELECT COUNT(*) as total FROM assets WHERE asset_type = 'Network Device'");
$stmt->execute();
$totalNetworkDevices = $stmt->get_result()->fetch_assoc()['total'];

// Today's attendance
$today = date('Y-m-d');
$stmt = $db->prepare("SELECT COUNT(*) as total FROM attendance WHERE attendance_date = ?");
$stmt->bind_param("s", $today);
$stmt->execute();
$todayAttendance = $stmt->get_result()->fetch_assoc()['total'];

// Present count
$stmt = $db->prepare("SELECT COUNT(*) as total FROM attendance WHERE attendance_date = ? AND attendance_status = 'Present'");
$stmt->bind_param("s", $today);
$stmt->execute();
$presentCount = $stmt->get_result()->fetch_assoc()['total'];

// Absent count
$stmt = $db->prepare("SELECT COUNT(*) as total FROM attendance WHERE attendance_date = ? AND attendance_status = 'Absent'");
$stmt->bind_param("s", $today);
$stmt->execute();
$absentCount = $stmt->get_result()->fetch_assoc()['total'];

// Late count
$stmt = $db->prepare("SELECT COUNT(*) as total FROM attendance WHERE attendance_date = ? AND attendance_status = 'Late'");
$stmt->bind_param("s", $today);
$stmt->execute();
$lateCount = $stmt->get_result()->fetch_assoc()['total'];

// Recent attendance (last 5)
$stmt = $db->prepare("SELECT a.*, e.full_name, e.employee_code 
                     FROM attendance a 
                     JOIN employees e ON a.employee_id = e.id 
                     ORDER BY a.created_at DESC LIMIT 5");
$stmt->execute();
$recentAttendance = $stmt->get_result();

// Recent assets (last 5)
$stmt = $db->prepare("SELECT a.*, e.full_name as assigned_to 
                     FROM assets a 
                     LEFT JOIN employees e ON a.assigned_employee_id = e.id 
                     ORDER BY a.created_at DESC LIMIT 5");
$stmt->execute();
$recentAssets = $stmt->get_result();

// Recent employees (last 5)
$stmt = $db->prepare("SELECT * FROM employees ORDER BY created_at DESC LIMIT 5");
$stmt->execute();
$recentEmployees = $stmt->get_result();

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
        <h1 class="h3 mb-0">Dashboard</h1>
        <span class="text-muted"><?php echo date('F d, Y'); ?></span>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card primary">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="stat-label text-primary">Total Employees</div>
                            <div class="stat-value"><?php echo $totalEmployees; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-people stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card success">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="stat-label text-success">Total Assets</div>
                            <div class="stat-value"><?php echo $totalAssets; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-pc stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card info">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="stat-label text-info">Today's Attendance</div>
                            <div class="stat-value"><?php echo $todayAttendance; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-calendar-check stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card warning">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="stat-label text-warning">Absent Today</div>
                            <div class="stat-value"><?php echo $absentCount; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-x-circle stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Asset Breakdown -->
    <div class="row mb-4">
        <div class="col-md-4 mb-4">
            <div class="card stat-card primary">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="stat-label text-primary">Computers</div>
                            <div class="stat-value"><?php echo $totalComputers; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-laptop stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card stat-card success">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="stat-label text-success">Printers</div>
                            <div class="stat-value"><?php echo $totalPrinters; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-printer stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card stat-card info">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="stat-label text-info">Network Devices</div>
                            <div class="stat-value"><?php echo $totalNetworkDevices; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-router stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Attendance Status -->
    <div class="row mb-4">
        <div class="col-md-4 mb-4">
            <div class="card stat-card success">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="stat-label text-success">Present</div>
                            <div class="stat-value"><?php echo $presentCount; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-check-circle stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card stat-card danger">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="stat-label text-danger">Absent</div>
                            <div class="stat-value"><?php echo $absentCount; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-x-circle stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card stat-card warning">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="stat-label text-warning">Late</div>
                            <div class="stat-value"><?php echo $lateCount; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-clock stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Data Tables -->
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock-history"></i> Recent Attendance</span>
                    <a href="<?php echo SITE_URL; ?>/attendance/index.php" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $recentAttendance->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                        <td><?php echo formatDate($row['attendance_date']); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo strtolower($row['attendance_status']); ?>">
                                                <?php echo $row['attendance_status']; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-pc"></i> Recent Assets</span>
                    <a href="<?php echo SITE_URL; ?>/assets/index.php" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Asset</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $recentAssets->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['asset_name']); ?></td>
                                        <td><?php echo $row['asset_type']; ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo strtolower($row['status']); ?>">
                                                <?php echo $row['status']; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-people"></i> Recent Employees</span>
                    <a href="<?php echo SITE_URL; ?>/employees/index.php" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Department</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $recentEmployees->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                        <td><?php echo $row['department']; ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo strtolower($row['status']); ?>">
                                                <?php echo $row['status']; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
