<?php
require_once '../includes/db_conn.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../index.php");
    exit();
}
$page_title = "Analytics & Reports";
$active_page = "reports";
include '../includes/header.php';

// Get some basic counts
$totalStudents = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];
$totalEnrollments = $conn->query("SELECT COUNT(*) as count FROM enrollments")->fetch_assoc()['count'];
$pendingApps = $conn->query("SELECT COUNT(*) as count FROM enrollments WHERE status = 'Pending'")->fetch_assoc()['count'];
?>

<div class="d-flex">
    <?php include 'sidebar.php'; ?>
    <!-- Main Content -->
    <div class="flex-grow-1" style="background-color: #FFFFFF; min-height: 100vh;">
    <!-- Top Header -->
    <header class="bg-white border-bottom py-3 px-5 d-flex align-items-center justify-content-between sticky-top">
        <div>
            <h4 class="fw-bold mb-0 text-primary-color" style="letter-spacing: -0.5px;">Analytics & Reports</h4>
            <p class="text-muted small mb-0">System-wide data visualization and documentation</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary px-4 fw-bold small" onclick="window.print()">
                <i class="fas fa-print me-2 small"></i> PRINT SUMMARY
            </button>
        </div>
    </header>

    <div class="p-4 p-lg-5">
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="box-clean p-4">
                    <h6 class="text-muted small fw-bold text-uppercase mb-3" style="letter-spacing: 1px;">Growth Overview</h6>
                    <div class="d-flex align-items-end gap-3">
                        <h2 class="fw-bold text-primary-color mb-0"><?php echo $totalStudents; ?></h2>
                        <span class="text-success small fw-bold mb-1"><i class="fas fa-arrow-up"></i> Total Registered</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="box-clean p-4">
                    <h6 class="text-muted small fw-bold text-uppercase mb-3" style="letter-spacing: 1px;">Conversion Rate</h6>
                    <div class="d-flex align-items-end gap-3">
                        <h2 class="fw-bold text-primary-color mb-0"><?php echo round(($totalEnrollments / max($totalStudents, 1)) * 100, 1); ?>%</h2>
                        <span class="text-muted small fw-bold mb-1">Registration to App</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="box-clean p-4">
                    <h6 class="text-muted small fw-bold text-uppercase mb-3" style="letter-spacing: 1px;">Pending Workload</h6>
                    <div class="d-flex align-items-end gap-3">
                        <h2 class="fw-bold text-warning mb-0"><?php echo $pendingApps; ?></h2>
                        <span class="text-muted small fw-bold mb-1">Applications Review</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="box-clean p-5 text-center py-5">
            <div class="mb-4">
                <i class="fas fa-chart-line fa-4x text-light" style="color: #E2E8F0 !important;"></i>
            </div>
            <h4 class="fw-bold text-primary-color">Reports Module initialized</h4>
            <p class="text-muted mx-auto" style="max-width: 500px;">The advanced analytics engine is processing historical data. Individual program reports and attendance logs will be available shortly.</p>
            <div class="mt-4 pt-3 border-top">
                <div class="d-flex justify-content-center gap-4">
                    <div class="text-center">
                        <p class="fw-bold text-primary-color mb-0">CSV</p>
                        <p class="x-small text-muted mb-0">Data Export</p>
                    </div>
                    <div class="text-center">
                        <p class="fw-bold text-primary-color mb-0">PDF</p>
                        <p class="x-small text-muted mb-0">Formal Report</p>
                    </div>
                    <div class="text-center">
                        <p class="fw-bold text-primary-color mb-0">XLSX</p>
                        <p class="x-small text-muted mb-0">Analysis Tool</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.x-small { font-size: 0.7rem; }
@media print {
    .sidebar, header { display: none !important; }
    .box-clean { border: 1px solid #ddd !important; box-shadow: none !important; }
}
</style>

<?php include '../includes/header.php'; ?>
