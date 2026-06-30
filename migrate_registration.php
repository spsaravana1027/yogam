<?php
require_once 'config/db.php';

// Add new columns to registrations table if they don't exist
$alter_queries = [
    "ALTER TABLE registrations ADD COLUMN IF NOT EXISTS parent_name VARCHAR(100) AFTER full_name",
    "ALTER TABLE registrations ADD COLUMN IF NOT EXISTS country VARCHAR(100) AFTER phone",
    "ALTER TABLE registrations ADD COLUMN IF NOT EXISTS course VARCHAR(255) AFTER country",
    "ALTER TABLE registrations ADD COLUMN IF NOT EXISTS grade VARCHAR(50) AFTER course",
];

foreach($alter_queries as $q) {
    $conn->query($q); // Ignore errors if column already exists
}

echo "<div style='font-family:sans-serif;padding:30px;background:#d4edda;border:2px solid #28a745;border-radius:15px;max-width:500px;margin:50px auto;text-align:center;'>
<h2 style='color:#155724;'>✅ Database Updated!</h2>
<p>New columns added to registrations table:</p>
<ul style='text-align:left;'>
<li>parent_name</li>
<li>country</li>
<li>course</li>
<li>grade</li>
</ul>
<a href='index.php' style='display:inline-block;background:#4e54c8;color:white;padding:12px 25px;border-radius:10px;text-decoration:none;font-weight:bold;'>Go to Home Page</a>
</div>";
?>
