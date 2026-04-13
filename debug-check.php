<?php
/**
 * DEBUG Login & Database Check
 * Akses: http://localhost/laporan-harian/debug-check.php
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/app.php';

echo "<h1>🔍 Login Debug Check</h1>";
echo "<hr>";

// Test 1: Database Connection
echo "<h2>✓ Test 1: Database Connection</h2>";
try {
    $db = Database::getInstance();
    echo "<div style='background: #efe; padding: 10px; border-radius: 5px;'>";
    echo "✅ Database connection SUCCESS<br>";
    echo "Database: " . DB_NAME . "<br>";
    echo "Host: " . DB_HOST;
    echo "</div>";
} catch (Exception $e) {
    echo "<div style='background: #fee; padding: 10px; border-radius: 5px;'>";
    echo "❌ Database connection FAILED<br>";
    echo "Error: " . $e->getMessage();
    echo "</div>";
    exit;
}

// Test 2: Check if users table exists
echo "<h2>✓ Test 2: Check Users Table</h2>";
$result = $db->query("SHOW TABLES LIKE 'users'");
if ($result && $result->num_rows > 0) {
    echo "<div style='background: #efe; padding: 10px; border-radius: 5px;'>";
    echo "✅ Table 'users' EXISTS";
    echo "</div>";
} else {
    echo "<div style='background: #fee; padding: 10px; border-radius: 5px;'>";
    echo "❌ Table 'users' NOT FOUND<br>";
    echo "<strong>Run this SQL query:</strong><br>";
    echo "<pre>";
    echo "CREATE TABLE \`users\` (
  \`id\` int(10) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  \`username\` varchar(100) NOT NULL UNIQUE,
  \`password\` varchar(255) NOT NULL,
  \`nama\` varchar(100) NOT NULL,
  \`role\` varchar(50) NOT NULL DEFAULT 'user',
  \`created_at\` timestamp NOT NULL DEFAULT current_timestamp(),
  \`updated_at\` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
    echo "</pre>";
    echo "</div>";
    exit;
}

// Test 3: Check users data
echo "<h2>✓ Test 3: Check Users Data</h2>";
$result = $db->query("SELECT id, username, nama, role FROM users");
if ($result) {
    $count = $result->num_rows;
    if ($count > 0) {
        echo "<div style='background: #efe; padding: 10px; border-radius: 5px;'>";
        echo "✅ Found $count user(s)<br><br>";
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Username</th><th>Nama</th><th>Role</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['username']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
            echo "<td>" . htmlspecialchars($row['role']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "</div>";
    } else {
        echo "<div style='background: #fee; padding: 10px; border-radius: 5px;'>";
        echo "❌ NO USERS FOUND<br>";
        echo "<strong>Insert default admin user:</strong><br>";
        echo "<pre>";
        echo 'INSERT INTO `users` (`username`, `password`, `nama`, `role`) VALUES (\'admin\', \'$2y$10$YIlv7JxOaEV6XwjNm4D1kuHOVWsQdZOjH4v49/fFCjL5w1DTfDgvS\', \'Administrator\', \'admin\');';
        echo "</pre>";
        echo "</div>";
        exit;
    }
} else {
    echo "<div style='background: #fee; padding: 10px; border-radius: 5px;'>";
    echo "❌ Query error: " . $db->getConnection()->error;
    echo "</div>";
}

// Test 4: Test Login Function
echo "<h2>✓ Test 4: Test Login with admin/admin</h2>";
require_once __DIR__ . '/config/auth.php';

$test_username = 'admin';
$test_password = 'admin';

// Directly query to debug
$escaped_username = $db->escape($test_username);
$login_result = $db->query("SELECT * FROM users WHERE username = '$escaped_username'");

if ($login_result && $login_result->num_rows > 0) {
    $user = $login_result->fetch_assoc();
    echo "<div style='background: #eef; padding: 10px; border-radius: 5px; margin-bottom: 10px;'>";
    echo "User found in database:<br>";
    echo "- Username: " . htmlspecialchars($user['username']) . "<br>";
    echo "- Nama: " . htmlspecialchars($user['nama']) . "<br>";
    echo "- Password Hash: " . substr($user['password'], 0, 20) . "...<br>";
    echo "</div>";

    // Test password_verify
    $password_match = password_verify($test_password, $user['password']);
    echo "<div style='background: " . ($password_match ? '#efe' : '#fee') . "; padding: 10px; border-radius: 5px;'>";
    if ($password_match) {
        echo "✅ Password verification SUCCESS<br>";
        echo "<strong>Password 'admin' matches the hash!</strong>";
    } else {
        echo "❌ Password verification FAILED<br>";
        echo "<strong>Password 'admin' does NOT match the hash.</strong><br>";
        echo "This is the issue! The password hash may be incorrect.";
    }
    echo "</div>";
} else {
    echo "<div style='background: #fee; padding: 10px; border-radius: 5px;'>";
    echo "❌ User 'admin' not found in database<br>";
    echo "Please insert the admin user.";
    echo "</div>";
}

// Test 5: Helper to generate correct password hash
echo "<h2>✓ Test 5: Generate Correct Password Hash</h2>";
$correct_hash = password_hash('admin', PASSWORD_BCRYPT);
echo "<div style='background: #f0f; padding: 10px; border-radius: 5px;'>";
echo "Password 'admin' should be hashed as:<br>";
echo "<pre style='background: white; padding: 10px; border-radius: 3px; word-break: break-all;'>" . $correct_hash . "</pre>";
echo "Use this hash in database if needed.";
echo "</div>";

// Test 6: Fix suggestion
echo "<h2>✓ Test 6: Fix Instructions</h2>";
echo "<div style='background: #fff8dc; padding: 15px; border-radius: 5px; border-left: 4px solid #ff9800;'>";
echo "<strong>If password verification failed:</strong><br><br>";
echo "Run this SQL query to reset admin password to 'admin':<br>";
echo "<pre style='background: white; padding: 10px; border-radius: 3px;'>";
echo "UPDATE `users` SET `password` = '" . $correct_hash . "' WHERE `username` = 'admin';";
echo "</pre>";
echo "</div>";

?>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 20px;
    background: #f5f5f5;
}

h1 {
    color: #333;
    border-bottom: 3px solid #667eea;
    padding-bottom: 10px;
}

h2 {
    color: #555;
    margin-top: 20px;
}

hr {
    border: none;
    border-top: 1px solid #ddd;
}

pre {
    font-size: 12px;
    overflow-x: auto;
}

table {
    background: white;
    border-collapse: collapse;
}

table th {
    background: #667eea;
    color: white;
}

table tr:nth-child(odd) {
    background: #f9f9f9;
}
</style>

<hr>
<p style="color: #999; font-size: 12px;">After fixing, delete this file: c:\xampp\htdocs\laporan-harian\debug-check.php</p>
