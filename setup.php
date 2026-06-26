<?php
// Database Setup Script
// This script will create the database and import the schema

echo "<h2>Company Management System - Database Setup</h2>";

// Database configuration
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'company_management';

// Step 1: Create database connection without database name
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("<p style='color: red;'>Connection failed: " . $conn->connect_error . "</p>");
}

echo "<p style='color: green;'>✓ Connected to MySQL server</p>";

// Step 2: Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn->query($sql) === TRUE) {
    echo "<p style='color: green;'>✓ Database '$dbname' created or already exists</p>";
} else {
    die("<p style='color: red;'>Error creating database: " . $conn->error . "</p>");
}

// Step 3: Select the database
$conn->select_db($dbname);
echo "<p style='color: green;'>✓ Database selected</p>";

// Step 4: Create tables
$tables = [
    "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        role ENUM('admin', 'manager', 'user') DEFAULT 'admin',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE IF NOT EXISTS employees (
        id INT AUTO_INCREMENT PRIMARY KEY,
        employee_code VARCHAR(20) UNIQUE NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        phone VARCHAR(20),
        department VARCHAR(50) NOT NULL,
        position VARCHAR(50) NOT NULL,
        status ENUM('active', 'inactive', 'terminated') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_employee_code (employee_code),
        INDEX idx_department (department),
        INDEX idx_status (status)
    )",
    
    "CREATE TABLE IF NOT EXISTS assets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        asset_code VARCHAR(20) UNIQUE NOT NULL,
        asset_name VARCHAR(100) NOT NULL,
        asset_type ENUM('Computer', 'Printer', 'Network Device') NOT NULL,
        serial_number VARCHAR(50) UNIQUE,
        assigned_employee_id INT,
        purchase_date DATE,
        status ENUM('Active', 'Maintenance', 'Retired') DEFAULT 'Active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (assigned_employee_id) REFERENCES employees(id) ON DELETE SET NULL,
        INDEX idx_asset_code (asset_code),
        INDEX idx_asset_type (asset_type),
        INDEX idx_status (status),
        INDEX idx_assigned_employee (assigned_employee_id)
    )",
    
    "CREATE TABLE IF NOT EXISTS attendance (
        id INT AUTO_INCREMENT PRIMARY KEY,
        employee_id INT NOT NULL,
        attendance_date DATE NOT NULL,
        check_in TIME,
        check_out TIME,
        attendance_status ENUM('Present', 'Absent', 'Late') DEFAULT 'Present',
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
        UNIQUE KEY unique_attendance (employee_id, attendance_date),
        INDEX idx_employee_id (employee_id),
        INDEX idx_attendance_date (attendance_date),
        INDEX idx_attendance_status (attendance_status)
    )"
];

foreach ($tables as $tableSql) {
    if ($conn->query($tableSql) === TRUE) {
        echo "<p style='color: green;'>✓ Table created successfully</p>";
    } else {
        echo "<p style='color: red;'>Error creating table: " . $conn->error . "</p>";
    }
}

// Step 5: Insert default admin user
// Password: admin123 (hashed)
$adminPassword = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
$checkAdmin = "SELECT id FROM users WHERE username = 'admin'";
$result = $conn->query($checkAdmin);

if ($result->num_rows == 0) {
    $insertAdmin = "INSERT INTO users (username, password, email, full_name, role) VALUES 
                    ('admin', '$adminPassword', 'admin@company.com', 'System Administrator', 'admin')";
    
    if ($conn->query($insertAdmin) === TRUE) {
        echo "<p style='color: green;'>✓ Default admin user created (username: admin, password: admin123)</p>";
    } else {
        echo "<p style='color: red;'>Error creating admin user: " . $conn->error . "</p>";
    }
} else {
    echo "<p style='color: orange;'>⚠ Admin user already exists</p>";
}

// Step 6: Insert sample data (optional)
$sampleData = [
    "INSERT INTO employees (employee_code, full_name, email, phone, department, position, status) VALUES
    ('EMP001', 'John Smith', 'john.smith@company.com', '555-0101', 'IT', 'Software Developer', 'active'),
    ('EMP002', 'Jane Doe', 'jane.doe@company.com', '555-0102', 'HR', 'HR Manager', 'active'),
    ('EMP003', 'Michael Johnson', 'michael.j@company.com', '555-0103', 'Finance', 'Accountant', 'active')
    ON DUPLICATE KEY UPDATE employee_code=employee_code",
    
    "INSERT INTO assets (asset_code, asset_name, asset_type, serial_number, assigned_employee_id, purchase_date, status) VALUES
    ('AST001', 'Dell Latitude 5520', 'Computer', 'DELL-2023-001', 1, '2023-01-15', 'Active'),
    ('AST002', 'HP LaserJet Pro M404dn', 'Printer', 'HP-PRINT-001', NULL, '2023-02-20', 'Active'),
    ('AST003', 'Cisco Catalyst 2960', 'Network Device', 'CISCO-SW-001', NULL, '2023-03-10', 'Active')
    ON DUPLICATE KEY UPDATE asset_code=asset_code"
];

foreach ($sampleData as $dataSql) {
    if ($conn->query($dataSql) === TRUE) {
        echo "<p style='color: green;'>✓ Sample data inserted</p>";
    } else {
        echo "<p style='color: orange;'>⚠ Sample data may already exist: " . $conn->error . "</p>";
    }
}

$conn->close();

echo "<h3 style='color: green;'>✅ Database Setup Complete!</h3>";
echo "<p><a href='login.php' style='text-decoration: none; padding: 10px 20px; background: #007bff; color: white; border-radius: 5px;'>Go to Login Page</a></p>";
echo "<p><strong>Login Credentials:</strong><br>Username: admin<br>Password: admin123</p>";
?>
