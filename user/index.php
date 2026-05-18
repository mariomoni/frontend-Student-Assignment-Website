<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduFlow | Professional Assignment Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body>

    <div class="main-wrapper">
        <nav id="sidebar" class="sidebar-professional">
            <div class="sidebar-header">
                <div class="logo-box">EF</div>
                <span class="brand-text">EduFlow</span>
            </div>
            
            <ul class="nav-links">
                <li class="active"><a href="index.php"><i class="fas fa-th-large"></i> <span>Overview</span></a></li>
                <li><a href="courses.php"><i class="fas fa-book"></i> <span>My Courses</span></a></li>
                <li><a href="assignments.php"><i class="fas fa-file-alt"></i> <span>Assignments</span></a></li>
                <li><a href="grades.php"><i class="fas fa-chart-line"></i> <span>Grades</span></a></li>
                <li class="nav-spacer"></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> <span>Settings</span></a></li>
            </ul>
        </nav>

        <main class="content-area">
            <header class="top-nav d-flex justify-content-between align-items-center">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search tasks...">
                </div>
                <div class="user-profile d-flex align-items-center">
                    <div class="notifications me-3">
                        <i class="far fa-bell"></i>
                        <span class="dot"></span>
                    </div>
                    <img src="https://ui-avatars.com/api/?name=User&background=4e73df&color=fff" alt="Avatar" class="avatar">
                </div>
            </header>

            <div class="container-fluid py-4">
                <h2 class="mb-4 fw-bold">Academic Dashboard</h2>
                
                <div class="row g-4 mb-5">
                    <div class="col-md-3">
                        <div class="stat-card animate__animated animate__fadeIn">
                            <span class="stat-label">Pending</span>
                            <div class="d-flex align-items-center">
                                <h3 class="mb-0">08</h3>
                                <span class="ms-2 badge-low">Due soon</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card animate__animated animate__fadeIn" style="animation-delay: 0.1s">
                            <span class="stat-label">Completed</span>
                            <h3 class="mb-0">24</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card animate__animated animate__fadeIn" style="animation-delay: 0.2s">
                            <span class="stat-label">Avg. Grade</span>
                            <h3 class="mb-0">A-</h3>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 animate__animated animate__fadeInUp">
                    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between">
                        <h5 class="mb-0 fw-bold">Active Assignments</h5>
                        <button class="btn btn-sm btn-primary">View All</button>
                    </div>
                    <div class="table-responsive p-3">
                        <table class="table align-middle custom-table">
                            <thead>
                                <tr>
                                    <th>Assignment Name</th>
                                    <th>Subject</th>
                                    <th>Deadline</th>
                                    <th>Progress</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="assignment-table-body">
                                </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/dist/js/bootstrap.bundle.min.js"></script>
    <script src="asset/js/main.js"></script>
</body>
</html>