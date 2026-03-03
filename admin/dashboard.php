<?php
require_once '../includes/db_conn.php';
// Role check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../index.php");
    exit();
}

$page_title = "Admin Dashboard";
$active_page = "dashboard";
include '../includes/header.php';
?>

<div class="d-flex">
    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <div class="flex-grow-1" style="background-color: #FFFFFF; min-height: 100vh;">
    <!-- Top Header -->
    <header class="bg-white border-bottom py-3 px-5 d-flex align-items-center justify-content-between sticky-top">
        <div>
            <h4 class="fw-bold mb-0 text-primary-color" style="letter-spacing: -0.5px;">Dashboard Overview</h4>
            <p class="text-muted small mb-0">System performance and enrollment analytics</p>
        </div>
        <div class="d-flex align-items-center gap-4">
            <div class="dropdown">
                <div class="p-2 cursor-pointer" data-bs-toggle="dropdown">
                    <i class="far fa-bell text-muted"></i>
                </div>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3" style="border-radius: 12px; width: 300px;">
                    <li class="p-3 border-bottom"><h6 class="mb-0 fw-bold">Notifications</h6></li>
                    <li class="p-4 text-center text-muted small">No new notifications</li>
                </ul>
            </div>
        </div>
    </header>

    <div class="p-4 p-lg-5">
        <!-- Stats Row -->
        <div class="row g-4 mb-5">
            <div class="col-xl-3 col-md-6">
                <div class="box-clean p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="bg-primary-color text-white rounded-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="fas fa-users"></i>
                        </div>
                        <span class="text-success small fw-bold"><i class="fas fa-caret-up"></i> 12%</span>
                    </div>
                    <p class="text-muted small fw-bold text-uppercase mb-1" style="letter-spacing: 0.5px;">Total Enrolled</p>
                    <h2 class="fw-bold text-primary-color mb-0" id="totalEnrolled">...</h2>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="box-clean p-4 h-100 border-top border-4 border-emerald">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="bg-secondary-color text-white rounded-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="fas fa-clock"></i>
                        </div>
                        <span class="text-secondary-color small fw-bold">Action Needed</span>
                    </div>
                    <p class="text-muted small fw-bold text-uppercase mb-1" style="letter-spacing: 0.5px;">Pending Apps</p>
                    <h2 class="fw-bold text-primary-color mb-0" id="pendingApps">...</h2>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="box-clean p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="bg-secondary-color text-white rounded-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                    </div>
                    <p class="text-muted small fw-bold text-uppercase mb-1" style="letter-spacing: 0.5px;">Total Programs</p>
                    <h2 class="fw-bold text-primary-color mb-0" id="totalCourses">...</h2>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="box-clean p-4 h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="bg-primary-color text-white rounded-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                    <p class="text-muted small fw-bold text-uppercase mb-1" style="letter-spacing: 0.5px;">Live Subjects</p>
                    <h2 class="fw-bold text-primary-color mb-0" id="totalSubjects">...</h2>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Growth Chart -->
            <div class="col-lg-8">
                <div class="box-clean p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold text-primary-color mb-0">Enrollment Matrix</h5>
                        <div class="btn-group">
                            <button class="btn btn-light btn-sm active">Monthly</button>
                            <button class="btn btn-light btn-sm">Yearly</button>
                        </div>
                    </div>
                    <div style="height: 350px;">
                        <canvas id="enrollmentChart"></canvas>
                    </div>
                </div>
            </div>
            <!-- Quick Link Panel -->
            <div class="col-lg-4">
                <div class="box-clean p-4 h-100">
                    <h5 class="fw-bold text-primary-color mb-4">Quick Navigation</h5>
                    <div class="vstack gap-2">
                        <a href="students.php" class="admin-quick-link">
                            <div class="icon-box border"><i class="fas fa-user-check"></i></div>
                            <div class="flex-grow-1">
                                <p class="mb-0 fw-bold small">Review Applications</p>
                                <p class="mb-0 x-small text-muted">Process new student requests</p>
                            </div>
                            <i class="fas fa-chevron-right x-small text-muted"></i>
                        </a>
                        <a href="sections.php" class="admin-quick-link">
                            <div class="icon-box border"><i class="fas fa-th-large"></i></div>
                            <div class="flex-grow-1">
                                <p class="mb-0 fw-bold small">Manage Sections</p>
                                <p class="mb-0 x-small text-muted">Organize student groups</p>
                            </div>
                            <i class="fas fa-chevron-right x-small text-muted"></i>
                        </a>
                        <a href="reports.php" class="admin-quick-link">
                            <div class="icon-box border"><i class="fas fa-file-alt"></i></div>
                            <div class="flex-grow-1">
                                <p class="mb-0 fw-bold small">Export Reports</p>
                                <p class="mb-0 x-small text-muted">Generate PDF/Excel data</p>
                            </div>
                            <i class="fas fa-chevron-right x-small text-muted"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.admin-quick-link {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 12px;
    text-decoration: none;
    color: inherit;
    border-radius: 10px;
    transition: 0.2s;
}
.admin-quick-link:hover { background: #FFFFFF; border: 1px solid var(--secondary-color); }
.admin-quick-link .icon-box {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #FFFFFF !important;
    border: 1px solid #edf2f7;
    color: var(--primary-color);
}
.border-emerald { border-color: var(--secondary-color) !important; }
.x-small { font-size: 0.75rem; }
.cursor-pointer { cursor: pointer; }
</style>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Load Stats via AJAX
    function loadStats() {
        $.ajax({
            url: '../actions/admin_action.php',
            type: 'POST',
            data: { action: 'get_dashboard_stats' },
            dataType: 'json',
            success: function(res) {
                $('#totalEnrolled').text(res.totalEnrolled);
                $('#pendingApps').text(res.pendingApps);
                $('#totalCourses').text(res.totalCourses); // Updated ID
                $('#totalSubjects').text(res.totalSubjects);
                
                // Initialize Chart
                const ctx = document.getElementById('enrollmentChart').getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: res.chartData.labels,
                        datasets: [{
                            label: 'Student Distribution',
                            data: res.chartData.values,
                            backgroundColor: 'rgba(0, 184, 148, 0.8)',
                            borderColor: '#00B894',
                            borderWidth: 2,
                            borderRadius: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: { beginAtZero: true, grid: { display: false } },
                            x: { grid: { display: false } }
                        }
                    }
                });
            }
        });
    }
    loadStats();
});
</script>

<?php include '../includes/footer.php'; ?>
