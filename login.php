<?php
session_start();
include 'config.php';
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = $_POST['email'];
    $password = MD5($_POST['password']);
    $type = $_POST['type'];

    $sql = "SELECT * FROM user 
            WHERE email='$email' 
            AND password='$password' 
            AND user_type='$type' 
            LIMIT 1";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        $_SESSION['email'] = $email;
        $_SESSION['type'] = $row['user_type'];
        $_SESSION['user_id'] = $row['user_id'];

        if ($row['user_type'] == 'student') {
            header('Location: student_dashboard.php');
        } elseif ($row['user_type'] == 'faculty') {
            header('Location: faculty_dashboard.php');
        } elseif ($row['user_type'] == 'admin') {
            header('Location: admin_dashboard.php');
        }
        exit();
    } else {
        $error = "Invalid email, password, or role";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Enrollment System Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
    body {
        margin: 0;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #1e3c72, #2a5298);
    }

    .login-card {
        background: rgba(255,255,255,0.97);
        padding: 35px;
        width: 380px;
        border-radius: 14px;
        box-shadow: 0 25px 45px rgba(0,0,0,0.25);
        animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .login-title {
        text-align: center;
        font-weight: 800;
        margin-bottom: 5px;
        letter-spacing: 1px;
    }

    .login-subtitle {
        text-align: center;
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 25px;
    }

    label {
        font-weight: 600;
        margin-top: 14px;
        display: block;
    }

    .input-group {
        position: relative;
    }

    .input-group i {
        position: absolute;
        top: 50%;
        left: 12px;
        transform: translateY(-50%);
        color: #888;
    }

    .input-group input {
        width: 85%;
        padding: 10px 12px 10px 38px;
        border-radius: 8px;
        border: 1px solid #ccc;
        outline: none;
    }

    .input-group input:focus {
        border-color: #1e3c72;
    }

    .role-select {
        display: flex;
        justify-content: space-between;
        margin-top: 12px;
    }

    .role-box {
        flex: 1;
        text-align: center;
        padding: 10px;
        border-radius: 10px;
        border: 1px solid #ccc;
        cursor: pointer;
        transition: all 0.25s ease;
        font-size: 0.85rem;
    }

    .role-box input {
        display: none;
    }

    .role-box:hover {
        background: #f1f5ff;
    }

    .role-box input:checked + span {
        font-weight: 700;
        color: #1e3c72;
    }

    .login-btn {
        width: 100%;
        margin-top: 25px;
        padding: 12px;
        border: none;
        border-radius: 25px;
        background: linear-gradient(135deg, #1e3c72, #2a5298);
        color: white;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.25s;
    }

    .login-btn:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }

    .error {
        background: #ffe0e0;
        color: #b30000;
        padding: 8px;
        border-radius: 6px;
        text-align: center;
        margin-bottom: 15px;
        font-size: 0.9rem;
    }
    label {
        margin-bottom: 5px;
    }
</style>
</head>

<body>

<form method="post" class="login-card">
    <h2 class="login-title">Enrollment System</h2>


    <?php if (!empty($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <label>Email</label>
    <div class="input-group">
        <i class="bi bi-envelope-fill"></i>
        <input type="text" name="email" required>
    </div>

    <label>Password</label>
    <div class="input-group">
        <i class="bi bi-lock-fill"></i>
        <input type="password" name="password" required>
    </div>

    <label>User Role</label>
    <div class="role-select">
        <label class="role-box">
            <input type="radio" name="type" value="student" required>
            <span>Student</span>
        </label>

        <label class="role-box mx-1">
            <input type="radio" name="type" value="faculty">
            <span>Faculty</span>
        </label>

        <label class="role-box">
            <input type="radio" name="type" value="admin">
            <span>Admin</span>
        </label>
    </div>

    <button class="login-btn">Login</button>
</form>

</body>
</html>
