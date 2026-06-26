# Company Management System

A comprehensive, production-quality Company Management System built with PHP 8+, MySQL, HTML5, CSS3, JavaScript, and Bootstrap 5. This system provides complete CRUD operations for employee management, IT asset inventory, attendance tracking, and reporting.

## Features

### Core Modules
- **Employee Directory**: Complete employee management with profiles, search, filtering, and department organization
- **IT Asset Inventory**: Track computers, printers, and network devices with assignment capabilities
- **Attendance Management**: Daily attendance tracking with check-in/check-out functionality
- **Dashboard**: Real-time statistics and overview of all system modules
- **Reporting Module**: Generate comprehensive reports with CSV export and print functionality

### Key Features
- Secure authentication system with session management
- Responsive Bootstrap 5 design
- SQL injection prevention with prepared statements
- XSS protection with input sanitization
- Pagination for large datasets
- Advanced search and filtering
- CSV export for all reports
- Print-friendly report layouts
- Modal confirmations for destructive actions
- Real-time statistics dashboard

## Requirements

- PHP 8.0 or higher
- MySQL 5.7 or higher / MariaDB 10.2 or higher
- Web server (Apache, Nginx, or IIS)
- Modern web browser (Chrome, Firefox, Edge, Safari)

## Installation

### 1. Database Setup

#### Create Database
```sql
CREATE DATABASE company_management;
```

#### Import Schema
Run the provided SQL script to create tables:
```bash
mysql -u root -p company_management < database_schema.sql
```

#### Import Sample Data (Optional)
```bash
mysql -u root -p company_management < seed_data.sql
```

### 2. Configuration

#### Update Database Configuration
Edit `config/config.php` and update your database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
define('DB_NAME', 'company_management');
```

#### Update Site URL
Edit `config/config.php` and update the site URL:

```php
define('SITE_URL', 'http://localhost/company-management');
```

### 3. Web Server Configuration

#### Apache
Ensure mod_rewrite is enabled and create a `.htaccess` file:

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
```

#### Nginx
Configure your server to point to the project directory.

### 4. File Permissions

Ensure the web server has write permissions for the following directories:
- `uploads/` (if you plan to add file upload functionality)

```bash
chmod 755 uploads/
```

### 5. Access the Application

Open your web browser and navigate to:
```
http://localhost/company-management
```

## Default Login Credentials

- **Username**: `admin`
- **Password**: `admin123`

⚠️ **Important**: Change the default password after first login!

## Project Structure

```
/company-management
├── config/
│   ├── config.php          # Main configuration file
│   └── database.php        # Database connection class
├── includes/
│   ├── auth.php            # Authentication and security functions
│   ├── header.php          # HTML header and session check
│   ├── footer.php          # HTML footer
│   ├── navbar.php          # Top navigation bar
│   └── sidebar.php         # Sidebar navigation
├── dashboard/
│   └── index.php           # Main dashboard with statistics
├── employees/
│   ├── index.php           # Employee list with search/filter
│   ├── add.php             # Add new employee
│   ├── edit.php            # Edit employee
│   └── view.php            # Employee profile
├── assets/
│   ├── index.php           # Asset list with search/filter
│   ├── add.php             # Add new asset
│   ├── edit.php            # Edit asset
│   ├── view.php            # Asset details
│   └── assign.php          # Assign asset to employee
├── attendance/
│   ├── index.php           # Attendance list with search/filter
│   ├── add.php             # Record attendance
│   ├── edit.php            # Edit attendance
│   └── view.php            # Attendance details
├── reports/
│   ├── index.php           # Reports menu
│   ├── employee_report.php         # Employee directory report
│   ├── department_report.php       # Department-wise report
│   ├── asset_report.php           # Asset inventory report
│   ├── attendance_report.php      # Attendance report with filters
│   ├── monthly_attendance.php     # Monthly attendance summary
│   └── summary_report.php         # System summary report
├── assets/
│   ├── css/
│   │   └── style.css       # Custom styles
│   ├── js/
│   │   └── main.js        # JavaScript functionality
│   └── images/             # Image assets
├── uploads/                # File upload directory
├── database_schema.sql     # Database schema
├── seed_data.sql           # Sample data
├── login.php               # Login page
├── logout.php              # Logout handler
├── index.php               # Redirect to login
└── README.md               # This file
```

## Database Schema

### Users Table
Authentication and user management
- `id` (Primary Key)
- `username` (Unique)
- `password` (Hashed)
- `email` (Unique)
- `full_name`
- `role` (admin, manager, user)

### Employees Table
Employee directory
- `id` (Primary Key)
- `employee_code` (Unique)
- `full_name`
- `email` (Unique)
- `phone`
- `department`
- `position`
- `status` (active, inactive, terminated)

### Assets Table
IT asset inventory
- `id` (Primary Key)
- `asset_code` (Unique)
- `asset_name`
- `asset_type` (Computer, Printer, Network Device)
- `serial_number` (Unique)
- `assigned_employee_id` (Foreign Key)
- `purchase_date`
- `status` (Active, Maintenance, Retired)

### Attendance Table
Attendance tracking
- `id` (Primary Key)
- `employee_id` (Foreign Key)
- `attendance_date`
- `check_in`
- `check_out`
- `attendance_status` (Present, Absent, Late)
- `notes`

## Security Features

- **Prepared Statements**: All database queries use MySQLi prepared statements
- **Input Sanitization**: All user inputs are sanitized before processing
- **XSS Protection**: Output is properly escaped using htmlspecialchars
- **Session Management**: Secure session handling with regeneration
- **Password Hashing**: Passwords are hashed using bcrypt
- **CSRF Protection**: CSRF tokens for form submissions
- **Authentication Check**: All protected pages require login
- **SQL Injection Prevention**: Parameterized queries throughout

## Usage Guide

### Employee Management

1. **Add Employee**: Navigate to Employees → Add Employee
2. **Edit Employee**: Click the pencil icon on any employee record
3. **View Profile**: Click the eye icon to see employee details and assigned assets
4. **Delete Employee**: Click the trash icon (with confirmation)
5. **Search**: Use the search bar to find employees by name, code, or email
6. **Filter**: Filter by department or status

### Asset Management

1. **Add Asset**: Navigate to Assets → Add Asset
2. **Assign Asset**: Click "Assign" on an unassigned asset
3. **Unassign Asset**: Click the "X" button next to assigned employee
4. **Edit Asset**: Click the pencil icon on any asset record
5. **Delete Asset**: Click the trash icon (with confirmation)
6. **Search**: Search by asset name, code, or serial number
7. **Filter**: Filter by asset type or status

### Attendance Management

1. **Record Attendance**: Navigate to Attendance → Record Attendance
2. **Edit Attendance**: Click the pencil icon on any attendance record
3. **View Details**: Click the eye icon to see attendance details
4. **Delete Record**: Click the trash icon (with confirmation)
5. **Filter**: Filter by date range and attendance status

### Reports

1. **Employee Report**: Complete employee directory with export options
2. **Department Report**: Employees grouped by department
3. **Asset Report**: Complete asset inventory with assignments
4. **Attendance Report**: Filterable attendance records
5. **Monthly Attendance**: Monthly summary with attendance rates
6. **Summary Report**: Overall system statistics

All reports support:
- **Print**: Click the Print button for print-friendly layout
- **Export CSV**: Click Export CSV to download data

## Customization

### Change Site Name
Edit `config/config.php`:
```php
define('SITE_NAME', 'Your Company Name');
```

### Change Records Per Page
Edit `config/config.php`:
```php
define('RECORDS_PER_PAGE', 20);
```

### Modify Timezone
Edit `config/config.php`:
```php
date_default_timezone_set('America/New_York');
```

### Customize Colors
Edit `assets/css/style.css` and modify the CSS variables:
```css
:root {
    --primary-color: #4e73df;
    --secondary-color: #858796;
    /* ... other colors */
}
```

## Troubleshooting

### Database Connection Error
- Verify database credentials in `config/config.php`
- Ensure MySQL server is running
- Check database exists and user has proper permissions

### Login Not Working
- Verify admin user exists in database
- Check session configuration in PHP
- Ensure cookies are enabled in browser

### Page Not Found (404)
- Verify web server configuration
- Check file permissions
- Ensure mod_rewrite is enabled (Apache)

### CSV Export Not Working
- Check if headers are being sent before export
- Verify output buffering is not interfering
- Ensure proper file permissions

## Development

### Adding New Modules

1. Create directory in project root
2. Create CRUD files (index.php, add.php, edit.php, view.php)
3. Include header and sidebar in each file
4. Use prepared statements for all database operations
5. Follow existing code patterns and conventions

### Code Standards

- Use prepared statements for all database queries
- Sanitize all user inputs
- Escape all output
- Follow existing naming conventions
- Add comments for complex logic
- Use meaningful variable names

## License

This project is provided as-is for educational and commercial use.

## Support

For issues, questions, or contributions, please refer to the project documentation or contact the development team.

## Credits

Built with:
- PHP 8+
- MySQL/MariaDB
- Bootstrap 5
- Bootstrap Icons
- Vanilla JavaScript

## Version History

- **v1.0.0** - Initial release with all core modules
  - Employee Management
  - IT Asset Inventory
  - Attendance Tracking
  - Dashboard
  - Reporting Module
  - Authentication System
