<?php
session_start();
include 'config.php';

$id = $_SESSION['user_id'];

$first = mysqli_real_escape_string($conn, $_POST['first_name']);
$last  = mysqli_real_escape_string($conn, $_POST['last_name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);

$oldImage     = $_POST['old_image'];
$oldSignature = $_POST['old_signature'];

$imagePath = $oldImage;
$signPath  = $oldSignature;

/* PROFILE IMAGE UPLOAD */
if (!empty($_FILES['image']['name'])) {
    $imgName = time() . '_' . $_FILES['image']['name'];
    $imagePath = "uploads/" . $imgName;
    move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
}

/* SIGNATURE UPLOAD */
if (!empty($_FILES['signature']['name'])) {
    $sigName = time() . '_' . $_FILES['signature']['name'];
    $signPath = "signatures/" . $sigName;
    move_uploaded_file($_FILES['signature']['tmp_name'], $signPath);
}

mysqli_query($conn, "
    UPDATE user SET
        first_name = '$first',
        last_name  = '$last',
        email      = '$email',
        image      = '$imagePath',
        signature  = '$signPath'
    WHERE user_id = $id
");

header("Location: profile.php?updated=1");
exit;
