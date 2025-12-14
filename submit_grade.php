<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<?php
include 'config.php';
include 'faculty_header.php';

$enroll_id = $_GET['enroll_id'];

$data = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT ss.*, u.first_name, u.last_name, s.subject_name
    FROM student_subjects ss
    JOIN user u ON ss.student_id = u.user_id
    JOIN subjects s ON ss.subject_id = s.subject_id
    WHERE ss.id = $enroll_id
"));
?>

<div class="container mt-4">
<div class="card">
<div class="card-header fw-bold">Submit Grade</div>
<div class="card-body">

<p><strong>Student:</strong> <?= $data['first_name'].' '.$data['last_name'] ?></p>
<p><strong>Subject:</strong> <?= $data['subject_name'] ?></p>

<form method="post">
    <div class="mb-3">
        <label>Grade</label>
        <input type="text" name="grade" class="form-control"
               value="<?= $data['grade'] ?>" required>
    </div>

    <button class="btn btn-success">Save Grade</button>
    <a href="faculty_dashboard.php" class="btn btn-secondary">Cancel</a>
</form>

</div>
</div>
</div>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $grade = $_POST['grade'];

    mysqli_query($conn, "
        UPDATE student_subjects
        SET grade='$grade', status='completed'
        WHERE id=$enroll_id
    ");

    header("Location: faculty_dashboard.php");
    exit();
}
?>
