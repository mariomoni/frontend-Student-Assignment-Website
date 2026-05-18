<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings | UniPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body>

    <div class="main-wrapper">
        <nav id="sidebar" class="sidebar-professional">
            <div class="sidebar-header">
                <div class="logo-box text-white"><i class="fas fa-university"></i></div>
                <span class="brand-text">UniPortal</span>
            </div>
            <ul class="nav-links">
                <li><a href="index.php"><i class="fas fa-columns"></i> <span>Student Dashboard</span></a></li>
                <li><a href="courses.php"><i class="fas fa-graduation-cap"></i> <span>My Curriculum</span></a></li>
                <li><a href="assignments.php"><i class="fas fa-edit"></i> <span>Assignments</span></a></li>
                <li><a href="grades.php"><i class="fas fa-poll"></i> <span>Exam Results</span></a></li>
                <li class="nav-spacer"></li>
                <li class="active"><a href="settings.php"><i class="fas fa-user-cog"></i> <span>Profile Settings</span></a></li>
            </ul>
        </nav>

        <main class="content-area">
            <header class="top-nav d-flex justify-content-between align-items-center py-3">
                <div class="header-title">
                    <h3 class="fw-bold mb-0 animate__animated animate__fadeInLeft">Account Settings</h3>
                    <p class="text-muted small">Manage your personal information and security</p>
                </div>
            </header>

            <div class="container-fluid py-4">
                <div class="row">
                    <div class="col-lg-3 mb-4">
                        <div class="card border-0 shadow-sm rounded-4 p-3 animate__animated animate__fadeIn">
                            <div class="nav flex-column nav-pills me-3" id="settingsTabs" role="tablist">
                                <button class="nav-link active text-start py-3" data-bs-toggle="pill" data-bs-target="#profile-tab" type="button">
                                    <i class="fas fa-user-circle me-2"></i> Public Profile
                                </button>
                                <button class="nav-link text-start py-3" data-bs-toggle="pill" data-bs-target="#security-tab" type="button">
                                    <i class="fas fa-shield-alt me-2"></i> Password & Security
                                </button>
                                <button class="nav-link text-start py-3" data-bs-toggle="pill" data-bs-target="#notif-tab" type="button">
                                    <i class="fas fa-bell me-2"></i> Notifications
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-9">
                        <div class="tab-content animate__animated animate__fadeInUp" id="settingsTabContent">
                            
                            <div class="tab-pane fade show active" id="profile-tab">
                                <div class="card border-0 shadow-sm rounded-4 p-4">
                                    <h5 class="fw-bold mb-4">Profile Information</h5>
                                    <form action="#" method="POST">
                                        <div class="row align-items-center mb-4">
                                            <div class="col-auto">
                                                <img src="https://ui-avatars.com/api/?name=linusmario&background=0d6efd&color=fff" class="rounded-circle border" width="80">
                                            </div>
                                            <div class="col">
                                                <button type="button" class="btn btn-sm btn-primary me-2">Change Avatar</button>
                                                <button type="button" class="btn btn-sm btn-outline-danger">Remove</button>
                                                <p class="text-muted extra-small mt-2 mb-0">JPG, GIF or PNG. Max size of 800K</p>
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Full Name</label>
                                                <input type="text" class="form-control" value="linusmario">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Student ID</label>
                                                <input type="text" class="form-control" value="U2026/4500" readonly>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">University Email</label>
                                                <input type="email" class="form-control" value="linusmario@university.edu">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Department</label>
                                                <input type="text" class="form-control" value="Computer Science" readonly>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label small fw-bold">Bio</label>
                                                <textarea class="form-control" rows="3">Product Lead at GemsX | Aspiring Web Developer.</textarea>
                                            </div>
                                        </div>
                                        <div class="mt-4">
                                            <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="security-tab">
                                <div class="card border-0 shadow-sm rounded-4 p-4">
                                    <h5 class="fw-bold mb-4">Security Settings</h5>
                                    <form>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Current Password</label>
                                            <input type="password" class="form-control">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">New Password</label>
                                            <input type="password" class="form-control">
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label small fw-bold">Confirm New Password</label>
                                            <input type="password" class="form-control">
                                        </div>
                                        <button type="submit" class="btn btn-dark px-4">Update Password</button>
                                    </form>
                                    <hr class="my-4">
                                    <h6 class="fw-bold text-danger">Two-Factor Authentication</h6>
                                    <p class="text-muted small">Add an extra layer of security to your student account.</p>
                                    <button class="btn btn-outline-primary btn-sm">Enable 2FA</button>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="notif-tab">
                                <div class="card border-0 shadow-sm rounded-4 p-4">
                                    <h5 class="fw-bold mb-4">Email Notifications</h5>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" checked>
                                        <label class="form-check-label small">New assignment posted</label>
                                    </div>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" checked>
                                        <label class="form-check-label small">Grade published</label>
                                    </div>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox">
                                        <label class="form-check-label small">University news & events</label>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>