-- Enhanced Government Reporting System Database Structure

-- Drop existing tables if they exist
DROP TABLE IF EXISTS report_attachments;
DROP TABLE IF EXISTS reports;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS departments;
DROP TABLE IF EXISTS ministries;
DROP TABLE IF EXISTS roles;

-- Create roles table
CREATE TABLE roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create ministries/agencies table
CREATE TABLE ministries (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(10) NOT NULL UNIQUE,
    description TEXT,
    director_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create departments table
CREATE TABLE departments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    ministry_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(20) NOT NULL,
    description TEXT,
    director_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (ministry_id) REFERENCES ministries(id) ON DELETE CASCADE,
    UNIQUE KEY unique_dept_code (ministry_id, code)
);

-- Create users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT NOT NULL,
    ministry_id INT NOT NULL,
    department_id INT NULL,
    employee_id VARCHAR(20) NULL UNIQUE,
    phone VARCHAR(20) NULL,
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id),
    FOREIGN KEY (ministry_id) REFERENCES ministries(id),
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
);

-- Create reports table
CREATE TABLE reports (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    ministry_id INT NOT NULL,
    department_id INT NULL,
    type ENUM('daily', 'weekly', 'monthly', 'custom') NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    status ENUM('draft', 'submitted', 'reviewed', 'approved', 'rejected', 'needs_revision') DEFAULT 'submitted',
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    report_date DATE NOT NULL,
    period_start DATE NULL,
    period_end DATE NULL,
    
    -- Review/Approval tracking
    reviewed_by INT NULL,
    reviewed_at TIMESTAMP NULL,
    review_comments TEXT NULL,
    
    approved_by INT NULL,
    approved_at TIMESTAMP NULL,
    approval_comments TEXT NULL,
    
    rejected_by INT NULL,
    rejected_at TIMESTAMP NULL,
    rejection_reason TEXT NULL,
    
    -- Metadata
    is_confidential BOOLEAN DEFAULT FALSE,
    tags JSON NULL,
    version INT DEFAULT 1,
    parent_report_id INT NULL, -- For revisions
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (ministry_id) REFERENCES ministries(id),
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL,
    FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (rejected_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (parent_report_id) REFERENCES reports(id) ON DELETE SET NULL,
    
    INDEX idx_report_date (report_date),
    INDEX idx_ministry_dept (ministry_id, department_id),
    INDEX idx_status (status),
    INDEX idx_type (type),
    INDEX idx_user_date (user_id, report_date)
);

-- Create report attachments table
CREATE TABLE report_attachments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    report_id INT NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    stored_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size INT NOT NULL,
    mime_type VARCHAR(100) NOT NULL,
    uploaded_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (report_id) REFERENCES reports(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id)
);

-- Add foreign key constraints for directors
ALTER TABLE ministries ADD FOREIGN KEY (director_id) REFERENCES users(id) ON DELETE SET NULL;
ALTER TABLE departments ADD FOREIGN KEY (director_id) REFERENCES users(id) ON DELETE SET NULL;

-- Insert roles
INSERT INTO roles (name, description) VALUES
('Admin', 'System administrator with full access'),
('Ministry Director', 'Director of Ministry/Agency with full ministry access'),
('Department Director', 'Director of Department with department-level access'),
('Team Leader', 'Team leader with department employee access'),
('Employee', 'Regular employee with personal access only');

-- Insert sample ministries
INSERT INTO ministries (name, code, description) VALUES
('Ministry of Finance', 'MOF', 'Responsible for government finances and economic policy'),
('Ministry of Education', 'MOE', 'Responsible for education policy and administration'),
('Ministry of Health', 'MOH', 'Responsible for healthcare policy and public health'),
('Ministry of Technology', 'MOT', 'Responsible for digital transformation and IT infrastructure');

-- Insert sample departments
INSERT INTO departments (ministry_id, name, code, description) VALUES
-- Ministry of Finance departments
(1, 'Budget Planning', 'BP', 'Responsible for government budget planning and allocation'),
(1, 'Tax Administration', 'TA', 'Responsible for tax collection and compliance'),
(1, 'Treasury Operations', 'TO', 'Responsible for government treasury operations'),

-- Ministry of Education departments
(2, 'Primary Education', 'PE', 'Responsible for primary education administration'),
(2, 'Higher Education', 'HE', 'Responsible for university and college oversight'),
(2, 'Curriculum Development', 'CD', 'Responsible for educational curriculum design'),

-- Ministry of Health departments
(3, 'Public Health', 'PH', 'Responsible for public health initiatives'),
(3, 'Hospital Administration', 'HA', 'Responsible for hospital management'),
(3, 'Health Policy', 'HP', 'Responsible for healthcare policy development'),

-- Ministry of Technology departments
(4, 'Digital Infrastructure', 'DI', 'Responsible for government IT infrastructure'),
(4, 'Cybersecurity', 'CS', 'Responsible for government cybersecurity'),
(4, 'Digital Services', 'DS', 'Responsible for citizen digital services');

-- Insert sample users with proper hierarchy
INSERT INTO users (name, email, password, role_id, ministry_id, department_id, employee_id, phone) VALUES
-- System Admin
('System Administrator', 'admin@gov.agency', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 1, NULL, 'ADM001', '+1234567890'),

-- Ministry Directors
('Dr. Sarah Johnson', 'director@finance.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 1, NULL, 'MOF001', '+1234567891'),
('Prof. Michael Chen', 'director@education.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 2, NULL, 'MOE001', '+1234567892'),
('Dr. Lisa Rodriguez', 'director@health.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 3, NULL, 'MOH001', '+1234567893'),
('James Thompson', 'director@technology.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 4, NULL, 'MOT001', '+1234567894'),

-- Department Directors
('Robert Williams', 'budget.director@finance.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 1, 1, 'MOF101', '+1234567895'),
('Maria Garcia', 'tax.director@finance.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 1, 2, 'MOF102', '+1234567896'),
('David Brown', 'treasury.director@finance.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 1, 3, 'MOF103', '+1234567897'),

-- Team Leaders
('Jennifer Davis', 'budget.team1@finance.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 4, 1, 1, 'MOF201', '+1234567898'),
('Thomas Wilson', 'tax.team1@finance.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 4, 1, 2, 'MOF202', '+1234567899'),
('Amanda Miller', 'treasury.team1@finance.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 4, 1, 3, 'MOF203', '+1234567800'),

-- Employees
('John Anderson', 'john.anderson@finance.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 5, 1, 1, 'MOF301', '+1234567801'),
('Sarah Taylor', 'sarah.taylor@finance.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 5, 1, 1, 'MOF302', '+1234567802'),
('Mike Johnson', 'mike.johnson@finance.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 5, 1, 2, 'MOF303', '+1234567803'),
('Emily White', 'emily.white@finance.gov', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 5, 1, 2, 'MOF304', '+1234567804');

-- Update ministry and department directors
UPDATE ministries SET director_id = 2 WHERE id = 1; -- Finance
UPDATE ministries SET director_id = 3 WHERE id = 2; -- Education  
UPDATE ministries SET director_id = 4 WHERE id = 3; -- Health
UPDATE ministries SET director_id = 5 WHERE id = 4; -- Technology

UPDATE departments SET director_id = 6 WHERE id = 1; -- Budget Planning
UPDATE departments SET director_id = 7 WHERE id = 2; -- Tax Administration
UPDATE departments SET director_id = 8 WHERE id = 3; -- Treasury Operations

-- Insert sample reports
INSERT INTO reports (user_id, ministry_id, department_id, type, title, content, status, report_date, period_start, period_end) VALUES
-- Daily reports
(12, 1, 1, 'daily', 'Daily Budget Analysis - August 8, 2025', 'Processed 25 budget requests totaling $2.5M. Approved 20 requests, pending review on 5 high-value items. Cash flow remains stable.', 'approved', '2025-08-08', '2025-08-08', '2025-08-08'),
(13, 1, 1, 'daily', 'Daily Financial Operations', 'Completed reconciliation of departmental accounts. Identified discrepancy of $500 in petty cash - investigation initiated.', 'submitted', '2025-08-08', '2025-08-08', '2025-08-08'),
(14, 1, 2, 'daily', 'Tax Collection Daily Report', 'Collected $150K in various taxes. Processing 12 audit cases. Updated taxpayer database with 45 new registrations.', 'reviewed', '2025-08-08', '2025-08-08', '2025-08-08'),

-- Weekly reports
(9, 1, 1, 'weekly', 'Weekly Budget Performance Report', 'Budget utilization at 78% for the week. Departments are operating within allocated limits. Three emergency fund requests approved.', 'approved', '2025-08-08', '2025-08-02', '2025-08-08'),
(10, 1, 2, 'weekly', 'Tax Administration Weekly Summary', 'Tax compliance rate improved to 92%. Conducted 15 business audits. Recovered $75K in outstanding taxes.', 'reviewed', '2025-08-08', '2025-08-02', '2025-08-08'),

-- Monthly reports
(6, 1, NULL, 'monthly', 'Finance Ministry Monthly Overview - July 2025', 'Overall ministry performance exceeded targets. Revenue collection up 8% from previous month. Budget variance within acceptable limits.', 'approved', '2025-08-01', '2025-07-01', '2025-07-31'),
(7, 1, 2, 'monthly', 'Tax Department Monthly Report - July 2025', 'Tax collection reached $15.2M, exceeding target by 12%. Implemented new digital filing system with 95% adoption rate.', 'approved', '2025-08-01', '2025-07-01', '2025-07-31');

-- Create indexes for better performance
CREATE INDEX idx_users_ministry_dept ON users(ministry_id, department_id);
CREATE INDEX idx_reports_ministry_date ON reports(ministry_id, report_date);
CREATE INDEX idx_reports_dept_date ON reports(department_id, report_date);
CREATE INDEX idx_reports_user_type ON reports(user_id, type);
CREATE INDEX idx_reports_status_date ON reports(status, report_date);
