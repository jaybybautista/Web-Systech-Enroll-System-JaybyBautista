<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        .admin-navbar {
            background: linear-gradient(135deg, #141e30, #243b55);
            padding: 0.85rem 1.3rem;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
        }

        .admin-navbar .navbar-brand {
            font-weight: 800;
            letter-spacing: 0.8px;
            font-size: 1.05rem;
        }

        .admin-btn {
            color: #fff;
            border-radius: 20px;
            padding: 6px 14px;
            font-size: 0.85rem;
            transition: all 0.25s ease;
            background: rgba(255, 255, 255, 0.08);
        }

        .admin-btn:hover {
            background: rgba(255, 255, 255, 0.18);
            transform: translateY(-1px);
        }

        .admin-btn.active {
            background: #ffc107;
            color: #000;
            font-weight: 600;
        }

        .admin-logout {
            border-radius: 20px;
            font-size: 0.85rem;
        }

        a,
        .admin-btn {
            text-decoration: none;
        }
    </style>
</head>

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark admin-navbar">
    <div class="container-fluid">

        <span class="navbar-brand">
            <i class="bi bi-shield-lock-fill me-1"></i>
            Enrollment System · Admin
        </span>

        <div class="d-flex align-items-center gap-2 flex-wrap">

            <a href="admin_dashboard.php" class="admin-btn">
                <i class="bi bi-people-fill me-1"></i> Users
            </a>

            <a href="add_user.php" class="admin-btn">
                <i class="bi bi-person-plus-fill me-1"></i> Add User
            </a>

            <a href="subjects.php" class="admin-btn">
                <i class="bi bi-book-fill me-1"></i> Subjects
            </a>

            <a href="prerequisites.php" class="admin-btn">
                <i class="bi bi-diagram-3-fill me-1"></i> Prerequisites
            </a>

            <a href="overrides.php" class="admin-btn">
                <i class="bi bi-unlock-fill me-1"></i> Overrides
            </a>

            <a href="logout.php" class="btn btn-danger admin-logout ms-1">
                <i class="bi bi-box-arrow-right"></i>
            </a>

        </div>
    </div>
</nav>