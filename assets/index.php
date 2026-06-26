<?php
$pageTitle = 'IT Asset Inventory';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $db->prepare("DELETE FROM assets WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        setFlashMessage('success', 'Asset deleted successfully.');
    } else {
        setFlashMessage('danger', 'Error deleting asset.');
    }
    header('Location: index.php');
    exit();
}

// Handle unassign
if (isset($_GET['unassign'])) {
    $id = intval($_GET['unassign']);
    $stmt = $db->prepare("UPDATE assets SET assigned_employee_id = NULL WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        setFlashMessage('success', 'Asset unassigned successfully.');
    } else {
        setFlashMessage('danger', 'Error unassigning asset.');
    }
    header('Location: index.php');
    exit();
}

// Search and filter
$search = sanitizeInput($_GET['search'] ?? '');
$assetType = sanitizeInput($_GET['asset_type'] ?? '');
$status = sanitizeInput($_GET['status'] ?? '');

// Build query
$where = ["1=1"];
$params = [];
$types = "";

if (!empty($search)) {
    $where[] = "(asset_name LIKE ? OR asset_code LIKE ? OR serial_number LIKE ?)";
    $searchParam = "%$search%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
    $types .= "sss";
}

if (!empty($assetType)) {
    $where[] = "asset_type = ?";
    $params[] = $assetType;
    $types .= "s";
}

if (!empty($status)) {
    $where[] = "status = ?";
    $params[] = $status;
    $types .= "s";
}

$whereClause = implode(" AND ", $where);

// Get total records
$countQuery = "SELECT COUNT(*) as total FROM assets WHERE $whereClause";
$stmt = $db->prepare($countQuery);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$totalRecords = $stmt->get_result()->fetch_assoc()['total'];

// Pagination
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage = RECORDS_PER_PAGE;
$offset = ($page - 1) * $perPage;
$totalPages = ceil($totalRecords / $perPage);

// Get assets
$query = "SELECT a.*, e.full_name as assigned_to, e.employee_code 
          FROM assets a 
          LEFT JOIN employees e ON a.assigned_employee_id = e.id 
          WHERE $whereClause 
          ORDER BY a.created_at DESC LIMIT ? OFFSET ?";
$stmt = $db->prepare($query);
$params[] = $perPage;
$params[] = $offset;
$types .= "ii";
$stmt->bind_param($types, ...$params);
$stmt->execute();
$assets = $stmt->get_result();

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
        <h1 class="h3 mb-0">IT Asset Inventory</h1>
        <a href="add.php" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Asset
        </a>
    </div>
    
    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <form method="GET" class="row g-2">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" placeholder="Search assets..." 
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-md-3">
                            <select name="asset_type" class="form-select">
                                <option value="">All Types</option>
                                <option value="Computer" <?php echo $assetType === 'Computer' ? 'selected' : ''; ?>>Computer</option>
                                <option value="Printer" <?php echo $assetType === 'Printer' ? 'selected' : ''; ?>>Printer</option>
                                <option value="Network Device" <?php echo $assetType === 'Network Device' ? 'selected' : ''; ?>>Network Device</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">All Status</option>
                                <option value="Active" <?php echo $status === 'Active' ? 'selected' : ''; ?>>Active</option>
                                <option value="Maintenance" <?php echo $status === 'Maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                                <option value="Retired" <?php echo $status === 'Retired' ? 'selected' : ''; ?>>Retired</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search"></i> Search
                            </button>
                        </div>
                    </form>
                </div>
                <div class="col-md-4 text-end">
                    <a href="index.php" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Clear Filters
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Asset Code</th>
                            <th>Asset Name</th>
                            <th>Type</th>
                            <th>Serial Number</th>
                            <th>Assigned To</th>
                            <th>Purchase Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($assets->num_rows > 0): ?>
                            <?php while ($asset = $assets->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($asset['asset_code']); ?></td>
                                    <td><?php echo htmlspecialchars($asset['asset_name']); ?></td>
                                    <td><?php echo $asset['asset_type']; ?></td>
                                    <td><?php echo htmlspecialchars($asset['serial_number'] ?? 'N/A'); ?></td>
                                    <td>
                                        <?php if ($asset['assigned_to']): ?>
                                            <?php echo htmlspecialchars($asset['assigned_to']); ?>
                                            <?php if ($asset['assigned_employee_id']): ?>
                                                <a href="index.php?unassign=<?php echo $asset['id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger ms-1" title="Unassign">
                                                    <i class="bi bi-x-circle"></i>
                                                </a>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <a href="assign.php?id=<?php echo $asset['id']; ?>" 
                                               class="btn btn-sm btn-outline-primary" title="Assign">
                                                <i class="bi bi-person-plus"></i> Assign
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $asset['purchase_date'] ? formatDate($asset['purchase_date']) : 'N/A'; ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo strtolower($asset['status']); ?>">
                                            <?php echo $asset['status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="view.php?id=<?php echo $asset['id']; ?>" 
                                           class="btn btn-sm btn-info" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="edit.php?id=<?php echo $asset['id']; ?>" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="index.php?delete=<?php echo $asset['id']; ?>" 
                                           class="btn btn-sm btn-danger btn-delete" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">No assets found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <span>Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $perPage, $totalRecords); ?> of <?php echo $totalRecords; ?> entries</span>
                <?php if ($totalPages > 1): ?>
                    <nav>
                        <ul class="pagination mb-0">
                            <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&asset_type=<?php echo urlencode($assetType); ?>&status=<?php echo urlencode($status); ?>">Previous</a>
                            </li>
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&asset_type=<?php echo urlencode($assetType); ?>&status=<?php echo urlencode($status); ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                            <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&asset_type=<?php echo urlencode($assetType); ?>&status=<?php echo urlencode($status); ?>">Next</a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
