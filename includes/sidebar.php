<div class="sidebar">
    <div class="sidebar-brand">
        <a href="<?php echo SITE_URL; ?>/dashboard/index.php">
            <img src="<?php echo SITE_URL; ?>/logo.png" alt="Logo" class="sidebar-logo">
            <span><?php echo SITE_NAME; ?></span>
        </a>
    </div>
    
    <ul class="sidebar-nav">
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' && dirname($_SERVER['PHP_SELF']) == '/dashboard' ? 'active' : ''; ?>" 
               href="<?php echo SITE_URL; ?>/dashboard/index.php">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </li>
        
        <li class="nav-item">
            <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], '/employees/') !== false ? 'active' : ''; ?>" 
               href="<?php echo SITE_URL; ?>/employees/index.php">
                <i class="bi bi-people"></i>
                <span>Employees</span>
            </a>
        </li>
        
        <li class="nav-item">
            <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], '/assets/') !== false ? 'active' : ''; ?>" 
               href="<?php echo SITE_URL; ?>/assets/index.php">
                <i class="bi bi-pc"></i>
                <span>Assets</span>
            </a>
        </li>
        
        <li class="nav-item">
            <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], '/attendance/') !== false ? 'active' : ''; ?>" 
               href="<?php echo SITE_URL; ?>/attendance/index.php">
                <i class="bi bi-calendar-check"></i>
                <span>Attendance</span>
            </a>
        </li>
        
        <li class="nav-item">
            <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], '/reports/') !== false ? 'active' : ''; ?>" 
               href="<?php echo SITE_URL; ?>/reports/index.php">
                <i class="bi bi-file-earmark-bar-graph"></i>
                <span>Reports</span>
            </a>
        </li>
    </ul>
    
    <div class="sidebar-footer">
        <div class="user-info">
            <i class="bi bi-person-circle"></i>
            <div>
                <div class="user-name"><?php echo htmlspecialchars($_SESSION['full_name']); ?></div>
                <div class="user-role"><?php echo ucfirst($_SESSION['role']); ?></div>
            </div>
        </div>
        <a href="<?php echo SITE_URL; ?>/logout.php" class="btn btn-logout">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</div>
