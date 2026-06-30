<?php
require_once 'config/db.php';

if(isset($_POST['register'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $parent_name = mysqli_real_escape_string($conn, $_POST['parent_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $country = mysqli_real_escape_string($conn, $_POST['country']);
    $course_interest = mysqli_real_escape_string($conn, $_POST['course_interest']);
    $grade = mysqli_real_escape_string($conn, $_POST['grade']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $query = "INSERT INTO registrations (full_name, parent_name, email, phone, country, course_interest, grade, message) 
              VALUES ('$full_name', '$parent_name', '$email', '$phone', '$country', '$course_interest', '$grade', '$message')";

    if($conn->query($query)) {
        header("Location: index.php?status=success#registration");
        exit();
    } else {
        header("Location: index.php?status=error#registration");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>
