<?php
session_start();
include 'config.php';

$id = $_SESSION['user_id'];

mysqli_query($conn, "DELETE FROM user WHERE user_id=$id");

session_destroy();
header("Location: login.php");
exit();
