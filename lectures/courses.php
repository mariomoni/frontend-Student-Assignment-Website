<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses | SIT Faculty</title>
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
                <li><a href="index.php"><i class="fas fa-th-large"></i> <span>Overview</span></a></li>
                <li class="active"><a href="courses.php"><i class="fas fa-book"></i> <span>My Courses</span></a></li>
                <li><a href="assignments.php"><i class="fas fa-file-alt"></i> <span>Assignments</span></a></li>
                <li><a href="grades.php"><i class="fas fa-chart-line"></i> <span>Grades</span></a></li>
                <li class="nav-spacer"></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> <span>Settings</span></a></li>
            </ul>
        </nav>

        <main class="flex-grow-1">
            <header class="bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center sticky-top">
                <h5 class="fw-bold mb-0 text-navy">Course Repository</h5>
                <div class="d-flex align-items-center gap-3">
                    <div class="search-box d-none d-md-block">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="text" class="form-control bg-light border-0" placeholder="Search courses...">
                        </div>
                    </div>
                    <button class="btn btn-navy btn-sm px-3 rounded-pill">+ Add Course</button>
                </div>
            </header>

            <div class="p-4 p-lg-5">
                <div class="d-flex gap-2 mb-4 overflow-auto pb-2">
                    <button class="btn btn-navy btn-sm rounded-pill px-4">All Modules</button>
                    <button class="btn btn-outline-secondary btn-sm rounded-pill px-4">Undergraduate</button>
                    <button class="btn btn-outline-secondary btn-sm rounded-pill px-4">Postgraduate</button>
                    <button class="btn btn-outline-secondary btn-sm rounded-pill px-4">Archived</button>
                </div>

                <div class="row g-4">
                    <div class="col-xl-4 col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100 course-card">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="course-icon bg-navy-soft text-navy rounded-3 p-3">
                                        <i class="fas fa-code fs-4"></i>
                                    </div>
                                    <span class="badge bg-gold text-navy fw-bold">Active</span>
                                </div>
                                <h6 class="text-muted small fw-bold mb-1">CSC 301</h6>
                                <h5 class="fw-bold mb-3 text-navy">Advanced Web Logic & UI Integration</h5>
                                
                                <div class="d-flex align-items-center mb-4">
                                    <div class="progress flex-grow-1" style="height: 6px;">
                                        <div class="progress-bar bg-navy" style="width: 65%;"></div>
                                    </div>
                                    <span class="ms-3 small fw-bold text-muted">65% Syllabus</span>
                                </div>

                                <div class="row g-2 border-top pt-3">
                                    <div class="col-6">
                                        <small class="text-muted d-block">Students</small>
                                        <span class="fw-bold">128 Total</span>
                                    </div>
                                    <div class="col-6 text-end">
                                        <small class="text-muted d-block">Next Class</small>
                                        <span class="fw-bold">Wed, 10 AM</span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-white border-0 p-4 pt-0">
                                <a href="#" class="btn btn-outline-navy w-100 rounded-3 fw-bold">Manage Course</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100 course-card">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="course-icon bg-gold-soft text-gold rounded-3 p-3">
                                        <i class="fas fa-calculator fs-4"></i>
                                    </div>
                                    <span class="badge bg-gold text-navy fw-bold">Active</span>
                                </div>
                                <h6 class="text-muted small fw-bold mb-1">MAT 202</h6>
                                <h5 class="fw-bold mb-3 text-navy">Discrete Structures & Theory</h5>
                                
                                <div class="d-flex align-items-center mb-4">
                                    <div class="progress flex-grow-1" style="height: 6px;">
                                        <div class="progress-bar bg-navy" style="width: 40%;"></div>
                                    </div>
                                    <span class="ms-3 small fw-bold text-muted">40% Syllabus</span>
                                </div>

                                <div class="row g-2 border-top pt-3">
                                    <div class="col-6">
                                        <small class="text-muted d-block">Students</small>
                                        <span class="fw-bold">94 Total</span>
                                    </div>
                                    <div class="col-6 text-end">
                                        <small class="text-muted d-block">Next Class</small>
                                        <span class="fw-bold">Fri, 2 PM</span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-white border-0 p-4 pt-0">
                                <a href="#" class="btn btn-outline-navy w-100 rounded-3 fw-bold">Manage Course</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100 course-card">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div class="course-icon bg-light text-muted rounded-3 p-3">
                                        <i class="fas fa-feather-alt fs-4"></i>
                                    </div>
                                    <span class="badge bg-light text-muted">Completed</span>
                                </div>
                                <h6 class="text-muted small fw-bold mb-1">ENG 101</h6>
                                <h5 class="fw-bold mb-3 text-muted">Technical Report Writing</h5>
                                
                                <div class="d-flex align-items-center mb-4 opacity-50">
                                    <div class="progress flex-grow-1" style="height: 6px;">
                                        <div class="progress-bar bg-success" style="width: 100%;"></div>
                                    </div>
                                    <span class="ms-3 small fw-bold text-muted">100%</span>
                                </div>

                                <div class="row g-2 border-top pt-3 opacity-50">
                                    <div class="col-6">
                                        <small class="text-muted d-block">Students</small>
                                        <span class="fw-bold">210 Total</span>
                                    </div>
                                    <div class="col-6 text-end">
                                        <small class="text-muted d-block">Semester</small>
                                        <span class="fw-bold">Rain 2025</span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-white border-0 p-4 pt-0">
                                <a href="#" class="btn btn-light w-100 rounded-3 fw-bold border">View Archive</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </main>
    </div>

</body>
</html>