<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light"></body>
<?php
session_start();
include 'config.php';

$student_id = $_SESSION['user_id'];
$subject_id = (int)$_POST['subject_id'];

$override = mysqli_query($conn, "
    SELECT * FROM enrollment_overrides
    WHERE student_id=$student_id AND subject_id=$subject_id
");

if (mysqli_num_rows($override) === 0) {

    $check = mysqli_query($conn, "
        SELECT COUNT(*) AS missing
        FROM subject_prerequisites sp
        WHERE sp.subject_id = $subject_id
        AND sp.prereq_subject_id NOT IN (
            SELECT subject_id
            FROM student_subjects
            WHERE student_id=$student_id AND status='completed'
        )
    ");

    $row = mysqli_fetch_assoc($check);
    if ($row['missing'] > 0) {
        die("❌ Enrollment blocked. Prerequisite not completed.");
    }
}

mysqli_query($conn, "
    INSERT INTO student_subjects (student_id, subject_id, status)
    VALUES ($student_id, $subject_id, 'enrolled')
");

header("Location: subject_student.php");
exit();
