<?php
session_start();
include 'config.php';
include 'student_header.php';

$student_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "
    SELECT * FROM subjects
    WHERE subject_id NOT IN (
        SELECT subject_id FROM student_subjects
        WHERE student_id = $student_id
    )
");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
<div class="card">
<div class="card-header fw-bold">Available Subjects</div>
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
<?php while($row = mysqli_fetch_assoc($result)): ?>
<tr>
    <td><?= $row['subject_code'] ?></td>
    <td><?= $row['subject_name'] ?></td>
    <td>
        <form method="post" action="enroll.php">
            <input type="hidden" name="subject_id"
                   value="<?= $row['subject_id'] ?>">
            <button class="btn btn-success btn-sm">Enroll</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</div>
</div>
</div>
