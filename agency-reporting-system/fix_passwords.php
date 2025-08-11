<?php
require_once 'src/config/database.php';

echo "<h2>Fixing User Passwords</h2>";

try {
    // Generate correct hash for 'password123'
    $correctPassword = 'password123';
    $correctHash = password_hash($correctPassword, PASSWORD_DEFAULT);
    
    echo "<p>New password hash: " . $correctHash . "</p>";
    
    // Update all users with the correct hash
    $stmt = $pdo->prepare("UPDATE users SET password = :password");
    $result = $stmt->execute([':password' => $correctHash]);
    
    if ($result) {
        echo "<p style='color: green;'>✅ All user passwords updated successfully!</p>";
        echo "<p>All users can now login with password: <strong>password123</strong></p>";
        
        // List the users that can now login
        $stmt = $pdo->query("SELECT name, email FROM users");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<h3>Login Credentials:</h3>";
        echo "<ul>";
        foreach ($users as $user) {
            echo "<li><strong>" . htmlspecialchars($user['name']) . "</strong> - Email: " . htmlspecialchars($user['email']) . " / Password: password123</li>";
        }
        echo "</ul>";
        
        // Test verification
        echo "<h3>Verification Test:</h3>";
        $testResult = password_verify($correctPassword, $correctHash);
        echo "<p>Password verification test: " . ($testResult ? "✅ PASS" : "❌ FAIL") . "</p>";
        
    } else {
        echo "<p style='color: red;'>❌ Failed to update passwords</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>

<a href="login.php" style="display: inline-block; margin-top: 20px; padding: 10px 20px; background-color: #3b82f6; color: white; text-decoration: none; border-radius: 5px;">Go to Login</a>
