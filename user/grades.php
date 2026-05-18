<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Results | UniPortal</title>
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
                <li class="active"><a href="grades.php"><i class="fas fa-poll"></i> <span>Exam Results</span></a></li>
                <li class="nav-spacer"></li>
                <li><a href="settings.php"><i class="fas fa-user-cog"></i> <span>Profile Settings</span></a></li>
            </ul>
        </nav>

        <main class="content-area">
            <header class="top-nav d-flex justify-content-between align-items-center py-3">
                <div class="header-title">
                    <h3 class="fw-bold mb-0 animate__animated animate__fadeInLeft">Academic Transcript</h3>
                    <p class="text-muted small">Current Session: 2025/2026 First Semester</p>
                </div>
                <div class="user-profile">
                    <button class="btn btn-outline-dark btn-sm me-2"><i class="fas fa-print me-1"></i> Print PDF</button>
                </div>
            </header>

            <div class="container-fluid py-4">
                
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4 text-center animate__animated animate__zoomIn">
                            <h6 class="text-muted text-uppercase extra-small fw-bold">Current GPA</h6>
                            <h2 class="fw-bold text-primary mb-0">3.85</h2>
                            <p class="text-success small mb-0"><i class="fas fa-arrow-up"></i> +0.2 from last sem</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4 text-center animate__animated animate__zoomIn" style="animation-delay: 0.1s">
                            <h6 class="text-muted text-uppercase extra-small fw-bold">Units Earned</h6>
                            <h2 class="fw-bold text-dark mb-0">112</h2>
                            <p class="text-muted small mb-0">of 140 Required</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4 text-center animate__animated animate__zoomIn" style="animation-delay: 0.2s">
                            <h6 class="text-muted text-uppercase extra-small fw-bold">Academic Standing</h6>
                            <h2 class="fw-bold text-success mb-0">Good</h2>
                            <p class="text-muted small mb-0">Dean's List Eligible</p>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 animate__animated animate__fadeInUp">
                    <div class="card-header bg-white border-0 py-3 ps-4">
                        <h5 class="mb-0 fw-bold">Course Performance Breakdown</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle custom-table mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Course Code & Title</th>
                                    <th>CA (40)</th>
                                    <th>Exam (60)</th>
                                    <th>Total</th>
                                    <th>Grade</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $grades = [
                                    ["code" => "CSC 411", "title" => "Advanced Web Engineering", "ca" => 34, "exam" => 52, "grade" => "A", "status" => "Pass"],
                                    ["code" => "CSC 412", "title" => "Database Systems II", "ca" => 28, "exam" => 45, "grade" => "B", "status" => "Pass"],
                                    ["code" => "GST 301", "title" => "Human-Computer Interaction", "ca" => 38, "exam" => 48, "grade" => "A", "status" => "Pass"],
                                    ["code" => "CSC 415", "title" => "Cloud Infrastructure", "ca" => 20, "exam" => 35, "grade" => "C", "status" => "Pass"]
                                ];

                                foreach ($grades as $item): 
                                    $total = $item['ca'] + $item['exam'];
                                    $gradeColor = match($item['grade']) {
                                        'A' => 'text-success',
                                        'B' => 'text-primary',
                                        'C' => 'text-warning',
                                        default => 'text-danger'
                                    };
                                ?>
                                <tr>
                                    <td class="ps-4">
                                        <span class="fw-bold d-block"><?php echo $item['code']; ?></span>
                                        <span class="text-muted small"><?php echo $item['title']; ?></span>
                                    </td>
                                    <td><?php echo $item['ca']; ?></td>
                                    <td><?php echo $item['exam']; ?></td>
                                    <td class="fw-bold"><?php echo $total; ?></td>
                                    <td class="fw-bold <?php echo $gradeColor; ?> fs-5"><?php echo $item['grade']; ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                                            <i class="fas fa-check-circle me-1"></i> <?php echo $item['status']; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-4 p-3 bg-light rounded-3 d-flex align-items-center">
                    <i class="fas fa-info-circle text-primary me-3"></i>
                    <span class="small text-muted"><strong>Grading Scale:</strong> A (70-100), B (60-69), C (50-59), D (45-49), F (0-44). Total Score = CA + Examination.</span>
                </div>

            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>