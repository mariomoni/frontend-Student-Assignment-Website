<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | UniPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body class="admin-dashboard-layout">

    <nav id="sidebar" class="sidebar-main">
        <div class="sidebar-header">
            <div class="logo-wrapper">
                <i class="fas fa-shield-cat"></i>
                <span class="logo-text">Uni<b>Admin</b></span>
            </div>
            <button id="sidebarCollapse" class="btn-toggle d-none d-md-block">
                <i class="fas fa-bars-staggered"></i>
            </button>
        </div>

        <div class="sidebar-user-card">
            <div class="user-avatar">
                <img src="https://ui-avatars.com/api/?name=Admin&background=4e31aa&color=fff" alt="Admin">
                <span class="status-indicator online"></span>
            </div>
            <div class="user-info">
                <p class="user-name">Linus Mario</p>
                <p class="user-role">System Controller</p>
            </div>
        </div>

        <div class="sidebar-menu-wrapper">
            <small class="menu-label">Main Operations</small>
            <ul class="menu-list">
                <li class="menu-item active">
                    <a href="index.php"><i class="fas fa-chart-line"></i> <span>Dashboard</span></a>
                </li>
                <li class="menu-item">
                    <a href="students.php"><i class="fas fa-user-graduate"></i> <span>Students</span></a>
                </li>
                <li class="menu-item">
                    <a href="faculty.php"><i class="fas fa-chalkboard-teacher"></i> <span>Faculty</span></a>
                </li>
            </ul>

            <small class="menu-label">Management</small>
            <ul class="menu-list">
                <li class="menu-item">
                    <a href="courses.php"><i class="fas fa-book"></i> <span>Courses</span></a>
                </li>
                <li class="menu-item">
                    <a href="financials.php"><i class="fas fa-wallet"></i> <span>Financials</span></a>
                </li>
            </ul>
        </div>

        <div class="sidebar-bottom">
            <a href="logout.php" class="logout-link">
                <i class="fas fa-right-from-bracket"></i>
                <span>Sign Out</span>
            </a>
        </div>
    </nav>

    <main class="main-content">
        <header class="content-header">
            <div class="header-left">
                <h5 class="m-0 fw-bold">Overview</h5>
            </div>
            <div class="header-right d-flex align-items-center">
                <div class="search-box me-3">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search system...">
                </div>
                <div class="notifications me-3">
                    <i class="far fa-bell"></i>
                    <span class="notif-dot"></span>
                </div>
                <div class="profile-pill">
                    <img src="https://ui-avatars.com/api/?name=LM&background=f0f2f5&color=4e31aa" width="28">
                </div>
            </div>
        </header>

        <div class="content-body">
            <div class="container-fluid">
                <div class="welcome-banner mb-4">
                    <h2>Welcome back, linusmario</h2>
                    <p>Here is what's happening with the university portal today.</p>
                </div>
                
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="kpi-card">
                            <div class="kpi-icon"><i class="fas fa-users"></i></div>
                            <div class="kpi-data">
                                <span class="kpi-val">12,450</span>
                                <span class="kpi-title">Active Students</span>
                            </div>
                        </div>
                    </div>
                    </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarCollapse').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('collapsed');
        });
    </script>
</body>
</html>