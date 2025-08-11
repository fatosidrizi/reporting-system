<?php
// Password reset utility - REMOVE THIS FILE AFTER USE!
// Access this file via browser: http://localhost:8000/fix_passwords.php

require_once '../src/config/database.php';

?>
<!DOCTYPE html>
<html>
<head>
    <title>Password Reset Utility</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }
        .container { background: white; padding: 20px; border-radius: 8px; max-width: 800px; }
        .success { color: green; background: #d4edda; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .error { color: red; background: #f8d7da; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .info { color: blue; background: #d1ecf1; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .user { background: #f8f9fa; padding: 10px; margin: 5px 0; border-left: 4px solid #007bff; }
        .button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin: 5px; }
        .button:hover { background: #0056b3; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 4px; overflow-x: auto; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Password Reset Utility</h1>
        <p><strong>⚠️ WARNING:</strong> This is a development tool. Remove this file after use!</p>
        
        <?php
        try {
            echo "<div class='info'>✓ Database connection successful</div>";
            
            // Check if users table exists
            $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
            if ($stmt->rowCount() == 0) {
                echo "<div class='error'>❌ Users table does not exist. You need to run the database migration first.</div>";
                exit;
            }
            
            // Get all users
            echo "<h2>📋 Current Users in Database:</h2>";
            $stmt = $pdo->query("SELECT id, name, email, role_id, is_active, password FROM users ORDER BY role_id, name");
            $users = $stmt->fetchAll();
            
            if (empty($users)) {
                echo "<div class='error'>❌ No users found in database!</div>";
                echo "<p>You need to insert sample data. Would you like me to create a default admin user?</p>";
                
                if (isset($_POST['create_admin'])) {
                    $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role_id, ministry_id, department_id, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    try {
                        $stmt->execute(['System Administrator', 'admin@example.com', $hashedPassword, 1, 1, 1, 1]);
                        echo "<div class='success'>✓ Admin user created successfully!</div>";
                        echo "<div class='info'><strong>Login with:</strong><br>Email: admin@example.com<br>Password: admin123</div>";
                    } catch (Exception $e) {
                        echo "<div class='error'>❌ Failed to create admin user: " . $e->getMessage() . "</div>";
                    }
                }
                
                echo "<form method='post'><button type='submit' name='create_admin' class='button'>Create Admin User</button></form>";
                
            } else {
                foreach ($users as $user) {
                    $roleNames = [1 => 'Admin', 2 => 'Ministry Director', 3 => 'Department Director', 4 => 'Team Leader', 5 => 'Employee'];
                    $roleName = $roleNames[$user['role_id']] ?? 'Unknown';
                    $status = $user['is_active'] ? 'Active' : 'Inactive';
                    $passwordStatus = strlen($user['password']) > 50 ? 'Hashed' : 'Plain Text';
                    
                    echo "<div class='user'>";
                    echo "<strong>{$user['name']}</strong><br>";
                    echo "Email: {$user['email']}<br>";
                    echo "Role: {$roleName} (ID: {$user['role_id']})<br>";
                    echo "Status: {$status}<br>";
                    echo "Password: {$passwordStatus}";
                    echo "</div>";
                }
                
                // Reset passwords button
                if (isset($_POST['reset_passwords'])) {
                    echo "<h2>🔄 Resetting All Passwords...</h2>";
                    $defaultPassword = 'password123';
                    $hashedPassword = password_hash($defaultPassword, PASSWORD_DEFAULT);
                    
                    $updated = 0;
                    foreach ($users as $user) {
                        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                        if ($stmt->execute([$hashedPassword, $user['id']])) {
                            $updated++;
                            echo "<div class='success'>✓ Updated password for {$user['email']}</div>";
                        }
                    }
                    
                    echo "<div class='success'>✓ Successfully updated {$updated} user passwords!</div>";
                    echo "<div class='info'><strong>All users now have password:</strong> {$defaultPassword}</div>";
                }
                
                echo "<form method='post'>";
                echo "<button type='submit' name='reset_passwords' class='button' onclick='return confirm(\"Reset all user passwords to \\\"password123\\\"?\")'>Reset All Passwords to \"password123\"</button>";
                echo "</form>";
            }
            
            echo "<h2>🔑 Available Login Credentials:</h2>";
            echo "<pre>";
            foreach ($users as $user) {
                if ($user['is_active']) {
                    echo "Email: {$user['email']}\n";
                    echo "Password: password123\n";
                    echo "Role: " . ($roleNames[$user['role_id']] ?? 'Unknown') . "\n";
                    echo "------------------------\n";
                }
            }
            echo "</pre>";
            
        } catch (PDOException $e) {
            echo "<div class='error'>❌ Database error: " . $e->getMessage() . "</div>";
            echo "<p>Please check your database configuration.</p>";
        } catch (Exception $e) {
            echo "<div class='error'>❌ Error: " . $e->getMessage() . "</div>";
        }
        ?>
        
        <h2>🚀 Quick Actions:</h2>
        <p><a href="/" class="button">Go to Login Page</a></p>
        <p><strong>Remember to delete this file after use!</strong></p>
    </div>
</body>
</html>
