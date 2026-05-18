<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curriculum Planner | UniPortal</title>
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
        <header class="content-header px-4">
            <div class="d-flex align-items-center">
                <h4 class="fw-bold mb-0 me-3">Curriculum Planner</h4>
                <div class="divider-v mx-3"></div>
                <select class="form-select border-0 fw-bold p-0 shadow-none" style="width: auto; background: transparent; cursor: pointer;">
                    <option>Computer Science Dept</option>
                    <option>Mechanical Engineering</option>
                    <option>Business Administration</option>
                </select>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-dark rounded-pill px-3 btn-sm border"><i class="fas fa-layer-group me-1"></i> Bulk Edit</button>
                <button class="btn btn-indigo rounded-pill px-4 btn-sm"><i class="fas fa-plus me-1"></i> Create Course</button>
            </div>
        </header>

        <div class="content-body p-4">
            <ul class="nav nav-pills custom-pills mb-4" id="pills-tab" role="tablist">
                <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill">100 Level</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="pill">200 Level</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="pill">300 Level</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="pill">400 Level</button></li>
            </ul>

            <div class="row g-4">
                <div class="col-xl-4 col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 course-card">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge bg-primary-soft text-primary rounded-pill">3 Units</span>
                                <div class="dropdown">
                                    <i class="fas fa-ellipsis-v text-muted cursor-pointer" data-bs-toggle="dropdown"></i>
                                    <ul class="dropdown-menu border-0 shadow">
                                        <li><a class="dropdown-item" href="#">Edit Syllabus</a></li>
                                        <li><a class="dropdown-item text-danger" href="#">Archive</a></li>
                                    </ul>
                                </div>
                            </div>
                            <h5 class="fw-bold text-dark mb-1">Introduction to JavaScript</h5>
                            <code class="text-indigo small d-block mb-3">CSC 101 • Core Requirement</code>
                            
                            <div class="course-meta d-flex gap-3 mb-4">
                                <div class="meta-item"><i class="fas fa-user-tie me-1"></i> <small>4 Lecturers</small></div>
                                <div class="meta-item"><i class="fas fa-users me-1"></i> <small>120 Enrolled</small></div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between mt-auto pt-3 border-top">
                                <div class="avatar-group d-flex">
                                    <img src="https://ui-avatars.com/api/?name=LM&background=4e31aa&color=fff" class="avatar-overlap">
                                    <img src="https://ui-avatars.com/api/?name=AD&background=e2e8f0&color=475569" class="avatar-overlap">
                                    <div class="avatar-overlap plus-count">+2</div>
                                </div>
                                <button class="btn btn-link text-indigo text-decoration-none fw-bold p-0">View Details</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 course-card">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge bg-warning-soft text-warning rounded-pill">2 Units</span>
                                <i class="fas fa-ellipsis-v text-muted"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-1">Web Design with Bootstrap</h5>
                            <code class="text-indigo small d-block mb-3">CSC 104 • Elective</code>
                            
                            <div class="course-meta d-flex gap-3 mb-4">
                                <div class="meta-item"><i class="fas fa-user-tie me-1"></i> <small>2 Lecturers</small></div>
                                <div class="meta-item"><i class="fas fa-users me-1"></i> <small>85 Enrolled</small></div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between mt-auto pt-3 border-top">
                                <div class="avatar-group d-flex">
                                    <img src="https://ui-avatars.com/api/?name=FB&background=4e31aa&color=fff" class="avatar-overlap">
                                    <div class="avatar-overlap plus-count">+1</div>
                                </div>
                                <button class="btn btn-link text-indigo text-decoration-none fw-bold p-0">View Details</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>