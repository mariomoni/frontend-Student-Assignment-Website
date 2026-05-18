<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SIT Assignment Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body class="bg-white">

    <div class="container-fluid p-0">
        <div class="row g-0 min-vh-100">
            <div class="col-lg-6 d-none d-lg-flex bg-navy flex-column justify-content-between p-5 text-white position-relative overflow-hidden">
                <div class="position-relative z-1">
                    <a class="navbar-brand text-white fw-bold d-flex align-items-center mb-5" href="index.html">
                        <i class="fas fa-file-signature text-gold me-2 fs-2"></i> 
                        <span class="fs-3">SIT<span class="text-gold">Assign</span></span>
                    </a>
                    <h1 class="display-4 academic-serif fw-bold mb-4">Advance Your <br><span class="text-gold">Technical Career.</span></h1>
                    <p class="lead opacity-75">Access the central repository for academic submissions, real-time grading, and faculty feedback.</p>
                </div>

                <div class="position-relative z-1">
                    <div class="d-flex align-items-center gap-3 p-3 bg-white-10 rounded-3 border border-white-10">
                        <i class="fas fa-university fs-4 text-gold"></i>
                        <small class="fw-bold text-uppercase ls-1">Affiliated to Alex-Ekwueme Federal University Ndufu Alike Ikwo</small>
                    </div>
                </div>

                <div class="login-bg-pattern"></div>
            </div>

            <div class="col-lg-6 d-flex align-items-center justify-content-center p-5">
                <div class="login-form-container w-100" style="max-width: 400px;">
                    <div class="text-center mb-5 d-lg-none">
                        <i class="fas fa-file-signature text-navy fs-1 mb-2"></i>
                        <h4 class="fw-bold">SIT Assign</h4>
                    </div>
                    
                    <h2 class="fw-bold text-navy mb-2">Welcome Back</h2>
                    <p class="text-muted mb-4">Please enter your credentials to access your portal.</p>

                    <form action="tasks.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">Registration Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-id-badge text-muted"></i></span>
                                <input type="text" class="form-control bg-light border-start-0 ps-0" placeholder="e.g. UG26-1029" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label small fw-bold text-muted">Password</label>
                                <a href="#" class="small text-decoration-none text-navy fw-bold">Forgot?</a>
                            </div>
                            <div class="input-group border-radius-sm">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" class="form-control bg-light border-start-0 ps-0" placeholder="••••••••" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input shadow-none" type="checkbox" id="remember">
                                <label class="form-check-label small text-muted" for="remember">
                                    Keep me signed in
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-navy w-100 py-3 fw-bold rounded-2 mb-4">
                            <a href="user/index.php" class="text-white text-decoration-none">Sign In to Portal</a>
                        </button>

                        <div class="text-center">
                            <p class="small text-muted">First time here? <a href="register.php" class="text-navy fw-bold text-decoration-none">Create an Account</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>
</html>