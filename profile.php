<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<?php
session_start();
include 'config.php';
include 'student_header.php';

$id = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM user WHERE user_id = $id")
);
?>

<body class="bg-light">

<div class="container mt-4">
    <div class="card">
        <div class="card-header fw-bold">My Profile</div>
        <div class="card-body">

            <div class="row mb-3 text-center">
                <div class="col-md-6">
                    <label class="fw-bold">Profile Picture</label><br>
                    <?php if (!empty($user['image'])): ?>
                        <img src="uploads/<?= $user['image'] ?>" class="img-thumbnail mb-2" width="120">
                    <?php else: ?>
                        <div class="text-muted">No image uploaded</div>
                    <?php endif; ?>
                </div>

                <div class="col-md-6">
                    <label class="fw-bold">Signature</label><br>
                    <?php if (!empty($user['signature'])): ?>
                        <img src="signature/<?= $user['signature'] ?>" class="img-thumbnail mb-2" width="160">
                    <?php else: ?>
                        <div class="text-muted">No signature uploaded</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="row mb-2">
                <div class="col-md-6">
                    <strong>First Name:</strong>
                    <div><?= htmlspecialchars($user['first_name']) ?></div>
                </div>
                <div class="col-md-6">
                    <strong>Last Name:</strong>
                    <div><?= htmlspecialchars($user['last_name']) ?></div>
                </div>
            </div>

            <div class="mb-2">
                <strong>Email:</strong>
                <div><?= htmlspecialchars($user['email']) ?></div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
