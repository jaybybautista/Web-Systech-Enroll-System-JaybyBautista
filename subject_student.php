<?php
session_start();
include 'config.php';
include 'student_header.php';

$student_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "
    SELECT 
        s.subject_code,
        s.subject_name,
        ss.grade
    FROM student_subjects ss
    JOIN subjects s ON ss.subject_id = s.subject_id
    WHERE ss.student_id = $student_id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Subjects</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">
    <div class="card">
        <div class="card-header fw-bold">My Enrolled Subjects</div>
        <div class="card-body">

            <?php if (mysqli_num_rows($result) > 0): ?>

            <table class="table table-bordered text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Code</th>
                        <th>Subject</th>
                        <th>Grade</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['subject_code']) ?></td>
                        <td><?= htmlspecialchars($row['subject_name']) ?></td>
                        <td>
                            <?= $row['grade'] ?? '—' ?>
                        </td>
                        <td>
                            <?php if ($row['grade'] === null): ?>
                                <span class="badge bg-warning">Ongoing</span>
                            <?php elseif ($row['grade'] >= 75): ?>
                                <span class="badge bg-success">Passed</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Failed</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>

                </tbody>
            </table>

            <?php else: ?>
                <div class="alert alert-info text-center">
                    You are not enrolled in any subjects yet.
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

</body>
</html>
