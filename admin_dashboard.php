<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';
?>
<?php include 'header.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        img {
            object-fit: cover;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-4">
    <div class="card">
        <div class="card-header fw-bold">
            User Management
        </div>
        <div class="card-body">

            <form method="get" class="row g-2 mb-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Search users..."
                        value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                </div>
                <div class="col-md-4">
                    <select name="sort" class="form-select">
                        <option value="">Default</option>
                        <option value="id_asc">ID ⬆</option>
                        <option value="id_desc">ID ⬇</option>
                        <option value="fname_asc">First Name ⬆</option>
                        <option value="fname_desc">First Name ⬇</option>
                        <option value="lname_asc">Last Name ⬆</option>
                        <option value="lname_desc">Last Name ⬇</option>
                        <option value="type_asc">User Type ⬆</option>
                        <option value="type_desc">User Type ⬇</option>
                        <option value="email_asc">Email ⬆</option>
                        <option value="email_desc">Email ⬇</option>
                        <option value="create_asc">Created Date ⬆</option>
                        <option value="create_desc">Created Date ⬇</option>
                        <option value="update_asc">Updated Date ⬆</option>
                        <option value="update_desc">Updated Date ⬇</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100">Apply</button>
                </div>
            </form>

            <?php
            $sort_type = "ORDER BY user_id ASC";
            if (!empty($_GET['sort'])) {
                switch ($_GET['sort']) {
                    case 'id_desc': $sort_type = "ORDER BY user_id DESC"; break;
                    case 'fname_asc': $sort_type = "ORDER BY first_name ASC"; break;
                    case 'fname_desc': $sort_type = "ORDER BY first_name DESC"; break;
                    case 'lname_asc': $sort_type = "ORDER BY last_name ASC"; break;
                    case 'lname_desc': $sort_type = "ORDER BY last_name DESC"; break;
                    case 'type_asc': $sort_type = "ORDER BY user_type ASC"; break;
                    case 'type_desc': $sort_type = "ORDER BY user_type DESC"; break;
                    case 'email_asc': $sort_type = "ORDER BY email ASC"; break;
                    case 'email_desc': $sort_type = "ORDER BY email DESC"; break;
                    case 'create_asc': $sort_type = "ORDER BY created_at ASC"; break;
                    case 'create_desc': $sort_type = "ORDER BY created_at DESC"; break;
                    case 'update_asc': $sort_type = "ORDER BY updated_at ASC"; break;
                    case 'update_desc': $sort_type = "ORDER BY updated_at DESC"; break;
                }
            }

            $search = isset($_GET['search']) ? trim($_GET['search']) : "";
            $sql = "SELECT * FROM `user`";

            if ($search !== "") {
                $sql .= " WHERE 
                    user_id LIKE '%$search%' OR
                    first_name LIKE '%$search%' OR
                    last_name LIKE '%$search%' OR
                    user_type LIKE '%$search%' OR
                    email LIKE '%$search%'";
            }

            $sql .= " $sort_type";
            $result = mysqli_query($conn, $sql);
            ?>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Profile</th>
                            <th>First</th>
                            <th>Last</th>
                            <th>Type</th>
                            <th>Signature</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Created</th>
                            <th>Updated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?= $row['user_id'] ?></td>
                                    <td><img src="uploads/<?= $row['image'] ?>" width="40"></td>
                                    <td><?= $row['first_name'] ?></td>
                                    <td><?= $row['last_name'] ?></td>
                                    <td><?= ucfirst($row['user_type']) ?></td>
                                    <td><img src="signature/<?= $row['signature'] ?>" width="60"></td>
                                    <td><?= $row['email'] ?></td>
                                    <td><?= $row['password'] ?></td>
                                    <td><?= $row['created_at'] ?></td>
                                    <td><?= $row['updated_at'] ?></td>
                                    <td>
                                        <a href="edit_user.php?id=<?= $row['user_id'] ?>&old_image=<?= $row['image'] ?>&first_name=<?= $row['first_name'] ?>&last_name=<?= $row['last_name'] ?>&user_type=<?= $row['user_type'] ?>&old_signature=<?= $row['signature'] ?>&email=<?= $row['email'] ?>&password=<?= $row['password'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="delete_user.php?id=<?= $row['user_id'] ?>"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Delete this user?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="10">No records found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

</body>
</html>
