<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';
include 'header.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="card">
        <div class="card-header fw-bold">Add New User</div>
        <div class="card-body">

            <form method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label>Profile Picture</label>
                    <input type="file" name="image" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Signature</label>
                    <input type="file" name="signature" class="form-control" required>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>First Name</label>
                        <input type="text" name="first_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label>Last Name</label>
                        <input type="text" name="last_name" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-4">
                    <label>User Type</label>
                    <select name="user_type" class="form-select" required>
                        <option value="">Select type</option>
                        <option value="student">Student</option>
                        <option value="faculty">Faculty</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <input type="submit" class="btn btn-primary" name="submit" value="Add User">
                <a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a>
            </form>

        </div>
    </div>
</div>

</body>
</html>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    include 'config.php';

    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $email = $_POST['email'];
    $password = MD5($_POST['password']);
    $type = $_POST['user_type'];

    $upload_dir = "uploads/";
    $signature_dir = "signature/";

    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
    if (!is_dir($signature_dir)) mkdir($signature_dir, 0777, true);

    $image_name = time() . "_" . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name);

    $signature_name = time() . "_" . $_FILES['signature']['name'];
    move_uploaded_file($_FILES['signature']['tmp_name'], $signature_dir . $signature_name);

    mysqli_query($conn, "INSERT INTO `user`
        (first_name, last_name, email, password, user_type, image, signature, created_at, updated_at)
        VALUES
        ('$fname','$lname','$email','$password','$type','$image_name','$signature_name',NOW(),NOW())
    ");

    header("Location: admin_dashboard.php");
    exit();
}
?>
