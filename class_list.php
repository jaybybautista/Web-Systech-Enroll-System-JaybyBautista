
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<?php
include 'config.php';
include 'faculty_header.php';

$subject_id = $_GET['subject_id'];

$subject = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM subjects WHERE subject_id=$subject_id")
);

$students = mysqli_query($conn, "
    SELECT ss.id AS enroll_id, u.*, ss.grade
    FROM student_subjects ss
    JOIN user u ON ss.student_id = u.user_id
    WHERE ss.subject_id = $subject_id
");
?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header fw-bold">
            Class List – <?= $subject['subject_name'] ?>
        </div>
        <div class="card-body">

            <table class="table table-bordered align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Profile</th>
                        <th>Name</th>
                        <th>Signature</th>
                        <th>Grade</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                    <?php while ($row = mysqli_fetch_assoc($students)): ?>
                        <tr>
                            <td>
                                <img src="uploads/<?= $row['image'] ?>" width="50" class="img-thumbnail">
                            </td>
                            <td><?= $row['first_name'] . ' ' . $row['last_name'] ?></td>
                            <td>
                                <img src="signature/<?= $row['signature'] ?>" width="80" class="img-thumbnail">
                            </td>
                            <td><?= $row['grade'] ?? '—' ?></td>
                            <td>
                                <a href="submit_grade.php?enroll_id=<?= $row['enroll_id'] ?>"
                                    class="btn btn-sm btn-success">
                                    Submit Grade
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                </tbody>
            </table>

            <a href="faculty_dashboard.php" class="btn btn-secondary">Back</a>

        </div>
    </div>
</div>