<?php
require_once 'config/db.php';

$updates = [
    [1, 'course1.jpg'],
    [2, 'course2.jpg'],
    [3, 'course3.jpg'],
    [4, 'course4.jpg'],
    [5, 'course5.jpg'],
    [6, 'course6.jpg'],
    [7, 'course7.jpg'],
    [8, 'course8.jpg'],
];

foreach($updates as $u) {
    $conn->query("UPDATE courses SET image='{$u[1]}' WHERE id={$u[0]}");
}

echo "<h3 style='color:green;font-family:sans-serif;'>✅ All course images updated in DB!</h3>";
echo "<p><a href='courses.php'>View All Courses</a></p>";
?>
