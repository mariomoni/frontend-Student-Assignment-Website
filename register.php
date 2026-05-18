<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Creation | SIT Assignment Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body class="bg-white">

    <div class="container-fluid p-0">
        <div class="row g-0 min-vh-100">
            <div class="col-lg-5 d-none d-lg-flex bg-navy flex-column justify-content-between p-5 text-white position-relative">
                <div class="position-relative z-1">
                    <a class="navbar-brand text-white fw-bold d-flex align-items-center mb-5" href="index.html">
                        <i class="fas fa-file-signature text-gold me-2 fs-2"></i> 
                        <span class="fs-3">SIT<span class="text-gold">Assign</span></span>
                    </a>
                    <h2 class="academic-serif fw-bold mb-4">Join the Digital <br>Academic Front.</h2>
                    <p class="opacity-75">Register your profile to start submitting assignments, accessing course resources, and tracking your GPA under the SIT & AE-FUNAI framework.</p>
                    
                    <div class="mt-5">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-sm bg-gold text-navy rounded-circle me-3"><i class="fas fa-check small"></i></div>
                            <span>Verified Student Identity</span>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-sm bg-gold text-navy rounded-circle me-3"><i class="fas fa-check small"></i></div>
                            <span>Departmental Task Syncing</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="icon-sm bg-gold text-navy rounded-circle me-3"><i class="fas fa-check small"></i></div>
                            <span>Direct Faculty Feedback</span>
                        </div>
                    </div>
                </div>

                <div class="position-relative z-1 small opacity-50">
                    &copy; 2026 Savannah Institute of Technology
                </div>
                <div class="login-bg-pattern"></div>
            </div>

            <div class="col-lg-7 d-flex align-items-center justify-content-center p-5">
                <div class="registration-container w-100" style="max-width: 600px;">
                    <div class="mb-4">
                        <h2 class="fw-bold text-navy mb-1">Create Student Profile</h2>
                        <p class="text-muted">Fill in your official academic details to get started.</p>
                    </div>

                    <form action="login.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Full Name</label>
                                <input type="text" class="form-control bg-light py-2" placeholder="e.g. Linus Mario" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Registration No.</label>
                                <input type="text" class="form-control bg-light py-2" placeholder="UG26-XXXX" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Department</label>
                                <select class="form-select bg-light py-2">
                                    <option selected disabled>Select Department</option>
                                    <option>Computer Science</option>
                                    <option>Mechanical Engineering</option>
                                    <option>Business Administration</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Current Level</label>
                                <select class="form-select bg-light py-2">
                                    <option>100 Level</option>
                                    <option>200 Level</option>
                                    <option>300 Level</option>
                                    <option>400 Level</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Institutional Email</label>
                            <input type="email" class="form-control bg-light py-2" placeholder="name@sit-portal.edu" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold text-muted text-uppercase">Password</label>
                                <input type="password" class="form-control bg-light py-2" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">Confirm Password</label>
                                <input type="password" class="form-control bg-light py-2" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="terms" required>
                                <label class="form-check-label small text-muted" for="terms">
                                    I agree to the <a href="guide.php" class="text-navy fw-bold">Academic Code of Conduct</a> and SIT Privacy Policy.
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-navy w-100 py-3 fw-bold rounded-2 mb-3">
                            Register Account
                        </button>

                        <p class="text-center small text-muted">
                            Already have an account? <a href="login.php" class="text-navy fw-bold text-decoration-none">Sign In</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>