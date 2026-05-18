<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIT Assignment Portal | Academic Submission System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body class="assignment-theme">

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

    <header class="hero-section py-5">
        <div class="container py-lg-5">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <span class="badge bg-gold-soft text-gold mb-3 px-3 py-2 border border-gold">Unified Submission System</span>
                    <h1 class="display-4 fw-bold academic-serif text-navy mb-4">Never Miss an <br><span class="text-gold">Academic Deadline.</span></h1>
                    <p class="lead text-muted mb-5">
                        The official assignment management portal for the Savannah Institute of Technology. 
                        Submit scripts, track grades, and receive real-time feedback from AE-FUNAI verified faculty.
                    </p>
                    <div class="d-flex gap-3">
                        <button class="btn btn-navy btn-lg rounded-1 px-5">Upload Assignment</button>
                        <button class="btn btn-outline-dark btn-lg rounded-1 px-4">View Schedule</button>
                    </div>
                </div>
                <div class="col-lg-6 mt-5 mt-lg-0">
                    <div class="preview-card bg-white shadow-xl rounded-2 p-4 border-top border-5 border-navy">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0">Upcoming Deadlines</h5>
                            <span class="badge bg-light text-dark border">April 2026</span>
                        </div>
                        <div class="deadline-item d-flex align-items-center p-3 mb-3 bg-light rounded-2 border-start border-3 border-danger">
                            <div class="date-box me-3 text-center">
                                <span class="d-block fw-bold fs-5">28</span>
                                <small class="text-uppercase">Apr</small>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0 fw-bold">Advanced Web Logic (CSC 301)</h6>
                                <small class="text-muted text-danger fw-bold"><i class="far fa-clock me-1"></i> Due in 18 Hours</small>
                            </div>
                            <button class="btn btn-sm btn-navy">Submit</button>
                        </div>
                        <div class="deadline-item d-flex align-items-center p-3 bg-light rounded-2 border-start border-3 border-warning opacity-75">
                            <div class="date-box me-3 text-center">
                                <span class="d-block fw-bold fs-5">30</span>
                                <small class="text-uppercase">Apr</small>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0 fw-bold">Intro to Networking</h6>
                                <small class="text-muted"><i class="far fa-clock me-1"></i> 3 Days Remaining</small>
                            </div>
                            <button class="btn btn-sm btn-outline-secondary">Details</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="py-5 bg-navy text-white">
        <div class="container py-4">
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="p-3">
                        <div class="step-num mb-3">01</div>
                        <h5 class="fw-bold">Download Brief</h5>
                        <p class="small text-white-50">Access standardized assignment briefs directly from your department.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3">
                        <div class="step-num mb-3">02</div>
                        <h5 class="fw-bold">Upload Securely</h5>
                        <p class="small text-white-50">Encrypted submission system ensuring your academic work is safe.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3">
                        <div class="step-num mb-3">03</div>
                        <h5 class="fw-bold">Get Feedback</h5>
                        <p class="small text-white-50">Direct grading and commentary from faculty within 72 hours.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</body>
</html>