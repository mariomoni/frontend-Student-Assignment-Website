<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grade Management | SIT Faculty</title>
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
                <li><a href="courses.php"><i class="fas fa-book"></i> <span>My Courses</span></a></li>
                <li><a href="assignments.php"><i class="fas fa-file-alt"></i> <span>Assignments</span></a></li>
                <li class="active"><a href="grades.php"><i class="fas fa-chart-line"></i> <span>Grades</span></a></li>
                <li class="nav-spacer"></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> <span>Settings</span></a></li>
            </ul>
        </nav>

        <main class="flex-grow-1">
            <header class="bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center sticky-top">
                <h5 class="fw-bold mb-0 text-navy">Academic Assessment & Grading</h5>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-navy btn-sm px-3 rounded-pill"><i class="fas fa-file-export me-2"></i>Export CSV</button>
                    <button class="btn btn-gold btn-sm px-4 rounded-pill">Publish Results</button>
                </div>
            </header>

            <div class="p-4 p-lg-5">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-3">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-4">
                                <select class="form-select border-0 bg-light fw-bold">
                                    <option>CSC 301 - Advanced Web Logic</option>
                                    <option>MAT 202 - Discrete Structures</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select class="form-select border-0 bg-light">
                                    <option>All Assignments</option>
                                    <option>Phase 1: UI Design</option>
                                    <option>Final Project</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-search"></i></span>
                                    <input type="text" class="form-control border-0 bg-light" placeholder="Search student name or reg number...">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0">Student Score Sheet</h6>
                        <span class="small text-muted">Showing 128 Enrolled Students</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Student Identity</th>
                                    <th>Reg. Number</th>
                                    <th>Submission</th>
                                    <th>Originality</th>
                                    <th>Score (%)</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-navy text-white rounded-circle me-2 d-flex align-items-center justify-content-center">LM</div>
                                            <div>
                                                <p class="mb-0 fw-bold small">linusmario</p>
                                                <small class="text-muted" style="font-size: 0.7rem;">CSC Dept.</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><code class="text-navy fw-bold">UG26-1029</code></td>
                                    <td>
                                        <a href="#" class="text-decoration-none small fw-bold text-navy">
                                            <i class="fas fa-download me-1"></i> solution.zip
                                        </a>
                                    </td>
                                    <td><span class="badge bg-success-soft text-success">98% Unique</span></td>
                                    <td style="width: 150px;">
                                        <input type="number" class="form-control form-control-sm border-navy-subtle" value="85" max="100">
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-navy rounded-pill px-3">Update</button>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-secondary text-white rounded-circle me-2 d-flex align-items-center justify-content-center">JD</div>
                                            <div>
                                                <p class="mb-0 fw-bold small">John Doe</p>
                                                <small class="text-muted" style="font-size: 0.7rem;">CSC Dept.</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><code class="text-navy fw-bold">UG26-1140</code></td>
                                    <td>
                                        <a href="#" class="text-decoration-none small fw-bold text-navy">
                                            <i class="fas fa-download me-1"></i> project_v2.pdf
                                        </a>
                                    </td>
                                    <td><span class="badge bg-danger-soft text-danger">42% Match</span></td>
                                    <td>
                                        <input type="number" class="form-control form-control-sm border-danger-subtle" placeholder="--">
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-navy rounded-pill px-3">Grade</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="alert bg-navy text-white border-0 rounded-4 p-4 d-flex align-items-center">
                            <i class="fas fa-info-circle fs-2 me-3 text-gold"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Batch Grading Mode</h6>
                                <p class="small mb-0 opacity-75">Scores are saved locally as drafts until the <strong>"Publish Results"</strong> button is clicked for board review.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

</body>
</html>