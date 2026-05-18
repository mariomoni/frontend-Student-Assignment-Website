<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Overview | SIT Assign</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body class="bg-light">

    <div class="d-flex">
        <nav id="sidebar" class="sidebar-professional">
            <div class="sidebar-header">
                <div class="logo-box">SIT</div>
                <span class="brand-text">SIT Assign</span>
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

        <main class="flex-grow-1">
            <header class="bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center sticky-top">
                <div class="d-flex align-items-center">
                    <h5 class="fw-bold mb-0 me-3">Dashboard Overview</h5>
                    <span class="badge bg-gold-soft text-gold border border-gold-subtle small">Semester II, 2026</span>
                </div>
                <div class="user-profile d-flex align-items-center">
                    <div class="text-end me-3 d-none d-md-block">
                        <p class="small mb-0 fw-bold">Prof. Augustine Noko</p>
                        <p class="small mb-0 text-muted" style="font-size: 0.7rem;">Head of Dept, Computer Science</p>
                    </div>
                    <img src="https://ui-avatars.com/api/?name=AN&background=002147&color=fff" class="rounded-circle border border-2 border-gold" width="40">
                </div>
            </header>

            <div class="p-4 p-lg-5">
                <div class="row g-4 mb-5">
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-3 p-4 bg-white border-bottom border-3 border-navy">
                            <small class="text-muted fw-bold text-uppercase ls-1">Active Courses</small>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <h2 class="fw-bold mb-0">04</h2>
                                <i class="fas fa-book-reader text-navy opacity-25 fs-1"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-3 p-4 bg-white border-bottom border-3 border-gold">
                            <small class="text-muted fw-bold text-uppercase ls-1">Submissions</small>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <h2 class="fw-bold mb-0">1,204</h2>
                                <i class="fas fa-cloud-upload-alt text-gold opacity-50 fs-1"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-3 p-4 bg-white border-bottom border-3 border-danger">
                            <small class="text-muted fw-bold text-uppercase ls-1">To Grade</small>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <h2 class="fw-bold mb-0 text-danger">48</h2>
                                <i class="fas fa-exclamation-circle text-danger opacity-25 fs-1"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-3 p-4 bg-white border-bottom border-3 border-success">
                            <small class="text-muted fw-bold text-uppercase ls-1">Pass Rate</small>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <h2 class="fw-bold mb-0 text-success">88%</h2>
                                <i class="fas fa-graduation-cap text-success opacity-25 fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-header bg-white border-0 py-4 px-4">
                                <h6 class="fw-bold mb-0"><i class="fas fa-history me-2 text-navy"></i> Recent Submission Activity</h6>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="bg-light">
                                            <tr>
                                                <th class="ps-4">Student</th>
                                                <th>Course</th>
                                                <th>Assignment</th>
                                                <th>Status</th>
                                                <th class="text-end pe-4">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://ui-avatars.com/api/?name=LM&background=f1f5f9" class="rounded-circle me-2" width="30">
                                                        <span class="small fw-bold">linusmario</span>
                                                    </div>
                                                </td>
                                                <td><span class="badge bg-navy-soft text-navy">CSC 301</span></td>
                                                <td><span class="small">Web UI Phase 1</span></td>
                                                <td><span class="badge bg-success-soft text-success">Submitted</span></td>
                                                <td class="text-end pe-4"><button class="btn btn-sm btn-navy px-3">Grade</button></td>
                                            </tr>
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="d-flex align-items-center">
                                                        <img src="https://ui-avatars.com/api/?name=JD&background=f1f5f9" class="rounded-circle me-2" width="30">
                                                        <span class="small fw-bold">John Doe</span>
                                                    </div>
                                                </td>
                                                <td><span class="badge bg-navy-soft text-navy">MAT 202</span></td>
                                                <td><span class="small">Discrete Logic</span></td>
                                                <td><span class="badge bg-warning-soft text-warning">Late</span></td>
                                                <td class="text-end pe-4"><button class="btn btn-sm btn-navy px-3">Grade</button></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer bg-white border-0 text-center py-3">
                                <a href="grades.php" class="small fw-bold text-navy text-decoration-none">View All Submissions</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm rounded-4 bg-navy text-white mb-4">
                            <div class="card-body p-4 text-center">
                                <i class="fas fa-plus-circle fs-1 text-gold mb-3"></i>
                                <h5 class="fw-bold">Ready to publish?</h5>
                                <p class="small opacity-75">Create your next assignment brief for students.</p>
                                <a href="assignments.php" class="btn btn-gold text-navy fw-bold w-100 rounded-pill mt-2">Create Assignment</a>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-header bg-white border-0 py-3 px-4">
                                <h6 class="fw-bold mb-0">Departmental Notice</h6>
                            </div>
                            <div class="card-body px-4">
                                <div class="alert alert-warning border-0 small">
                                    <i class="fas fa-info-circle me-2"></i> AE-FUNAI Board Review is scheduled for May 15th. Ensure all grades are uploaded.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

</body>
</html>