<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submission Guide | SIT Assign</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg bg-navy text-white py-3 sticky-top">
        <div class="container">
            <a class="navbar-brand text-white fw-bold d-flex align-items-center" href="index.html">
                <i class="fas fa-file-signature text-gold me-2"></i> SIT<span class="text-gold">Assign</span>
            </a>
            <div class="ms-auto">
                <a href="tasks.php" class="btn btn-outline-light btn-sm rounded-pill px-3">Back to Tasks</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row">
            <div class="col-lg-3 d-none d-lg-block">
                <div class="sticky-top" style="top: 100px;">
                    <h6 class="fw-bold text-uppercase small text-muted mb-3">Guide Chapters</h6>
                    <nav id="guide-nav" class="nav flex-column gap-2 side-guide-nav">
                        <a class="nav-link active" href="#file-formats">File Formats</a>
                        <a class="nav-link" href="#naming-conventions">Naming Conventions</a>
                        <a class="nav-link" href="#plagiarism">Plagiarism Policy</a>
                        <a class="nav-link" href="#deadlines">Late Submissions</a>
                        <a class="nav-link" href="#support">Technical Support</a>
                    </nav>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="bg-white p-5 shadow-sm rounded-4">
                    <h2 class="academic-serif fw-bold text-navy mb-2">Academic Submission Standards</h2>
                    <p class="text-muted mb-5">Please follow these guidelines strictly to ensure your assignments are accepted and graded by the AE-FUNAI board.</p>

                    <section id="file-formats" class="mb-5 pt-4">
                        <h4 class="fw-bold mb-3"><i class="fas fa-file-pdf text-danger me-2"></i> Accepted File Formats</h4>
                        <p>All scripts must be submitted in the following formats unless specified otherwise by the instructor:</p>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Course Type</th>
                                        <th>Format</th>
                                        <th>Max Size</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Theoretical / Essays</td>
                                        <td><code>.PDF</code> (Highly Recommended)</td>
                                        <td>10MB</td>
                                    </tr>
                                    <tr>
                                        <td>Programming (Web/JS)</td>
                                        <td><code>.ZIP</code> or <code>.RAR</code></td>
                                        <td>50MB</td>
                                    </tr>
                                    <tr>
                                        <td>Visual / Design</td>
                                        <td><code>.PNG</code> or <code>.JPG</code></td>
                                        <td>20MB</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <hr class="my-5 opacity-25">

                    <section id="naming-conventions" class="mb-5">
                        <h4 class="fw-bold mb-3"><i class="fas fa-terminal text-navy me-2"></i> Standard Naming Convention</h4>
                        <p>To avoid registry errors, rename your files using this strict format:</p>
                        <div class="p-3 bg-dark text-success rounded-3 font-monospace mb-3">
                            [CourseCode]_[RegNumber]_[AssignmentName].pdf
                        </div>
                        <div class="alert alert-info border-0 rounded-3">
                            <i class="fas fa-info-circle me-2"></i> <strong>Example:</strong> CSC301_UG26-1029_WebLogic_Phase1.pdf
                        </div>
                    </section>

                    <hr class="my-5 opacity-25">

                    <section id="plagiarism" class="mb-5">
                        <h4 class="fw-bold mb-3 text-danger"><i class="fas fa-shield-virus me-2"></i> Plagiarism & AI Policy</h4>
                        <p>The Savannah Institute of Technology maintains a zero-tolerance policy for academic dishonesty.</p>
                        <ul class="list-unstyled">
                            <li class="mb-2 d-flex align-items-start">
                                <i class="fas fa-check-circle text-success mt-1 me-2"></i>
                                <span>All code must be commented and original.</span>
                            </li>
                            <li class="mb-2 d-flex align-items-start">
                                <i class="fas fa-check-circle text-success mt-1 me-2"></i>
                                <span>AI-generated content must be cited as a "Structural Tool" if permitted by the lecturer.</span>
                            </li>
                            <li class="mb-2 d-flex align-items-start">
                                <i class="fas fa-times-circle text-danger mt-1 me-2"></i>
                                <span>Copying scripts from peers results in an immediate <strong>F Grade</strong>.</span>
                            </li>
                        </ul>
                    </section>

                    <hr class="my-5 opacity-25">

                    <section id="support">
                        <div class="p-4 bg-gold-soft border border-gold rounded-4 text-center">
                            <h5 class="fw-bold">Need Technical Help?</h5>
                            <p class="small text-muted">If you experience errors during upload, contact the ICT department.</p>
                            <a href="mailto:ict@sit-portal.edu" class="btn btn-navy px-4">Email ICT Support</a>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>

</body>
</html>