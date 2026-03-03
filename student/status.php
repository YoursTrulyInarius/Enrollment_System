<?php
require_once '../includes/db_conn.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Student') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT e.*, s.firstname, s.lastname, c.course_name, c.course_code 
                        FROM enrollments e 
                        JOIN students s ON e.student_id = s.student_id 
                        JOIN courses c ON e.course_id = c.course_id
                        WHERE s.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$enrollment = $stmt->get_result()->fetch_assoc();

$page_title = "Enrollment Status";
include '../includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header Area -->
            <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-4">
                <div>
                    <h2 class="fw-bold text-primary-color mb-1">Student Dashboard</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="../index.php" class="text-decoration-none text-muted small">Home</a></li>
                            <li class="breadcrumb-item active small" aria-current="page">Application Status</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="text-end d-none d-sm-block">
                        <p class="fw-bold mb-0 small"><?php echo $_SESSION['username']; ?></p>
                        <p class="text-muted small mb-0">Student Account</p>
                    </div>
                    <a href="../logout.php" class="btn btn-outline-primary btn-sm px-3 rounded-pill">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>

            <?php if (!$enrollment): ?>
                <div class="box-clean text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-file-signature fa-4x text-primary-color opacity-25"></i>
                    </div>
                    <h3 class="fw-bold text-primary-color">No active application found</h3>
                    <p class="text-muted mx-auto mb-5" style="max-width: 450px;">You haven't submitted an enrollment form for the upcoming academic year yet.</p>
                    <a href="enroll.php" class="btn btn-primary px-5 py-3 fw-bold">START NEW ENROLLMENT</a>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <div class="col-md-4">
                        <!-- Left Panel: Status Summary -->
                        <div class="box-clean h-100 text-center">
                            <?php 
                            if ($status === 'Approved') {
                                $icon = 'fa-check-circle';
                                $color = 'text-secondary-color';
                                $labelClass = 'bg-secondary-color text-white';
                            } elseif ($status === 'Rejected') {
                                $icon = 'fa-times-circle';
                                $color = 'text-primary-color';
                                $labelClass = 'border border-dark text-dark';
                            } else {
                                $icon = 'fa-clock';
                                $color = 'text-primary-color';
                                $labelClass = 'bg-primary-color text-white';
                            }
                            ?>
                            <div class="mb-4 mt-3">
                                <i class="fas <?php echo $icon . ' ' . $color; ?> fa-5x"></i>
                            </div>
                            <span class="badge rounded-pill px-3 py-2 mb-3 <?php echo $labelClass; ?>" style="font-size: 0.85rem;">
                                <?php echo strtoupper($status); ?>
                            </span>
                            <h5 class="fw-bold text-primary-color mb-3">Application Status</h5>
                            <p class="small text-muted mb-0">Ref: #E-<?php echo str_pad($enrollment['enrollment_id'], 5, '0', STR_PAD_LEFT); ?></p>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <!-- Right Panel: Application Details -->
                        <div class="box-clean h-100">
                            <h5 class="fw-bold text-primary-color mb-4 pb-3 border-bottom">Application Details</h5>
                            
                            <div class="row g-4">
                                <div class="col-sm-6">
                                    <label class="small text-muted text-uppercase fw-bold d-block mb-1" style="letter-spacing: 0.5px;">Student Name</label>
                                    <p class="fw-bold text-primary-color mb-0"><?php echo $enrollment['firstname'] . ' ' . $enrollment['lastname']; ?></p>
                                </div>
                                <div class="col-sm-6">
                                    <label class="small text-muted text-uppercase fw-bold d-block mb-1" style="letter-spacing: 0.5px;">Applied Date</label>
                                    <p class="fw-bold text-primary-color mb-0"><?php echo date('F d, Y', strtotime($enrollment['date_enrolled'])); ?></p>
                                </div>
                                <div class="col-12">
                                    <label class="small text-muted text-uppercase fw-bold d-block mb-1" style="letter-spacing: 0.5px;">Selected Program</label>
                                    <p class="fw-bold text-primary-color mb-0"><?php echo $enrollment['course_name']; ?> (<?php echo $enrollment['course_code']; ?>)</p>
                                </div>
                                <div class="col-sm-6">
                                    <label class="small text-muted text-uppercase fw-bold d-block mb-1" style="letter-spacing: 0.5px;">Year Level</label>
                                    <p class="fw-bold text-primary-color mb-0"><?php echo $enrollment['year_level']; ?></p>
                                </div>
                                <div class="col-sm-6">
                                    <label class="small text-muted text-uppercase fw-bold d-block mb-1" style="letter-spacing: 0.5px;">Academic Year</label>
                                    <p class="fw-bold text-primary-color mb-0"><?php echo $enrollment['academic_year']; ?></p>
                                </div>
                            </div>

                             <div class="mt-5 p-3 rounded-3 bg-white border border-secondary">
                                <div class="d-flex gap-3">
                                    <i class="fas fa-info-circle text-primary-color mt-1"></i>
                                    <div>
                                        <p class="small fw-bold text-primary-color mb-1">What's next?</p>
                                        <?php if ($status === 'Pending'): ?>
                                            <p class="small text-muted mb-0">Your application is currently being reviewed by the registrar. Please check back regularly for updates.</p>
                                        <?php elseif ($status === 'Approved'): ?>
                                            <p class="small text-muted mb-0">Your application has been successful! Please visit the admissions office for your official student identification card.</p>
                                        <?php else: ?>
                                            <p class="small text-muted mb-0">Unfortunately, your application was not approved. You may contact the registrar's office for more information regarding your case.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            <p class="text-center mt-5 text-muted small">Need assistance? Contact us at support@wphii.edu.ph</p>
        </div>
    </div>
</div>

<style>
.ls-1 { letter-spacing: 1px; font-size: 0.65rem; }
.btn-white { background: white; border: 1px solid #eee; transition: 0.3s; }
.btn-white:hover { border-color: var(--secondary-color); transform: translateY(-2px); }
</style>

<?php include '../includes/footer.php'; ?>
