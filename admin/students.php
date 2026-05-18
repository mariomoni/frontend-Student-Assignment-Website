<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management | UniPortal</title>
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
                <h4 class="fw-bold mb-0 me-3">Student Registry</h4>
                <span class="badge bg-light text-muted border rounded-pill fw-normal">4,250 Total</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm rounded-pill px-3"><i class="fas fa-download"></i> Export</button>
                <button class="btn btn-primary btn-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                    <i class="fas fa-plus"></i> Enroll New
                </button>
            </div>
        </header>

        <div class="content-body p-4">
            <div class="filter-toolbar bg-white shadow-sm rounded-4 p-3 mb-4 d-flex flex-wrap gap-3 align-items-center">
                <div class="search-input-group flex-grow-1">
                    <i class="fas fa-search text-muted"></i>
                    <input type="text" placeholder="Filter by name, ID, or department..." class="form-control border-0 shadow-none">
                </div>
                <div class="divider-v"></div>
                <select class="form-select border-0 bg-light rounded-3 w-auto shadow-none py-2">
                    <option>All Levels</option>
                    <option>100 Level</option>
                    <option>200 Level</option>
                    <option>300 Level</option>
                    <option>400 Level</option>
                </select>
                <select class="form-select border-0 bg-light rounded-3 w-auto shadow-none py-2">
                    <option>Status: All</option>
                    <option>Verified</option>
                    <option>Pending</option>
                    <option>Suspended</option>
                </select>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table align-middle table-hover mb-0 custom-table">
                        <thead>
                            <tr>
                                <th class="ps-4">Student</th>
                                <th>Registry ID</th>
                                <th>Course & Department</th>
                                <th>Compliance</th>
                                <th class="text-end pe-4">Options</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle bg-primary-soft text-primary me-3">OF</div>
                                        <div>
                                            <div class="fw-bold text-dark">Okorie Francis</div>
                                            <div class="small text-muted">francis.o@uni.edu</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="text-monospace fw-medium">#UG26-1029</span></td>
                                <td>
                                    <div class="fw-medium">B.Eng Mechanical</div>
                                    <div class="small text-muted">Engineering Faculty</div>
                                </td>
                                <td><span class="status-pill status-success">Verified</span></td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-icon"><i class="fas fa-pen-to-square"></i></button>
                                    <button class="btn btn-icon text-danger"><i class="fas fa-trash-can"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle bg-warning-soft text-warning me-3">AN</div>
                                        <div>
                                            <div class="fw-bold text-dark">Augustine Noko</div>
                                            <div class="small text-muted">noko.a@uni.edu</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="text-monospace fw-medium">#UG26-8834</span></td>
                                <td>
                                    <div class="fw-medium">B.Sc Economics</div>
                                    <div class="small text-muted">Social Sciences</div>
                                </td>
                                <td><span class="status-pill status-warning">Reviewing</span></td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-icon"><i class="fas fa-pen-to-square"></i></button>
                                    <button class="btn btn-icon text-danger"><i class="fas fa-trash-can"></i></button>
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