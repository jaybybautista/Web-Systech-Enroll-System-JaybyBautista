<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['user_id'];

$fname = mysqli_real_escape_string($conn, $_POST['first_name']);
$lname = mysqli_real_escape_string($conn, $_POST['last_name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);

$old_image = $_POST['old_image'];
$old_signature = $_POST['old_signature'];

$upload_dir = "uploads/";
$signature_dir = "signature/";

if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
if (!is_dir($signature_dir)) mkdir($signature_dir, 0777, true);

// Handle profile picture
if (!empty($_FILES['image']['name'])) {
    $image_name = time() . "_" . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name);
    $image_path = $upload_dir . $image_name;
} else {
    $image_path = $old_image;
}

// Handle signature
if (!empty($_FILES['signature']['name'])) {
    $signature_name = time() . "_" . basename($_FILES['signature']['name']);
    move_uploaded_file($_FILES['signature']['tmp_name'], $signature_dir . $signature_name);
    $signature_path = $signature_dir . $signature_name;
} else {
    $signature_path = $old_signature;
}

mysqli_query($conn, "UPDATE `user` SET
    first_name = '$fname',
    last_name = '$lname',
    email = '$email',
    image = '$image_path',
    signature = '$signature_path',
    updated_at = NOW()
    WHERE user_id = $id
");

header("Location: profile.php");
exit();
?>
