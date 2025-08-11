-- Insert sample data for testing

-- First, insert roles
INSERT INTO roles (name) VALUES
('Admin'),
('General Director'),
('Department Director'),
('Team Leader'),
('Employee');

-- Insert departments
INSERT INTO departments (name) VALUES
('Finance'),
('Human Resources'),
('IT'),
('Operations');

-- Insert teams
INSERT INTO teams (department_id, name) VALUES
(1, 'Finance Team A'),
(1, 'Finance Team B'),
(3, 'IT Support'),
(3, 'IT Development'),
(4, 'Operations Team A');

-- Insert sample users (password is "password123" for all)
INSERT INTO users (name, email, password, role_id, department_id, team_id, is_active) VALUES
('System Admin', 'admin@raportet.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, NULL, NULL, 1),
('John Director', 'director@raportet.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, NULL, NULL, 1),
('Jane Finance', 'finance.director@raportet.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 1, NULL, 1),
('Bob Leader', 'team.leader@raportet.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 4, 1, 1, 1),
('Alice Employee', 'alice@raportet.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 5, 1, 1, 1),
('Charlie IT', 'charlie@raportet.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 5, 3, 3, 1);

-- Insert sample reports
INSERT INTO reports (user_id, team_id, department_id, type, title, content, status) VALUES
(5, 1, 1, 'daily', 'Daily Finance Report - Aug 8', 'Today we processed 15 transactions totaling $50,000. All accounts are balanced.', 'submitted'),
(6, 3, 3, 'weekly', 'IT Weekly Status', 'Completed server maintenance. All systems running normally. Updated 3 software packages.', 'reviewed'),
(5, 1, 1, 'monthly', 'Monthly Budget Review', 'Budget analysis for July shows we are 5% under projected expenses.', 'approved');
