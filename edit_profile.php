<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM user WHERE user_id = $id"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
<div class="card">
<div class="card-header fw-bold">Edit Profile</div>
<div class="card-body">

<form method="post" action="update_student_profile.php" enctype="multipart/form-data">

    <input type="hidden" name="old_image" value="<?= $user['image'] ?>">
    <input type="hidden" name="old_signature" value="<?= $user['signature'] ?>">

    <div class="row mb-3 text-center">
        <div class="col-md-6">
            <label class="fw-bold">Profile Picture</label><br>
            <?php if (!empty($user['image'])): ?>
                <img src="<?= htmlspecialchars($user['image']) ?>" class="img-thumbnail mb-2" width="120">
            <?php else: ?>
                <div class="text-muted">No image uploaded</div>
            <?php endif; ?>
            <input type="file" name="image" class="form-control mt-2" accept="image/*">
        </div>

        <div class="col-md-6">
            <label class="fw-bold">Signature</label><br>
            <?php if (!empty($user['signature'])): ?>
                <img src="<?= htmlspecialchars($user['signature']) ?>" class="img-thumbnail mb-2" width="160">
            <?php else: ?>
                <div class="text-muted">No signature uploaded</div>
            <?php endif; ?>
            <input type="file" name="signature" class="form-control mt-2" accept="image/*">
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-6">
            <label>First Name</label>
            <input name="first_name" class="form-control" value="<?= htmlspecialchars($user['first_name']) ?>" required>
        </div>
        <div class="col-md-6">
            <label>Last Name</label>
            <input name="last_name" class="form-control" value="<?= htmlspecialchars($user['last_name']) ?>" required>
        </div>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input name="email" type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-primary">Update Profile</button>
        <a href="delete_account.php" class="btn btn-danger" onclick="return confirm('Delete your account permanently?')">Delete Account</a>
    </div>

</form>

</div>
</div>
</div>

</body>
</html>
