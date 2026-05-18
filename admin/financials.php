<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Control | UniPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body class="admin-dashboard-layout">

  
    <nav id="sidebar" class="sidebar-main">
        <div class="sidebar-header">
            <div class="logo-wrapper">
                <i class="fas fa-shield-cat"></i>
                <span class="logo-text">Uni<b>Admin</b></span>
            </div>
            <button id="sidebarCollapse" class="btn-toggle d-none d-md-block">
                <i class="fas fa-bars-staggered"></i>
            </button>
        </div>

        <div class="sidebar-user-card">
            <div class="user-avatar">
                <img src="https://ui-avatars.com/api/?name=Admin&background=4e31aa&color=fff" alt="Admin">
                <span class="status-indicator online"></span>
            </div>
            <div class="user-info">
                <p class="user-name">Linus Mario</p>
                <p class="user-role">System Controller</p>
            </div>
        </div>

        <div class="sidebar-menu-wrapper">
            <small class="menu-label">Main Operations</small>
            <ul class="menu-list">
                <li class="menu-item active">
                    <a href="index.php"><i class="fas fa-chart-line"></i> <span>Dashboard</span></a>
                </li>
                <li class="menu-item">
                    <a href="students.php"><i class="fas fa-user-graduate"></i> <span>Students</span></a>
                </li>
                <li class="menu-item">
                    <a href="faculty.php"><i class="fas fa-chalkboard-teacher"></i> <span>Faculty</span></a>
                </li>
            </ul>

            <small class="menu-label">Management</small>
            <ul class="menu-list">
                <li class="menu-item">
                    <a href="courses.php"><i class="fas fa-book"></i> <span>Courses</span></a>
                </li>
                <li class="menu-item">
                    <a href="financials.php"><i class="fas fa-wallet"></i> <span>Financials</span></a>
                </li>
            </ul>
        </div>

        <div class="sidebar-bottom">
            <a href="logout.php" class="logout-link">
                <i class="fas fa-right-from-bracket"></i>
                <span>Sign Out</span>
            </a>
        </div>
    </nav>

    <main class="main-content">
        <header class="content-header px-4">
            <div class="d-flex align-items-center">
                <h4 class="fw-bold mb-0 me-3">Treasury & Fees</h4>
                <span class="badge bg-success-soft text-success rounded-pill fw-normal">Gateway: Online</span>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-dark rounded-pill px-3 btn-sm border"><i class="fas fa-file-invoice me-1"></i> Generate Reports</button>
                <button class="btn btn-indigo rounded-pill px-4 btn-sm"><i class="fas fa-plus me-1"></i> Manual Entry</button>
            </div>
        </header>

        <div class="content-body p-4">
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-indigo text-white">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <small class="opacity-75 text-uppercase fw-bold" style="font-size: 0.65rem;">Total Revenue</small>
                                <h3 class="fw-bold mb-0 mt-1">$1.24M</h3>
                            </div>
                            <div class="icon-circle bg-white-20"><i class="fas fa-vault"></i></div>
                        </div>
                        <div class="mt-3 small opacity-75">
                            <i class="fas fa-arrow-up me-1"></i> 8.4% vs last semester
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Outstanding Balance</small>
                                <h3 class="fw-bold mb-0 mt-1 text-danger">$142.5k</h3>
                            </div>
                            <div class="icon-circle bg-danger-soft text-danger"><i class="fas fa-hand-holding-dollar"></i></div>
                        </div>
                        <div class="mt-3 small text-muted">
                            <span class="fw-bold text-dark">842 Students</span> have pending fees
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.65rem;">Pending Verifications</small>
                                <h3 class="fw-bold mb-0 mt-1 text-warning">64</h3>
                            </div>
                            <div class="icon-circle bg-warning-soft text-warning"><i class="fas fa-clock-rotate-left"></i></div>
                        </div>
                        <div class="mt-3 small text-muted">
                            Requires immediate audit review
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Recent Transaction Ledger</h6>
                    <div class="search-box-sm">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Transaction ID or Ref...">
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 custom-table">
                        <thead>
                            <tr>
                                <th class="ps-4">Reference</th>
                                <th>Student</th>
                                <th>Payment Type</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-4"><span class="text-monospace">TXN-992011</span></td>
                                <td>
                                    <div class="fw-bold">Okorie Francis</div>
                                    <small class="text-muted">ID: #UG26-1029</small>
                                </td>
                                <td>Full Tuition (Sem 1)</td>
                                <td class="fw-bold">$4,500.00</td>
                                <td><span class="status-pill status-success">Completed</span></td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-icon btn-sm"><i class="fas fa-receipt"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td class="ps-4"><span class="text-monospace">TXN-882104</span></td>
                                <td>
                                    <div class="fw-bold">Augustine Noko</div>
                                    <small class="text-muted">ID: #UG26-8834</small>
                                </td>
                                <td>Hostel Fee</td>
                                <td class="fw-bold">$850.00</td>
                                <td><span class="status-pill status-warning">Processing</span></td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-icon btn-sm"><i class="fas fa-receipt"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>