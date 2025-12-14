<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<?php
include 'config.php';
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student = $_POST['student'];
    $subject = $_POST['subject'];
    $reason = $_POST['reason'];

    mysqli_query($conn, "INSERT INTO enrollment_overrides
        (student_id, subject_id, reason, approved_at)
        VALUES ($student,$subject,'$reason',NOW())");
}

$students = mysqli_query($conn, "SELECT * FROM user WHERE user_type='student'");
$subjects = mysqli_query($conn, "SELECT * FROM subjects");
$overrides = mysqli_query($conn, "
    SELECT o.override_id, u.first_name, u.last_name, s.subject_name, o.reason
    FROM enrollment_overrides o
    JOIN user u ON o.student_id=u.user_id
    JOIN subjects s ON o.subject_id=s.subject_id
");
?>

<div class="card">
    <div class="card-header fw-bold">Enrollment Overrides</div>
    <div class="card-body">

        <form method="post" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="student" class="form-select" required>
                    <option value="">Student</option>
                    <?php while($s=mysqli_fetch_assoc($students)): ?>
                        <option value="<?= $s['user_id'] ?>">
                            <?= $s['first_name']." ".$s['last_name'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-md-3">
                <select name="subject" class="form-select" required>
                    <option value="">Subject</option>
                    <?php while($sub=mysqli_fetch_assoc($subjects)): ?>
                        <option value="<?= $sub['subject_id'] ?>">
                            <?= $sub['subject_name'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-md-4">
                <input name="reason" class="form-control" placeholder="Reason">
            </div>

            <div class="col-md-2">
                <button class="btn btn-danger w-100">Override</button>
            </div>
        </form>

        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>Student</th>
                    <th>Subject</th>
                    <th>Reason</th>
                </tr>
            </thead>
            <tbody>
                <?php while($o=mysqli_fetch_assoc($overrides)): ?>
                <tr>
                    <td><?= $o['first_name']." ".$o['last_name'] ?></td>
                    <td><?= $o['subject_name'] ?></td>
                    <td><?= $o['reason'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    </div>
</div>
