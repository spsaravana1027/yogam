<?php
// Connect WITHOUT selecting DB
$conn = new mysqli('localhost', 'root', '');

if ($conn->connect_error) {
    die("<div style='font-family:sans-serif;padding:20px;background:#f8d7da;border-radius:10px;max-width:500px;margin:50px auto;'>
    <h2>❌ MySQL Connection Failed</h2><p>".$conn->connect_error."</p>
    <p>Make sure XAMPP MySQL is running!</p></div>");
}

// Create database
$conn->query("CREATE DATABASE IF NOT EXISTS yoogam2");
$conn->select_db("yoogam2");

// Create all tables
$conn->query("CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS sliders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255), subtitle VARCHAR(255), image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT, title VARCHAR(255) NOT NULL,
    description TEXT, image VARCHAR(255), duration VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL, email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL, course_interest VARCHAR(255),
    message TEXT, status ENUM('pending','contacted','resolved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE IF NOT EXISTS teacher_registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL, email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL, subject VARCHAR(255) NOT NULL,
    experience VARCHAR(50), qualification VARCHAR(255), message TEXT,
    status ENUM('pending','reviewed','approved','rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Reset admin - using MD5 (simple and reliable)
$conn->query("DELETE FROM admin");
$username = 'yoogam';
$password_plain = 'yoogam123';
$password_md5 = md5($password_plain);
$conn->query("INSERT INTO admin (username, password) VALUES ('$username', '$password_md5')");

// Add sample data if categories empty
$cats = $conn->query("SELECT id FROM categories");
if($cats->num_rows == 0) {
    $conn->query("INSERT IGNORE INTO categories (name) VALUES ('Music'),('Software'),('Dance'),('Art'),('Business')");
    $conn->query("INSERT INTO courses (category_id, title, description, image, duration) VALUES 
    (1,'Professional Piano Masterclass','Learn piano from basics to advanced.','course1.jpg','6 Months'),
    (2,'Full Stack Web Development','Master HTML, CSS, JS, PHP.','course2.jpg','8 Months'),
    (3,'Modern Hip Hop Styles','Learn the latest moves.','course3.jpg','3 Months'),
    (4,'Digital Painting Essentials','Create stunning digital art.','course4.jpg','4 Months'),
    (2,'Python for Data Science','Analyze data with Python.','course5.jpg','5 Months'),
    (1,'Classical Guitar Mastery','Complete guide to guitar.','course6.jpg','6 Months'),
    (3,'Salsa Dancing for Beginners','Dance with confidence.','course7.jpg','2 Months'),
    (5,'Digital Marketing Strategy','Grow your brand online.','course8.jpg','4 Months')");
}

echo "<div style='font-family:sans-serif;padding:30px;background:#d4edda;border:2px solid #28a745;border-radius:15px;max-width:500px;margin:50px auto;text-align:center;'>
<h2 style='color:#155724;'>✅ Setup Successful!</h2>
<p>✔ Database <b>yoogam2</b> ready</p>
<p>✔ All tables created</p>
<p>✔ Admin credentials set</p>
<hr style='margin:20px 0;'>
<table style='width:100%;text-align:left;font-size:18px;'>
<tr><td><b>🔑 Username:</b></td><td style='color:#4e54c8;font-weight:bold;'>yoogam</td></tr>
<tr><td><b>🔒 Password:</b></td><td style='color:#4e54c8;font-weight:bold;'>yoogam123</td></tr>
</table>
<br>
<a href='admin/login.php' style='display:inline-block;background:#4e54c8;color:white;padding:14px 30px;border-radius:10px;text-decoration:none;font-weight:bold;font-size:16px;'>👉 Go to Admin Login</a>
</div>";
?>
