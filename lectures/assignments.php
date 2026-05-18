<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Assignment | SIT Faculty</title>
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
                <li class="active"><a href="assignments.php"><i class="fas fa-file-alt"></i> <span>Assignments</span></a></li>
                <li><a href="grades.php"><i class="fas fa-chart-line"></i> <span>Grades</span></a></li>
                <li class="nav-spacer"></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> <span>Settings</span></a></li>
            </ul>
        </nav>

        <main class="flex-grow-1">
            <header class="bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Create New Assignment</h5>
                <div class="user-profile d-flex align-items-center">
                    <small class="me-3 fw-bold text-muted">Prof. Augustine Noko</small>
                    <img src="https://ui-avatars.com/api/?name=AN&background=002147&color=fff" class="rounded-circle" width="35">
                </div>
            </header>

            <div class="p-4 p-lg-5">
                <div class="row justify-content-center">
                    <div class="col-xl-8">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                            <div class="card-header bg-navy text-white p-4">
                                <h5 class="mb-0 fw-bold"><i class="fas fa-cloud-upload-alt me-2 text-gold"></i> Assignment Brief Upload</h5>
                                <p class="small mb-0 opacity-75">Fill in the details to publish an assignment for your students.</p>
                            </div>
                            <div class="card-body p-4 p-lg-5">
                                <form action="process_upload.php" method="POST" enctype="multipart/form-data">
                                    <div class="row g-4">
                                        <div class="col-md-8">
                                            <label class="form-label fw-bold small">SELECT COURSE</label>
                                            <select class="form-select bg-light border-0 py-2">
                                                <option selected disabled>Choose from your active courses...</option>
                                                <option>CSC 301 - Advanced Web Logic</option>
                                                <option>MAT 202 - Discrete Structures</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold small">TOTAL POINTS</label>
                                            <input type="number" class="form-control bg-light border-0 py-2" placeholder="e.g. 100">
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label fw-bold small">ASSIGNMENT TITLE</label>
                                            <input type="text" class="form-control bg-light border-0 py-2" placeholder="Enter assignment name">
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label fw-bold small">INSTRUCTIONS / BRIEF</label>
                                            <textarea class="form-control bg-light border-0 py-2" rows="4" placeholder="Enter instructions for the students..."></textarea>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small">SUBMISSION DEADLINE</label>
                                            <input type="datetime-local" class="form-control bg-light border-0 py-2">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small">ALLOWED FORMATS</label>
                                            <select class="form-select bg-light border-0 py-2">
                                                <option>PDF Only</option>
                                                <option>ZIP / Archive Only</option>
                                                <option>All Document Types</option>
                                            </select>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label fw-bold small">ATTACH BRIEF (OPTIONAL)</label>
                                            <div class="upload-drop-zone rounded-3 border-2 border-dashed d-flex flex-column align-items-center justify-content-center py-5">
                                                <i class="fas fa-file-pdf fs-1 text-muted mb-3"></i>
                                                <p class="mb-0 small text-muted">Drag and drop brief or <strong>click to browse</strong></p>
                                                <input type="file" class="d-none">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-5 d-flex gap-3">
                                        <button type="submit" class="btn btn-navy px-5 py-2 fw-bold">Publish Assignment</button>
                                        <button type="button" class="btn btn-light px-4 py-2 border fw-bold">Save as Draft</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

</body>
</html>