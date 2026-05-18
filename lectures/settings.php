<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings | SIT Faculty</title>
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
                <li><a href="grades.php"><i class="fas fa-chart-line"></i> <span>Grades</span></a></li>
                <li class="nav-spacer"></li>
                <li class="active"><a href="settings.php"><i class="fas fa-cog"></i> <span>Settings</span></a></li>
            </ul>
        </nav>

        <main class="flex-grow-1">
            <header class="bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center sticky-top">
                <h5 class="fw-bold mb-0 text-navy">Account Settings</h5>
                <button class="btn btn-navy btn-sm px-4 rounded-pill">Save All Changes</button>
            </header>

            <div class="p-4 p-lg-5">
                <div class="row">
                    <div class="col-lg-3 mb-4">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                            <div class="list-group list-group-flush settings-nav">
                                <a href="#profile" class="list-group-item list-group-item-action active border-0 py-3">
                                    <i class="fas fa-user-circle me-2"></i> Profile Info
                                </a>
                                <a href="#security" class="list-group-item list-group-item-action border-0 py-3">
                                    <i class="fas fa-shield-alt me-2"></i> Password & Security
                                </a>
                                <a href="#notifications" class="list-group-item list-group-item-action border-0 py-3">
                                    <i class="fas fa-bell me-2"></i> Notifications
                                </a>
                                <a href="#institutional" class="list-group-item list-group-item-action border-0 py-3">
                                    <i class="fas fa-university me-2"></i> Institutional Data
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-9">
                        <div class="card border-0 shadow-sm rounded-4 mb-4">
                            <div class="card-header bg-white border-0 pt-4 px-4">
                                <h6 class="fw-bold mb-0">Public Profile</h6>
                            </div>
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center mb-4 pb-4 border-bottom">
                                    <div class="position-relative">
                                        <img src="https://ui-avatars.com/api/?name=AN&background=002147&color=fff" class="rounded-circle border border-4 border-white shadow-sm" width="100">
                                        <button class="btn btn-sm btn-gold rounded-circle position-absolute bottom-0 end-0 p-2 border border-2 border-white">
                                            <i class="fas fa-camera"></i>
                                        </button>
                                    </div>
                                    <div class="ms-4">
                                        <h5 class="fw-bold mb-1">Prof. Augustine Noko</h5>
                                        <p class="text-muted small mb-0">Head of Department, Computer Science</p>
                                        <p class="text-muted small">SIT-FAC-2026-001</p>
                                    </div>
                                </div>

                                <form>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold text-muted">TITLE & FULL NAME</label>
                                            <input type="text" class="form-control bg-light border-0" value="Prof. Augustine Noko">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold text-muted">INSTITUTIONAL EMAIL</label>
                                            <input type="email" class="form-control bg-light border-0" value="a.noko@sit-portal.edu" readonly>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small fw-bold text-muted">FACULTY BIOGRAPHY (Brief)</label>
                                            <textarea class="form-control bg-light border-0" rows="3">Specialist in Distributed Systems and Advanced Web Logic. Faculty lead at Savannah Institute of Technology.</textarea>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm rounded-4 mb-4">
                            <div class="card-header bg-white border-0 pt-4 px-4">
                                <h6 class="fw-bold mb-0">Security & Authentication</h6>
                            </div>
                            <div class="card-body p-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-muted">CURRENT PASSWORD</label>
                                        <input type="password" class="form-control bg-light border-0" placeholder="••••••••">
                                    </div>
                                    <div class="col-md-6"></div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-muted">NEW PASSWORD</label>
                                        <input type="password" class="form-control bg-light border-0">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-muted">CONFIRM NEW PASSWORD</label>
                                        <input type="password" class="form-control bg-light border-0">
                                    </div>
                                </div>
                                <div class="mt-4 p-3 bg-navy-soft rounded-3 d-flex align-items-center">
                                    <i class="fas fa-shield-virus text-navy me-3 fs-4"></i>
                                    <div class="small">
                                        <p class="fw-bold mb-0">Two-Factor Authentication (2FA)</p>
                                        <p class="text-muted mb-0">Highly recommended for faculty accounts to protect student data.</p>
                                    </div>
                                    <div class="form-check form-switch ms-auto">
                                        <input class="form-check-input" type="checkbox" checked>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm rounded-4 border-start border-danger border-5">
                            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold text-danger mb-1">Deactivate Account</h6>
                                    <p class="small text-muted mb-0">Temporarily disable your faculty access. All course data remains safe.</p>
                                </div>
                                <button class="btn btn-outline-danger btn-sm px-4">Request Deactivation</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

</body>
</html>