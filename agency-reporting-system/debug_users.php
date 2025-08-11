<?php
require_once 'src/config/database.php';

echo "<h2>Debug: Users in Database</h2>";

try {
    $stmt = $pdo->query("SELECT id, name, email, password, role_id FROM users");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Password Hash</th><th>Role ID</th></tr>";
    
    foreach ($users as $user) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($user['id']) . "</td>";
        echo "<td>" . htmlspecialchars($user['name']) . "</td>";
        echo "<td>" . htmlspecialchars($user['email']) . "</td>";
        echo "<td>" . htmlspecialchars(substr($user['password'], 0, 20)) . "...</td>";
        echo "<td>" . htmlspecialchars($user['role_id']) . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    // Test password verification
    echo "<h3>Password Test</h3>";
    foreach ($users as $user) {
        $testPassword = 'password123';
        $isValid = password_verify($testPassword, $user['password']);
        echo "<p>User: " . $user['email'] . " - Password 'password123' valid: " . ($isValid ? 'YES' : 'NO') . "</p>";
        
        // Show what the hash should be
        $correctHash = password_hash($testPassword, PASSWORD_DEFAULT);
        echo "<p>Current hash: " . substr($user['password'], 0, 30) . "...</p>";
        echo "<p>Correct hash example: " . substr($correctHash, 0, 30) . "...</p>";
        echo "<hr>";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
