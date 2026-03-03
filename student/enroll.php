<?php
require_once '../includes/db_conn.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Student') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT student_id, firstname, lastname, middlename, gender, birthdate FROM students WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$student_id = $student['student_id'];

// Check if already enrolled
$stmt = $conn->prepare("SELECT enrollment_id FROM enrollments WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    header("Location: status.php");
    exit();
}

$page_title = "Student Enrollment";
include '../includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-xl-9">
            <div class="box-clean animate__animated animate__fadeIn">
                <div class="border-bottom pb-4 mb-5 d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h2 class="fw-bold text-primary-color mb-1">Enrollment Application Form</h2>
                        <p class="text-muted small mb-0">Academic Year 2023-2024 • Basic Education & Higher Ed</p>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="enroll-step-dot active" id="dot1"></div>
                        <div class="enroll-step-dot" id="dot2"></div>
                        <div class="enroll-step-dot" id="dot3"></div>
                    </div>
                </div>

                <form id="enrollmentForm" enctype="multipart/form-data">
                    <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
                    
                    <!-- Section A: Personal Data -->
                    <div id="enrollStep1">
                        <h5 class="fw-bold text-primary-color mb-4 d-flex align-items-center">
                            <span class="bg-primary-color text-white rounded-circle me-2 d-inline-flex align-items-center justify-content-center" style="width: 28px; height: 28px; font-size: 0.8rem;">A</span>
                            PERSONAL INFORMATION
                        </h5>
                        <div class="row g-4">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">First Name</label>
                                <input type="text" class="form-control border shadow-none py-2 px-3" name="firstname" value="<?php echo $student['firstname']; ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">Last Name</label>
                                <input type="text" class="form-control border shadow-none py-2 px-3" name="lastname" value="<?php echo $student['lastname']; ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">Middle Name</label>
                                <input type="text" class="form-control border shadow-none py-2 px-3" name="middlename" value="<?php echo $student['middlename']; ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">Gender</label>
                                <select class="form-select border shadow-none py-2 px-3" name="gender" required>
                                    <option value="Male" <?php echo ($student['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                                    <option value="Female" <?php echo ($student['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">Date of Birth</label>
                                <input type="date" class="form-control border shadow-none py-2 px-3" name="birthdate" value="<?php echo $student['birthdate']; ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">Place of Birth</label>
                                <input type="text" class="form-control border shadow-none py-2 px-3" name="birth_place" placeholder="City/Province" required>
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">Father's Name</label>
                                <input type="text" class="form-control border shadow-none py-2 px-3" name="father_name" placeholder="Full Name" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">Mother's Name</label>
                                <input type="text" class="form-control border shadow-none py-2 px-3" name="mother_name" placeholder="Full Name" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">Guardian's Name</label>
                                <input type="text" class="form-control border shadow-none py-2 px-3" name="guardian_name" placeholder="Full Name" required>
                            </div>
                        </div>
                        <div class="mt-5 pt-4 border-top text-end">
                            <button type="button" class="btn btn-primary px-5 py-3 fw-bold next-enroll-step">CONTINUE TO ACADEMICS</button>
                        </div>
                    </div>

                    <!-- Section B: Academic Info -->
                    <div id="enrollStep2" style="display: none;">
                        <h5 class="fw-bold text-primary-color mb-4 d-flex align-items-center">
                            <span class="bg-primary-color text-white rounded-circle me-2 d-inline-flex align-items-center justify-content-center" style="width: 28px; height: 28px; font-size: 0.8rem;">B</span>
                            ACADEMIC DETAILS
                        </h5>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted text-uppercase">Course / Strand Code</label>
                                <select class="form-select border shadow-none py-2 px-3" name="course_id" id="courseSelect" required>
                                    <option value="">Choose program...</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted text-uppercase">Program Description</label>
                                <input type="text" class="form-control border-0 bg-white py-2 px-3" id="courseFullName" readonly placeholder="Select a code first">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted text-uppercase">Target Year Level</label>
                                <select class="form-select border shadow-none py-2 px-3" name="year_level" id="yearSelect" required>
                                    <option value="">Choose year level...</option>
                                    <option value="1st Year">1st Year</option>
                                    <option value="2nd Year">2nd Year</option>
                                    <option value="3rd Year">3rd Year</option>
                                    <option value="4th Year">4th Year</option>
                                    <option value="Grade 11">Grade 11</option>
                                    <option value="Grade 12">Grade 12</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted text-uppercase">Desired Section</label>
                                <select class="form-select border shadow-none py-2 px-3" name="section_id" id="sectionSelect" required>
                                    <option value="">Choose section...</option>
                                </select>
                            </div>
                        </div>
                        <div class="mt-5 pt-4 border-top d-flex gap-3">
                            <button type="button" class="btn btn-light px-4 py-3 fw-bold prev-enroll-step">BACK</button>
                            <button type="button" class="btn btn-primary w-100 py-3 fw-bold next-enroll-step">CONTINUE TO DOCUMENTATION</button>
                        </div>
                    </div>

                    <!-- Section C: Requirements -->
                    <div id="enrollStep3" style="display: none;">
                        <h5 class="fw-bold text-primary-color mb-4 d-flex align-items-center">
                            <span class="bg-primary-color text-white rounded-circle me-2 d-inline-flex align-items-center justify-content-center" style="width: 28px; height: 28px; font-size: 0.8rem;">C</span>
                            DOCUMENT SUBMISSION
                        </h5>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="p-4 border border-dashed rounded-3 text-center bg-white">
                                    <i class="fas fa-file-upload fa-2x text-muted mb-3"></i>
                                    <label class="d-block small fw-bold mb-2">Report Card (Form 138)</label>
                                    <input type="file" class="form-control form-control-sm border shadow-none" name="report_card" required>
                                    <p class="x-small text-muted mt-2 mb-0">PDF, JPG, or PNG (Max 5MB)</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-4 border border-dashed rounded-3 text-center bg-white">
                                    <i class="fas fa-certificate fa-2x text-muted mb-3"></i>
                                    <label class="d-block small fw-bold mb-2">Good Moral Certificate</label>
                                    <input type="file" class="form-control form-control-sm border shadow-none" name="good_moral" required>
                                    <p class="x-small text-muted mt-2 mb-0">PDF, JPG, or PNG (Max 5MB)</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 pt-4 border-top d-flex gap-3">
                            <button type="button" class="btn btn-light px-4 py-3 fw-bold prev-enroll-step">BACK</button>
                            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-lg" id="submitEnrollBtn">SUBMIT APPLICATION</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.enroll-step-dot { width: 10px; height: 10px; border-radius: 50%; background: #CBD5E0; }
.enroll-step-dot.active { background: var(--secondary-color); box-shadow: 0 0 0 4px rgba(0, 184, 148, 0.2); }
.border-dashed { border-style: dashed !important; border-width: 2px !important; }
.x-small { font-size: 0.75rem; }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    let currentStep = 1;

    $('.next-enroll-step').on('click', function() {
        if (validateStep(currentStep)) {
            currentStep++;
            showStep(currentStep);
        }
    });

    $('.prev-enroll-step').on('click', function() {
        currentStep--;
        showStep(currentStep);
    });

    function showStep(step) {
        $('#enrollStep1, #enrollStep2, #enrollStep3').hide();
        $(`#enrollStep${step}`).fadeIn();
        
        // Update dots
        $('.enroll-step-dot').removeClass('active');
        for(let i=1; i<=step; i++) {
            $(`#dot${i}`).addClass('active');
        }
    }

    function validateStep(step) {
        let valid = true;
        $(`#enrollStep${step} [required]`).each(function() {
            if ($(this).val() === '') {
                $(this).addClass('is-invalid');
                valid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        return valid;
    }

    // Load Courses
    $.post('../actions/admin_action.php', { action: 'get_courses' }, function(res) {
        let html = '<option value="">Select Code</option>';
        window.courseData = res; // Save for lookup
        res.forEach(c => {
            html += `<option value="${c.course_id}">${c.course_code}</option>`;
        });
        $('#courseSelect').html(html);
    }, 'json');

    // Auto-fill full name and filter sections
    $('#courseSelect, #yearSelect').on('change', function() {
        const courseId = $('#courseSelect').val();
        const year = $('#yearSelect').val();

        // Update Full Name
        if (courseId) {
            const course = window.courseData.find(c => c.course_id == courseId);
            $('#courseFullName').val(course ? course.course_name : '');
        } else {
            $('#courseFullName').val('');
        }

        // Load Sections
        if (courseId && year) {
            $.post('../actions/student_action.php', { action: 'get_sections_filtered', course_id: courseId, year: year }, function(res) {
                let html = '<option value="">Select Section</option>';
                res.forEach(row => {
                    html += `<option value="${row.section_id}">${row.section_name} (Adviser: ${row.adviser})</option>`;
                });
                $('#sectionSelect').html(html);
            }, 'json');
        } else {
            $('#sectionSelect').html('<option value="">Select Section</option>');
        }
    });

    $('#enrollmentForm').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        formData.append('action', 'submit_enrollment');

        $('#submitEnrollBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Submitting...');

        $.ajax({
            url: '../actions/student_action.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Application Submitted!',
                        text: response.message
                    }).then(() => {
                        window.location.href = 'status.php';
                    });
                } else {
                    $('#submitEnrollBtn').prop('disabled', false).text('Submit Application');
                    Swal.fire('Error', response.message, 'error');
                }
            }
        });
    });
});
</script>

<?php include '../includes/footer.php'; ?>
