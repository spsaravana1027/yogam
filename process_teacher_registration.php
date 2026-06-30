<?php
require_once 'config/db.php';

if(isset($_POST['teacher_register'])) {
    $full_name    = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email        = mysqli_real_escape_string($conn, $_POST['email']);
    $phone        = mysqli_real_escape_string($conn, $_POST['phone']);
    $subject      = mysqli_real_escape_string($conn, $_POST['subject']);
    $experience   = mysqli_real_escape_string($conn, $_POST['experience']);
    $city         = mysqli_real_escape_string($conn, $_POST['city']);
    $qualification= mysqli_real_escape_string($conn, $_POST['qualification']);
    $message      = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO teacher_registrations (full_name, email, phone, subject, experience, city, qualification, message)
            VALUES ('$full_name','$email','$phone','$subject','$experience','$city','$qualification','$message')";

    if($conn->query($sql)) {
        header("Location: index.php?teacher_status=success#registration");
    } else {
        header("Location: index.php?teacher_status=error#registration");
    }
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>
