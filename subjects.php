<?php
include 'config.php';
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = $_POST['subject_code'];
    $name = $_POST['subject_name'];

    mysqli_query($conn, "INSERT INTO subjects 
        (subject_code, subject_name, created_at, updated_at)
        VALUES ('$code','$name',NOW(),NOW())");
}
$result = mysqli_query($conn, "SELECT * FROM subjects");
?>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<div class="card">
    <div class="card-header fw-bold">Subjects</div>
    <div class="card-body">

        <form method="post" class="row g-2 mb-3">
            <div class="col-md-3">
                <input name="subject_code" class="form-control" placeholder="Code" required>
            </div>
            <div class="col-md-6">
                <input name="subject_name" class="form-control" placeholder="Subject Name" required>
            </div>
            <div class="col-md-3">
                <button class="btn btn-success w-100">Add Subject</button>
            </div>
        </form>

        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Code</th>
                    <th>Name</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row=mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['subject_id'] ?></td>
                    <td><?= $row['subject_code'] ?></td>
                    <td><?= $row['subject_name'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    </div>
</div>
