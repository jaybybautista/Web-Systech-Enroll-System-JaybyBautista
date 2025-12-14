<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<?php
session_start();
include 'config.php';
include 'header.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = (int)$_POST['subject_id'];
    $prereq  = (int)$_POST['prereq_subject_id'];

    if ($subject !== $prereq) {
        mysqli_query($conn, "
            INSERT IGNORE INTO subject_prerequisites
            (subject_id, prereq_subject_id)
            VALUES ($subject, $prereq)
        ");
    }
}

$subjects = mysqli_query($conn, "SELECT * FROM subjects");

$list = mysqli_query($conn, "
    SELECT sp.prereq_id,
        s.subject_name AS subject,
        p.subject_name AS prereq
    FROM subject_prerequisites sp
    JOIN subjects s ON sp.subject_id = s.subject_id
    JOIN subjects p ON sp.prereq_subject_id = p.subject_id
");
?>

<div class="container mt-4">
    <div class="card">
        <div class="card-header fw-bold">
            Assign Subject Prerequisites
        </div>

        <div class="card-body">

            <form method="post" class="row g-2 mb-3">
                <div class="col-md-5">
                    <select name="subject_id" class="form-select" required>
                        <option value="">Select Subject</option>
                        <?php while($s = mysqli_fetch_assoc($subjects)): ?>
                            <option value="<?= $s['subject_id'] ?>">
                                <?= $s['subject_name'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-5">
                    <select name="prereq_subject_id" class="form-select" required>
                        <option value="">Select Prerequisite</option>
                        <?php
                        mysqli_data_seek($subjects, 0);
                        while($s = mysqli_fetch_assoc($subjects)): ?>
                            <option value="<?= $s['subject_id'] ?>">
                                <?= $s['subject_name'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <button class="btn btn-warning w-100">Assign</button>
                </div>
            </form>

            <table class="table table-bordered text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Subject</th>
                        <th>Prerequisite</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($r = mysqli_fetch_assoc($list)): ?>
                        <tr>
                            <td><?= $r['subject'] ?></td>
                            <td><?= $r['prereq'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

        </div>
    </div>
</div>
