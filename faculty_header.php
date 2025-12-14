<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        .faculty-navbar {
            background: linear-gradient(135deg, #232526, #414345);
            padding: 0.8rem 1.2rem;
        }

        .faculty-navbar .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.6px;
            font-size: 1.05rem;
        }

        .faculty-btn {
            color: #fff;
            border-radius: 18px;
            padding: 6px 14px;
            font-size: 0.85rem;
            transition: all 0.25s ease;
        }

        .faculty-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-1px);
        }

        .logout-btn {
            border-radius: 18px;
            font-size: 0.85rem;
        }

        a,
        .nav-btn {
            text-decoration: none;
        }
    </style>
</head>

<nav class="navbar navbar-expand-lg navbar-dark faculty-navbar">
    <div class="container-fluid">

        <span class="navbar-brand">
            <i class="bi bi-person-badge-fill me-1"></i>
            Faculty Dashboard
        </span>

        <div class="d-flex align-items-center gap-2">

            <a href="faculty_dashboard.php" class="faculty-btn">
                <i class="bi bi-people-fill me-1"></i> Classes
            </a>

            <a href="logout.php" class="btn btn-danger logout-btn">
                <i class="bi bi-box-arrow-right"></i>
            </a>

        </div>
    </div>
</nav>