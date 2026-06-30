<?php
require_once 'config/db.php';

echo "<h2>Starting Database Migration...</h2>";

// Add columns to registrations (Student)
$registrations_columns = [
    'parent_name' => "ALTER TABLE registrations ADD COLUMN parent_name VARCHAR(100) NOT NULL AFTER full_name",
    'country' => "ALTER TABLE registrations ADD COLUMN country VARCHAR(100) NOT NULL AFTER phone",
    'grade' => "ALTER TABLE registrations ADD COLUMN grade VARCHAR(50) NOT NULL AFTER course_interest"
];

foreach ($registrations_columns as $col => $sql) {
    $check = $conn->query("SHOW COLUMNS FROM registrations LIKE '$col'");
    if ($check->num_rows == 0) {
        if ($conn->query($sql)) {
            echo "<p style='color: green;'>Added '$col' column to 'registrations' table successfully.</p>";
        } else {
            echo "<p style='color: red;'>Error adding '$col' column: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color: blue;'>Column '$col' already exists in 'registrations' table.</p>";
    }
}

// Add columns to teacher_registrations
$teacher_columns = [
    'city' => "ALTER TABLE teacher_registrations ADD COLUMN city VARCHAR(100) AFTER experience"
];

foreach ($teacher_columns as $col => $sql) {
    $check = $conn->query("SHOW COLUMNS FROM teacher_registrations LIKE '$col'");
    if ($check->num_rows == 0) {
        if ($conn->query($sql)) {
            echo "<p style='color: green;'>Added '$col' column to 'teacher_registrations' table successfully.</p>";
        } else {
            echo "<p style='color: red;'>Error adding '$col' column: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color: blue;'>Column '$col' already exists in 'teacher_registrations' table.</p>";
    }
}

echo "<h3>Migration Finished.</h3>";
echo "<a href='index.php'>Go back to Home</a>";
?>
