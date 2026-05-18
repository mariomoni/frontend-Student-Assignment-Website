<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignments | UniPortal</title>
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
                <li class="active"><a href="assignments.php"><i class="fas fa-edit"></i> <span>Assignments</span></a></li>
                <li><a href="grades.php"><i class="fas fa-poll"></i> <span>Exam Results</span></a></li>
                <li class="nav-spacer"></li>
                <li><a href="settings.php"><i class="fas fa-user-cog"></i> <span>Profile Settings</span></a></li>
            </ul>
        </nav>

        <main class="content-area">
            <header class="top-nav d-flex justify-content-between align-items-center py-3">
                <div class="header-title">
                    <h3 class="fw-bold mb-0 animate__animated animate__fadeInLeft">Academic Assignments</h3>
                    <p class="text-muted small">Manage your submissions and deadlines</p>
                </div>
                <div class="user-profile">
                    <img src="https://ui-avatars.com/api/?name=linusmario&background=0d6efd&color=fff" alt="Avatar" class="avatar rounded-circle border" width="45">
                </div>
            </header>

            <div class="container-fluid py-4">
                <div class="row mb-4 align-items-center g-3">
                    <div class="col-md-6">
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-primary active shadow-sm">All Tasks</button>
                            <button type="button" class="btn btn-outline-primary shadow-sm">Pending</button>
                            <button type="button" class="btn btn-outline-primary shadow-sm">Completed</button>
                        </div>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <span class="badge bg-soft-danger text-danger p-2"><i class="fas fa-exclamation-triangle me-1"></i> 2 Assignments Due This Week</span>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 animate__animated animate__fadeInUp">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle custom-table mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Assignment Details</th>
                                    <th>Course</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $assignments = [
                                    ["title" => "Frontend Portfolio", "course" => "CSC 411", "due" => "Oct 24, 2025", "status" => "Pending", "priority" => "High", "icon" => "fa-code"],
                                    ["title" => "Normalization Lab", "course" => "CSC 412", "due" => "Oct 28, 2025", "status" => "Submitted", "priority" => "Normal", "icon" => "fa-database"],
                                    ["title" => "User Journey Map", "course" => "GST 301", "due" => "Nov 02, 2025", "status" => "Pending", "priority" => "Normal", "icon" => "fa-project-diagram"],
                                    ["title" => "Docker Setup", "course" => "CSC 415", "due" => "Expired", "status" => "Missing", "priority" => "Critical", "icon" => "fa-server"]
                                ];

                                foreach ($assignments as $task): 
                                    $statusClass = match($task['status']) {
                                        'Submitted' => 'bg-soft-success text-success',
                                        'Pending' => 'bg-soft-warning text-warning',
                                        'Missing' => 'bg-soft-danger text-danger',
                                        default => 'bg-light text-dark'
                                    };
                                ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="icon-shape-sm rounded-3 me-3 bg-light text-primary">
                                                <i class="fas <?php echo $task['icon']; ?>"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold"><?php echo $task['title']; ?></h6>
                                                <small class="text-muted">Max Score: 100 Points</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="text-muted fw-bold"><?php echo $task['course']; ?></span></td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="small"><?php echo $task['due']; ?></span>
                                            <?php if($task['due'] == 'Expired'): ?>
                                                <span class="extra-small text-danger">Closed</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill <?php echo $statusClass; ?>">
                                            <?php echo $task['status']; ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <?php if($task['status'] == 'Pending'): ?>
                                            <button class="btn btn-sm btn-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#uploadModal">
                                                <i class="fas fa-upload me-1"></i> Submit
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" disabled>
                                                <i class="fas fa-check me-1"></i> Done
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div class="modal fade" id="uploadModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4 animate__animated animate__zoomIn">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Submit Assignment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form>
                        <div class="upload-area text-center border border-2 border-dashed rounded-4 p-5 mb-3 bg-light">
                            <i class="fas fa-cloud-upload-alt fa-3x text-primary mb-3"></i>
                            <h6>Drag & Drop file here</h6>
                            <p class="text-muted small">or click to browse (PDF, ZIP, DOCX)</p>
                            <input type="file" class="form-control d-none" id="fileInput">
                            <button type="button" class="btn btn-sm btn-primary px-4 mt-2" onclick="document.getElementById('fileInput').click()">Browse</button>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Additional Comments</label>
                            <textarea class="form-control rounded-3" rows="3" placeholder="Notes for the instructor..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 rounded-3">Confirm Submission</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>