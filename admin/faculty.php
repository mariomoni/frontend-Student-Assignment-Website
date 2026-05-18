<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Management | UniPortal</title>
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
                    <a href="#"><i class="fas fa-book"></i> <span>Courses</span></a>
                </li>
                <li class="menu-item">
                    <a href="#"><i class="fas fa-wallet"></i> <span>Financials</span></a>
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
                <h4 class="fw-bold mb-0 me-3">Faculty Directory</h4>
                <span class="badge bg-indigo-soft text-indigo rounded-pill fw-normal">482 Staff Members</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-light border rounded-pill px-3 btn-sm"><i class="fas fa-print me-1"></i> Staff List</button>
                <button class="btn btn-indigo rounded-pill px-4 btn-sm"><i class="fas fa-plus-circle me-1"></i> Add Faculty</button>
            </div>
        </header>

        <div class="content-body p-4">
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="bg-white p-3 rounded-4 shadow-sm border-start border-4 border-primary">
                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Active Professors</small>
                        <h4 class="fw-bold mb-0">124</h4>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bg-white p-3 rounded-4 shadow-sm border-start border-4 border-success">
                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Lectures in Progress</pk>
                        <h4 class="fw-bold mb-0">52</h4>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bg-white p-3 rounded-4 shadow-sm border-start border-4 border-warning">
                        <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">On Sabbatical</small>
                        <h4 class="fw-bold mb-0">12</h4>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table align-middle table-hover mb-0 custom-table">
                        <thead>
                            <tr>
                                <th class="ps-4">Faculty Member</th>
                                <th>Designation</th>
                                <th>Department</th>
                                <th>Workload</th>
                                <th>Availability</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <img src="https://ui-avatars.com/api/?name=John+Doe&background=E0E7FF&color=4338CA" class="rounded-circle me-3" width="40">
                                        <div>
                                            <div class="fw-bold text-dark">Prof. John Doe</div>
                                            <div class="small text-muted">j.doe@university.edu</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-light text-dark border fw-normal">Senior Lecturer</span></td>
                                <td><div class="fw-medium">Computer Science</div></td>
                                <td>
                                    <div class="d-flex align-items-center" style="width: 100px;">
                                        <div class="progress flex-grow-1" style="height: 6px;">
                                            <div class="progress-bar bg-primary" style="width: 75%;"></div>
                                        </div>
                                        <small class="ms-2 text-muted">75%</small>
                                    </div>
                                </td>
                                <td><span class="status-pill status-success">In Campus</span></td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-icon"><i class="fas fa-calendar-days text-muted"></i></button>
                                    <button class="btn btn-icon"><i class="fas fa-ellipsis-vertical text-muted"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <img src="https://ui-avatars.com/api/?name=Sarah+Smith&background=FEF3C7&color=B45309" class="rounded-circle me-3" width="40">
                                        <div>
                                            <div class="fw-bold text-dark">Dr. Sarah Smith</div>
                                            <div class="small text-muted">s.smith@university.edu</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-light text-dark border fw-normal">Associate Prof.</span></td>
                                <td><div class="fw-medium">Mechanical Eng.</div></td>
                                <td>
                                    <div class="d-flex align-items-center" style="width: 100px;">
                                        <div class="progress flex-grow-1" style="height: 6px;">
                                            <div class="progress-bar bg-success" style="width: 30%;"></div>
                                        </div>
                                        <small class="ms-2 text-muted">30%</small>
                                    </div>
                                </td>
                                <td><span class="status-pill status-warning">Away</span></td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-icon"><i class="fas fa-calendar-days text-muted"></i></button>
                                    <button class="btn btn-icon"><i class="fas fa-ellipsis-vertical text-muted"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>