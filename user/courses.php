<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Student Portal | My Courses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body>

    <div class="main-wrapper">
        <nav id="sidebar" class="sidebar-professional">
            <div class="sidebar-header">
                <div class="logo-box text-white">
                    <i class="fas fa-university"></i>
                </div>
                <span class="brand-text">UniPortal</span>
            </div>
            <ul class="nav-links">
                <li><a href="index.php"><i class="fas fa-columns"></i> <span>Student Dashboard</span></a></li>
                <li class="active"><a href="courses.php"><i class="fas fa-graduation-cap"></i> <span>My Curriculum</span></a></li>
                <li><a href="assignments.php"><i class="fas fa-edit"></i> <span>Assignments</span></a></li>
                <li><a href="grades.php"><i class="fas fa-poll"></i> <span>Exam Results</span></a></li>
                <li class="nav-spacer"></li>
                <li><a href="settings.php"><i class="fas fa-user-cog"></i> <span>Profile Settings</span></a></li>
            </ul>
        </nav>

        <main class="content-area">
            <header class="top-nav d-flex justify-content-between align-items-center py-3">
                <div class="header-title">
                    <h3 class="fw-bold mb-0 animate__animated animate__fadeInLeft">Course Registration</h3>
                    <p class="text-muted small">Academic Session: 2025/2026 | First Semester</p>
                </div>
                <div class="user-profile d-flex align-items-center">
                    <div class="text-end me-3 d-none d-md-block">
                        <span class="d-block fw-bold small">linusmario</span>
                        <span class="text-muted extra-small">ID: U2026/4500</span>
                    </div>
                    <img src="https://ui-avatars.com/api/?name=linusmario&background=0d6efd&color=fff" alt="Avatar" class="avatar rounded-circle border" width="45">
                </div>
            </header>

            <div class="container-fluid py-4">
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="alert alert-info border-0 shadow-sm d-flex align-items-center rounded-4">
                            <i class="fas fa-info-circle me-3 fa-lg"></i>
                            <span>You are currently registered for <strong>18 Credit Units</strong> across 4 core departments.</span>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <?php
                    // University-Standard Data Structure
                    $courses = [
                        [
                            "title" => "Advanced Web Engineering", 
                            "code" => "CSC 411", 
                            "faculty" => "Science", 
                            "units" => "3 Units",
                            "progress" => 85, 
                            "icon" => "fa-code", 
                            "bg" => "bg-primary"
                        ],
                        [
                            "title" => "Database Systems II", 
                            "code" => "CSC 412", 
                            "faculty" => "Science", 
                            "units" => "3 Units",
                            "progress" => 40, 
                            "icon" => "fa-server", 
                            "bg" => "bg-success"
                        ],
                        [
                            "title" => "Human-Computer Interaction", 
                            "code" => "GST 301", 
                            "faculty" => "General Studies", 
                            "units" => "2 Units",
                            "progress" => 60, 
                            "icon" => "fa-users-cog", 
                            "bg" => "bg-warning"
                        ],
                        [
                            "title" => "Cloud Infrastructure", 
                            "code" => "CSC 415", 
                            "faculty" => "Science", 
                            "units" => "4 Units",
                            "progress" => 20, 
                            "icon" => "fa-cloud-upload-alt", 
                            "bg" => "bg-info"
                        ]
                    ];

                    foreach ($courses as $index => $course): ?>
                        <div class="col-md-6 col-lg-4 col-xl-3 animate__animated animate__fadeInUp" style="animation-delay: <?php echo $index * 0.1; ?>s">
                            <div class="card course-card border-0 shadow-sm h-100 overflow-hidden">
                                <div class="p-2 <?php echo $course['bg']; ?> opacity-75"></div>
                                
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div class="icon-shape p-3 rounded-3 <?php echo $course['bg']; ?> bg-opacity-10 <?php echo str_replace('bg-', 'text-', $course['bg']); ?>">
                                            <i class="fas <?php echo $course['icon']; ?> fa-lg"></i>
                                        </div>
                                        <span class="badge bg-light text-dark border"><?php echo $course['code']; ?></span>
                                    </div>

                                    <h5 class="fw-bold mb-1 course-title"><?php echo $course['title']; ?></h5>
                                    <div class="d-flex align-items-center mb-4">
                                        <span class="text-muted small"><i class="fas fa-building me-1"></i> <?php echo $course['faculty']; ?></span>
                                        <span class="mx-2 text-muted">•</span>
                                        <span class="text-muted small fw-bold"><?php echo $course['units']; ?></span>
                                    </div>
                                    
                                    <div class="progress-container mb-4">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="extra-small text-uppercase fw-bold text-muted">Attendance & Prep</span>
                                            <span class="small fw-bold"><?php echo $course['progress']; ?>%</span>
                                        </div>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar <?php echo $course['bg']; ?> rounded-pill" style="width: <?php echo $course['progress']; ?>%"></div>
                                        </div>
                                    </div>
                                    
                                    <div class="d-grid gap-2">
                                        <a href="#" class="btn btn-primary rounded-3 btn-sm py-2">
                                            Enter Classroom
                                        </a>
                                        <a href="#" class="btn btn-link btn-sm text-decoration-none text-muted">View Syllabus</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>