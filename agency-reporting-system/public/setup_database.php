<?php
// Database Setup and Migration Script
// Access this via: http://localhost:8000/setup_database.php

require_once '../src/config/database.php';

?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Setup - Agency Reporting System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }
        .container { background: white; padding: 20px; border-radius: 8px; max-width: 800px; }
        .success { color: green; background: #d4edda; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .error { color: red; background: #f8d7da; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .info { color: blue; background: #d1ecf1; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .warning { color: orange; background: #fff3cd; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin: 5px; }
        .button:hover { background: #0056b3; }
        .danger { background: #dc3545; }
        .danger:hover { background: #c82333; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 4px; overflow-x: auto; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 Database Setup - Agency Reporting System</h1>
        <p><strong>⚠️ WARNING:</strong> This will modify your database structure. Use only for initial setup!</p>
        
        <?php
        if (isset($_POST['action'])) {
            $action = $_POST['action'];
            
            try {
                switch ($action) {
                    case 'apply_migration':
                        echo "<h2>🔄 Applying Enhanced Database Structure...</h2>";
                        
                        // Read and execute the enhanced database script
                        $sql = file_get_contents('../enhanced_database.sql');
                        
                        // Execute the migration
                        $pdo->exec($sql);
                        
                        echo "<div class='success'>✓ Enhanced database structure applied successfully!</div>";
                        break;
                        
                    case 'insert_sample_data':
                        echo "<h2>📊 Inserting Sample Data...</h2>";
                        
                        // Sample ministries
                        $ministries = [
                            ['Ministry of Education, Science and Technology', 'MEST', 'Responsible for education policy and scientific research'],
                            ['Ministry of Health', 'MOH', 'Responsible for healthcare policy and public health'],
                            ['Ministry of Internal Affairs', 'MIA', 'Responsible for internal security and public safety'],
                            ['Ministry of Finance', 'MOF', 'Responsible for fiscal policy and budget management']
                        ];
                        
                        foreach ($ministries as $ministry) {
                            $stmt = $pdo->prepare("INSERT INTO ministries (name, code, description) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE name=VALUES(name)");
                            $stmt->execute($ministry);
                            echo "<div class='info'>✓ Added ministry: {$ministry[0]}</div>";
                        }
                        
                        // Sample departments
                        $departments = [
                            [1, 'Higher Education Department', 'HED', 'Manages universities and higher education institutions'],
                            [1, 'Primary Education Department', 'PED', 'Manages primary and secondary schools'],
                            [2, 'Public Health Department', 'PHD', 'Manages public health programs and policies'],
                            [2, 'Hospital Administration', 'HAD', 'Manages hospital operations and staff'],
                            [3, 'Border Police', 'BP', 'Manages border security and immigration'],
                            [3, 'Criminal Investigation', 'CI', 'Manages criminal investigations and law enforcement'],
                            [4, 'Budget Department', 'BD', 'Manages government budget and financial planning'],
                            [4, 'Tax Administration', 'TA', 'Manages tax collection and compliance']
                        ];
                        
                        foreach ($departments as $dept) {
                            $stmt = $pdo->prepare("INSERT INTO departments (ministry_id, name, code, description) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE name=VALUES(name)");
                            $stmt->execute($dept);
                            echo "<div class='info'>✓ Added department: {$dept[1]}</div>";
                        }
                        
                        // Sample users
                        $password = password_hash('password123', PASSWORD_DEFAULT);
                        $users = [
                            ['System Administrator', 'admin@raportet.com', $password, 1, 1, 1, 'EMP001'],
                            ['Ministry Director - Education', 'director.mest@raportet.com', $password, 2, 1, 1, 'EMP002'],
                            ['Department Director - Higher Ed', 'director.hed@raportet.com', $password, 3, 1, 1, 'EMP003'],
                            ['Team Leader - HED', 'leader.hed@raportet.com', $password, 4, 1, 1, 'EMP004'],
                            ['Employee - HED', 'employee.hed@raportet.com', $password, 5, 1, 1, 'EMP005'],
                            ['Ministry Director - Health', 'director.moh@raportet.com', $password, 2, 2, 3, 'EMP006'],
                            ['Department Director - Public Health', 'director.phd@raportet.com', $password, 3, 2, 3, 'EMP007'],
                            ['Employee - Public Health', 'employee.phd@raportet.com', $password, 5, 2, 3, 'EMP008']
                        ];
                        
                        foreach ($users as $user) {
                            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role_id, ministry_id, department_id, employee_id, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, 1) ON DUPLICATE KEY UPDATE name=VALUES(name)");
                            $stmt->execute($user);
                            echo "<div class='info'>✓ Added user: {$user[0]} ({$user[1]})</div>";
                        }
                        
                        echo "<div class='success'>✓ Sample data inserted successfully!</div>";
                        break;
                        
                    case 'reset_passwords':
                        echo "<h2>🔑 Resetting All Passwords...</h2>";
                        
                        $password = password_hash('password123', PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare("UPDATE users SET password = ?");
                        $stmt->execute([$password]);
                        
                        echo "<div class='success'>✓ All user passwords reset to 'password123'</div>";
                        break;
                }
                
            } catch (Exception $e) {
                echo "<div class='error'>❌ Error: " . $e->getMessage() . "</div>";
            }
        }
        
        // Check current database state
        try {
            echo "<h2>📋 Current Database Status:</h2>";
            
            // Check tables
            $stmt = $pdo->query("SHOW TABLES");
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            echo "<div class='info'><strong>Existing Tables:</strong> " . implode(', ', $tables) . "</div>";
            
            if (in_array('ministries', $tables)) {
                $stmt = $pdo->query("SELECT COUNT(*) FROM ministries");
                $count = $stmt->fetchColumn();
                echo "<div class='info'>Ministries: {$count} records</div>";
            }
            
            if (in_array('departments', $tables)) {
                $stmt = $pdo->query("SELECT COUNT(*) FROM departments");
                $count = $stmt->fetchColumn();
                echo "<div class='info'>Departments: {$count} records</div>";
            }
            
            if (in_array('users', $tables)) {
                $stmt = $pdo->query("SELECT COUNT(*) FROM users");
                $count = $stmt->fetchColumn();
                echo "<div class='info'>Users: {$count} records</div>";
            }
            
        } catch (Exception $e) {
            echo "<div class='error'>❌ Database connection error: " . $e->getMessage() . "</div>";
        }
        ?>
        
        <h2>🔧 Available Actions:</h2>
        
        <form method="post" style="margin: 10px 0;">
            <button type="submit" name="action" value="apply_migration" class="button" 
                    onclick="return confirm('This will apply the enhanced database structure. Continue?')">
                🗄️ Apply Enhanced Database Structure
            </button>
        </form>
        
        <form method="post" style="margin: 10px 0;">
            <button type="submit" name="action" value="insert_sample_data" class="button" 
                    onclick="return confirm('This will insert sample ministries, departments, and users. Continue?')">
                📊 Insert Sample Data
            </button>
        </form>
        
        <form method="post" style="margin: 10px 0;">
            <button type="submit" name="action" value="reset_passwords" class="button" 
                    onclick="return confirm('This will reset ALL user passwords to password123. Continue?')">
                🔑 Reset All Passwords
            </button>
        </form>
        
        <h2>🎯 After Setup:</h2>
        <div class="info">
            <strong>Login Credentials:</strong><br>
            Admin: admin@raportet.com / password123<br>
            Ministry Director: director.mest@raportet.com / password123<br>
            Department Director: director.hed@raportet.com / password123<br>
            Employee: employee.hed@raportet.com / password123
        </div>
        
        <p><a href="/" class="button">🏠 Go to Login Page</a></p>
        <p><strong>🗑️ Remember to delete this setup file after use!</strong></p>
    </div>
</body>
</html>
