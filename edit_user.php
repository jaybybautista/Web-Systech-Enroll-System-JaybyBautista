<?php
include 'config.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM `user` WHERE user_id = $id");
$user = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="card">
        <div class="card-header fw-bold">Edit User</div>
        <div class="card-body">

            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $user['user_id'] ?>">
                <input type="hidden" name="old_image" value="<?= $user['image'] ?>">
                <input type="hidden" name="old_signature" value="<?= $user['signature'] ?>">

                <div class="mb-3">
                    <label>Profile Picture</label>
                    <input type="file" name="image" class="form-control">
                    <small>Current: <?= $user['image'] ?></small>
                </div>

                <div class="mb-3">
                    <label>Signature</label>
                    <input type="file" name="signature" class="form-control">
                    <small>Current: <?= $user['signature'] ?></small>
                </div>

                <div class="mb-3">
                    <label>First Name</label>
                    <input type="text" name="first_name" class="form-control" value="<?= $user['first_name'] ?>" required>
                </div>

                <div class="mb-3">
                    <label>Last Name</label>
                    <input type="text" name="last_name" class="form-control" value="<?= $user['last_name'] ?>" required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?= $user['email'] ?>" required>
                </div>

                <div class="mb-4">
                    <label>User Type</label>
                    <select name="user_type" class="form-select" required>
                        <option value="student" <?= $user['user_type']=="student"?"selected":"" ?>>Student</option>
                        <option value="faculty" <?= $user['user_type']=="faculty"?"selected":"" ?>>Faculty</option>
                        <option value="admin" <?= $user['user_type']=="admin"?"selected":"" ?>>Admin</option>
                    </select>
                </div>

                <input type="submit" class="btn btn-primary" name="submit" value="Confirm Changes">
                <a href="admin_dashboard.php" class="btn btn-secondary">Back</a>
            </form>

        </div>
    </div>
</div>

</body>
</html>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    include 'config.php';

    $id = $_POST['id'];
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $email = $_POST['email'];
    $type = $_POST['user_type'];

    $old_image = $_POST['old_image'];
    $old_signature = $_POST['old_signature'];

    $upload_dir = "uploads/";
    $signature_dir = "signature/";

    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
    if (!is_dir($signature_dir)) mkdir($signature_dir, 0777, true);

    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name);
    } else {
        $image_name = $old_image;
    }

    if (!empty($_FILES['signature']['name'])) {
        $signature_name = time() . "_" . $_FILES['signature']['name'];
        move_uploaded_file($_FILES['signature']['tmp_name'], $signature_dir . $signature_name);
    } else {
        $signature_name = $old_signature;
    }

    mysqli_query($conn, "UPDATE `user` SET
        first_name = '$fname',
        last_name = '$lname',
        email = '$email',
        user_type = '$type',
        image = '$image_name',
        signature = '$signature_name',
        updated_at = NOW()
        WHERE user_id = $id
    ");

    header("Location: admin_dashboard.php");
    exit();
}
?>
