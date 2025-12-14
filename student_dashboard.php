<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';
include 'student_header.php';
?>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<div class="container mt-4">
    <div class="row g-3">

        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5>My Profile</h5>
                    <a href="profile.php" class="btn btn-primary w-100">View Profile</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5>Available Subjects</h5>
                    <a href="subjects.php" class="btn btn-success w-100">Enroll</a>
                </div>
            </div>
        </div>

    </div>
</div>
