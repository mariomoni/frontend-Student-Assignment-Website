<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Assignments | SIT Assign</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body class="bg-light">

    <div class="top-meta py-2 bg-navy text-white-50 text-center">
        <small class="ls-1 text-uppercase">Savannah Institute of Technology • Affiliated to AE-FUNAI</small>
    </div>

    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <i class="fas fa-file-signature text-navy fs-3 me-2"></i>
                <span class="fw-bold fs-4 text-navy">SIT<span class="text-gold">Assign</span></span>
            </a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-3">
                    <li class="nav-item"><a class="nav-link px-3" href="tasks.php">My Tasks</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="guide.php">Submission Guide</a></li>
                    <li class="nav-item ms-lg-3">
                        <a href="login.php" class="btn btn-navy rounded-1 px-4 shadow-sm">
                             Student Login <i class="fas fa-arrow-right ms-2 small"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-3">
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-3 px-2">Task Categories</h6>
                        <div class="list-group list-group-flush small">
                            <a href="#" class="list-group-item list-group-item-action border-0 rounded-2 active d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-list-ul me-2"></i> All Tasks</span>
                                <span class="badge bg-white text-navy rounded-pill">12</span>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action border-0 rounded-2 d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-clock me-2 text-danger"></i> Pending</span>
                                <span class="badge bg-danger-soft text-danger rounded-pill">4</span>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action border-0 rounded-2 d-flex justify-content-between align-items-center">
                                <span><i class="fas fa-check-circle me-2 text-success"></i> Submitted</span>
                                <span class="badge bg-light text-muted rounded-pill">8</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-3 bg-navy text-white p-4">
                    <h5 class="fw-bold mb-2">GPA Tracker</h5>
                    <p class="small opacity-75">Your current semester progress under SIT guidelines.</p>
                    <h2 class="fw-bold text-gold mb-0">3.82 / 4.0</h2>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold academic-serif mb-0">Current Assignments</h4>
                    <div class="dropdown">
                        <button class="btn btn-white border shadow-sm dropdown-toggle rounded-pill btn-sm px-3" data-bs-toggle="dropdown">
                            Sort by: Deadline
                        </button>
                        <ul class="dropdown-menu border-0 shadow">
                            <li><a class="dropdown-item" href="#">Newest First</a></li>
                            <li><a class="dropdown-item" href="#">Priority</a></li>
                        </ul>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-3 mb-3 task-card border-start border-5 border-danger">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge bg-danger-soft text-danger me-2">Urgent</span>
                                    <code class="text-navy fw-bold">CSC 301</code>
                                </div>
                                <h5 class="fw-bold mb-1">Advanced Web Logic & UI Integration</h5>
                                <p class="text-muted small mb-0">Instructor: Prof. Augustine Noko • Submission Type: PDF/ZIP</p>
                            </div>
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <div class="mb-2">
                                    <small class="text-muted d-block">Deadline</small>
                                    <span class="fw-bold text-danger">Tomorrow, 11:59 PM</span>
                                </div>
                                <button class="btn btn-navy px-4">Submit Work</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-3 mb-3 task-card border-start border-5 border-warning">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge bg-warning-soft text-warning me-2">In Progress</span>
                                    <code class="text-navy fw-bold">MAT 202</code>
                                </div>
                                <h5 class="fw-bold mb-1">Discrete Structures & Computational Theory</h5>
                                <p class="text-muted small mb-0">Instructor: Dr. Sarah Smith • Submission Type: Online Form</p>
                            </div>
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <div class="mb-2">
                                    <small class="text-muted d-block">Deadline</small>
                                    <span class="fw-bold">02 May, 2026</span>
                                </div>
                                <button class="btn btn-outline-navy px-4">Continue</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-3 mb-3 task-card border-start border-5 border-success opacity-75">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="badge bg-success-soft text-success me-2">Graded</span>
                                    <code class="text-navy fw-bold">ENG 101</code>
                                </div>
                                <h5 class="fw-bold mb-1">Technical Communication & Ethics</h5>
                                <p class="text-muted small mb-0">Score: <span class="fw-bold text-success">92/100 (A)</span></p>
                            </div>
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <button class="btn btn-light border px-4">View Review</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>