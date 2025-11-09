<?php
// Database configuration
$host = 'localhost';
$dbname = 'if0_39969398_paycircle';
$username = 'root';
$password = '';

try {
    // Connect to database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // Check if users table exists
    $tableExists = $pdo->query("SHOW TABLES LIKE 'users'")->rowCount() > 0;
    
    if (!$tableExists) {
        die("Error: 'users' table does not exist in the database.\n");
    }

    // Check if admin user exists
    $stmt = $pdo->query("SELECT * FROM users WHERE username = 'admin'");
    $admin = $stmt->fetch();

    if ($admin) {
        echo "Admin user exists.\n";
        echo "Username: " . $admin['username'] . "\n";
        
        // Verify password
        if (password_verify('admin123', $admin['password'])) {
            echo "Password is correct for 'admin123'\n";
        } else {
            echo "Password verification failed. Resetting password to 'admin123'...\n";
            $newHash = password_hash('admin123', PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE users SET password = ? WHERE username = 'admin'")->execute([$newHash]);
            echo "Password has been reset to 'admin123'\n";
        }
    } else {
        echo "Admin user does not exist. Creating admin user...\n";
        $password = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')")
            ->execute(['admin', $password]);
        echo "Admin user created with username: admin, password: admin123\n";
    }

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage() . "\n");
}

echo "\nPlease try logging in with:\n";
echo "Username: admin\n";
echo "Password: admin123\n";
?>
