<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
?>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<?php
include 'config.php';
include 'faculty_header.php';

$subjects = mysqli_query($conn, "SELECT * FROM subjects");
?>

<div class="container mt-4">
<div class="card">
<div class="card-header fw-bold">My Classes</div>
<div class="card-body">

<table class="table table-bordered text-center">
    <thead class="table-dark">
        <tr>
            <th>Code</th>
            <th>Subject</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <?php while($row = mysqli_fetch_assoc($subjects)): ?>
        <tr>
            <td><?= $row['subject_code'] ?></td>
            <td><?= $row['subject_name'] ?></td>
            <td>
                <a href="class_list.php?subject_id=<?= $row['subject_id'] ?>"
                   class="btn btn-primary btn-sm">
                   View Class
                </a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

</div>
</div>
</div>
