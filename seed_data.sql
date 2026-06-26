-- Sample Data for Company Management System
-- Database: company_management

USE company_management;

-- Insert sample employees
INSERT INTO employees (employee_code, full_name, email, phone, department, position, status) VALUES
('EMP001', 'John Smith', 'john.smith@company.com', '555-0101', 'IT', 'Software Developer', 'active'),
('EMP002', 'Jane Doe', 'jane.doe@company.com', '555-0102', 'HR', 'HR Manager', 'active'),
('EMP003', 'Michael Johnson', 'michael.j@company.com', '555-0103', 'Finance', 'Accountant', 'active'),
('EMP004', 'Emily Brown', 'emily.b@company.com', '555-0104', 'IT', 'System Administrator', 'active'),
('EMP005', 'David Wilson', 'david.w@company.com', '555-0105', 'Marketing', 'Marketing Manager', 'active'),
('EMP006', 'Sarah Davis', 'sarah.d@company.com', '555-0106', 'IT', 'Network Engineer', 'active'),
('EMP007', 'Robert Miller', 'robert.m@company.com', '555-0107', 'Finance', 'Financial Analyst', 'active'),
('EMP008', 'Lisa Anderson', 'lisa.a@company.com', '555-0108', 'HR', 'HR Specialist', 'active'),
('EMP009', 'James Taylor', 'james.t@company.com', '555-0109', 'Marketing', 'Content Writer', 'active'),
('EMP010', 'Jennifer Thomas', 'jennifer.t@company.com', '555-0110', 'IT', 'QA Engineer', 'active')
ON DUPLICATE KEY UPDATE employee_code=employee_code;

-- Insert sample assets
INSERT INTO assets (asset_code, asset_name, asset_type, serial_number, assigned_employee_id, purchase_date, status) VALUES
('AST001', 'Dell Latitude 5520', 'Computer', 'DELL-2023-001', 1, '2023-01-15', 'Active'),
('AST002', 'HP LaserJet Pro M404dn', 'Printer', 'HP-PRINT-001', NULL, '2023-02-20', 'Active'),
('AST003', 'Cisco Catalyst 2960', 'Network Device', 'CISCO-SW-001', 4, '2023-03-10', 'Active'),
('AST004', 'Lenovo ThinkPad X1', 'Computer', 'LENOVO-2023-001', 2, '2023-04-05', 'Active'),
('AST005', 'Canon imageCLASS MF244dw', 'Printer', 'CANON-PRINT-001', NULL, '2023-05-12', 'Active'),
('AST006', 'HP EliteBook 840', 'Computer', 'HP-2023-001', 3, '2023-06-18', 'Active'),
('AST007', 'Netgear GS724T', 'Network Device', 'NETGEAR-SW-001', 6, '2023-07-22', 'Active'),
('AST008', 'Dell OptiPlex 7090', 'Computer', 'DELL-2023-002', 5, '2023-08-30', 'Active'),
('AST009', 'Brother HL-L5100DN', 'Printer', 'BROTHER-PRINT-001', NULL, '2023-09-15', 'Maintenance'),
('AST010', 'MacBook Pro 14"', 'Computer', 'APPLE-2023-001', 7, '2023-10-20', 'Active'),
('AST011', 'Cisco Router 2901', 'Network Device', 'CISCO-RT-001', 6, '2023-11-25', 'Active'),
('AST012', 'HP Pavilion Desktop', 'Computer', 'HP-2023-002', 8, '2023-12-10', 'Active')
ON DUPLICATE KEY UPDATE asset_code=asset_code;

-- Insert sample attendance records for current month
INSERT INTO attendance (employee_id, attendance_date, check_in, check_out, attendance_status) VALUES
(1, CURDATE(), '08:45:00', '17:30:00', 'Present'),
(2, CURDATE(), '09:00:00', '17:45:00', 'Present'),
(3, CURDATE(), '08:30:00', '17:00:00', 'Present'),
(4, CURDATE(), '09:15:00', '17:30:00', 'Late'),
(5, CURDATE(), '08:50:00', '17:20:00', 'Present'),
(6, CURDATE(), '09:05:00', '17:35:00', 'Present'),
(7, CURDATE(), '08:40:00', '17:10:00', 'Present'),
(8, CURDATE(), '09:00:00', '17:30:00', 'Present'),
(9, CURDATE(), '08:55:00', '17:25:00', 'Present'),
(10, CURDATE(), NULL, NULL, 'Absent')
ON DUPLICATE KEY UPDATE employee_id=employee_id;

-- Insert attendance records for yesterday
INSERT INTO attendance (employee_id, attendance_date, check_in, check_out, attendance_status) VALUES
(1, DATE_SUB(CURDATE(), INTERVAL 1 DAY), '08:50:00', '17:35:00', 'Present'),
(2, DATE_SUB(CURDATE(), INTERVAL 1 DAY), '09:10:00', '17:40:00', 'Late'),
(3, DATE_SUB(CURDATE(), INTERVAL 1 DAY), '08:35:00', '17:05:00', 'Present'),
(4, DATE_SUB(CURDATE(), INTERVAL 1 DAY), '08:45:00', '17:30:00', 'Present'),
(5, DATE_SUB(CURDATE(), INTERVAL 1 DAY), '09:00:00', '17:30:00', 'Present'),
(6, DATE_SUB(CURDATE(), INTERVAL 1 DAY), '08:55:00', '17:25:00', 'Present'),
(7, DATE_SUB(CURDATE(), INTERVAL 1 DAY), '09:20:00', '17:30:00', 'Late'),
(8, DATE_SUB(CURDATE(), INTERVAL 1 DAY), '08:40:00', '17:15:00', 'Present'),
(9, DATE_SUB(CURDATE(), INTERVAL 1 DAY), '09:05:00', '17:35:00', 'Present'),
(10, DATE_SUB(CURDATE(), INTERVAL 1 DAY), '08:50:00', '17:20:00', 'Present')
ON DUPLICATE KEY UPDATE employee_id=employee_id;
