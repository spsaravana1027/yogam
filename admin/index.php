<?php
session_start();
if(isset($_SESSION['admin_auth'])) {
    header("Location: dashboard.php");
} else {
    header("Location: login.php");
}
exit();
?>
