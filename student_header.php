<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        .student-navbar {
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            padding: 0.8rem 1.2rem;
        }

        .student-navbar .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
            font-size: 1.1rem;
        }

        .nav-btn {
            color: #fff;
            border-radius: 20px;
            padding: 6px 14px;
            font-size: 0.85rem;
            transition: all 0.25s ease;
        }

        .nav-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-1px);
        }

        .nav-btn.active {
            background: rgba(255, 255, 255, 0.25);
            font-weight: 600;
        }

        .enroll-btn {
            border-radius: 20px;
            font-size: 0.85rem;
            padding: 6px 16px;
            font-weight: 600;
        }

        .logout-btn {
            border-radius: 20px;
            font-size: 0.85rem;
        }

        a, .nav-btn {
            text-decoration: none;
        }
    </style>
</head>

<nav class="navbar navbar-expand-lg navbar-dark student-navbar">
    <div class="container-fluid">

        <span class="navbar-brand">
            <i class="bi bi-mortarboard-fill me-1"></i>
            Student Portal
        </span>

        <div class="d-flex align-items-center gap-2">

            <a href="student_dashboard.php" class="nav-btn">
                <i class="bi bi-speedometer2 me-1"></i> Dashboard
            </a>

            <a href="subject_student.php" class="nav-btn">
                <i class="bi bi-journal-text me-1"></i> My Subjects
            </a>

            <a href="enroll_subjects.php" class="btn btn-outline-success enroll-btn">
                <i class="bi bi-plus-circle me-1"></i> Enroll
            </a>

            <a href="profile.php" class="nav-btn">
                <i class="bi bi-person-circle me-1"></i> Profile
            </a>

            <a href="logout.php" class="btn btn-danger logout-btn">
                <i class="bi bi-box-arrow-right"></i>
            </a>

        </div>
    </div>
</nav>