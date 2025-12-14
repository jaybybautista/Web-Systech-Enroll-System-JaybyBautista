<?php
include 'config.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM student_subjects WHERE student_id = $id");

mysqli_query($conn, "DELETE FROM `user` WHERE user_id = $id");

header("Location: admin_dashboard.php");
exit();
?>
