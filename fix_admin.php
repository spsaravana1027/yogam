<?php
require_once 'config/db.php';

// Delete all existing admin rows
$conn->query("DELETE FROM admin");

// Insert fresh admin with correct bcrypt hash for 'admin123'
$password_hash = password_hash('admin123', PASSWORD_BCRYPT);
$conn->query("INSERT INTO admin (username, password) VALUES ('admin', '$password_hash')");

// Verify it worked
$result = $conn->query("SELECT * FROM admin WHERE username='admin'");
$row = $result->fetch_assoc();

if(password_verify('admin123', $row['password'])) {
    echo "<div style='font-family:sans-serif; padding:30px; background:#d4edda; border-radius:10px; max-width:400px; margin:50px auto;'>";
    echo "<h2 style='color:#155724;'>✅ Password Reset Successful!</h2>";
    echo "<p><b>Username:</b> admin</p>";
    echo "<p><b>Password:</b> admin123</p>";
    echo "<a href='admin/login.php' style='background:#007bff; color:white; padding:10px 20px; border-radius:5px; text-decoration:none;'>Go to Admin Login</a>";
    echo "</div>";
} else {
    echo "<div style='font-family:sans-serif; padding:30px; background:#f8d7da; border-radius:10px; max-width:400px; margin:50px auto;'>";
    echo "<h2 style='color:#721c24;'>❌ Something went wrong!</h2>";
    echo "<p>DB Error: " . $conn->error . "</p>";
    echo "</div>";
}
?>
