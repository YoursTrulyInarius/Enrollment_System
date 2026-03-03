<?php
require_once '../includes/db_conn.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../index.php");
    exit();
}
$page_title = "Manage Courses";
$active_page = "courses";
include '../includes/header.php';
?>

<div class="d-flex">
    <?php include 'sidebar.php'; ?>
    <!-- Main Content -->
    <div class="flex-grow-1" style="background-color: #FFFFFF; min-height: 100vh;">
    <!-- Top Header -->
    <header class="bg-white border-bottom py-3 px-5 d-flex align-items-center justify-content-between sticky-top">
        <div>
            <h4 class="fw-bold mb-0 text-primary-color" style="letter-spacing: -0.5px;">Academic Programs</h4>
            <p class="text-muted small mb-0">Define and manage course strands and college programs</p>
        </div>
        <button class="btn btn-primary px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#addCourseModal">
            <i class="fas fa-plus me-2 small"></i> NEW PROGRAM
        </button>
    </header>

    <div class="p-4 p-lg-5">
        <div class="box-clean animate__animated animate__fadeIn">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="border-0 text-muted small fw-bold text-uppercase pb-3" style="letter-spacing: 0.5px;">Category</th>
                            <th class="border-0 text-muted small fw-bold text-uppercase pb-3" style="letter-spacing: 0.5px;">Program Code</th>
                            <th class="border-0 text-muted small fw-bold text-uppercase pb-3" style="letter-spacing: 0.5px;">Full Description</th>
                            <th class="border-0 text-muted small fw-bold text-uppercase pb-3 text-end" style="letter-spacing: 0.5px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="coursesTableBody">
                        <!-- Loaded via AJAX -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Course Modal -->
<div class="modal fade" id="addCourseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="addCourseForm">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Course / Strand</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select class="form-select" name="category" required>
                            <option value="College">College</option>
                            <option value="Senior High Strand">Senior High Strand</option>
                            <option value="Senior High TVL">Senior High TVL</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Course/Strand Code</label>
                        <input type="text" class="form-control" name="course_code" placeholder="e.g. BSIT, STEM, SMAW" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" name="course_name" placeholder="e.g. Bachelor of Science in Information Technology" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    function loadCourses() {
        $.post('../actions/admin_action.php', { action: 'get_courses' }, function(res) {
            let html = '';
            res.forEach(row => {
                html += `<tr>
                    <td><span class="badge border border-dark text-dark px-3">${row.category}</span></td>
                    <td class="fw-bold text-primary-color">${row.course_code}</td>
                    <td>${row.course_name}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary delete-course" data-id="${row.course_id}"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>`;
            });
            $('#coursesTableBody').html(html);
        }, 'json');
    }
    loadCourses();

    $('#addCourseForm').on('submit', function(e) {
        e.preventDefault();
        $.post('../actions/admin_action.php', $(this).serialize() + '&action=add_course', function(res) {
            if (res.status === 'success') {
                $('#addCourseModal').modal('hide');
                Swal.fire('Success', res.message, 'success');
                loadCourses();
                $('#addCourseForm')[0].reset();
            } else {
                Swal.fire('Error', res.message, 'error');
            }
        }, 'json');
    });

    $(document).on('click', '.delete-course', function() {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Delete this course?',
            text: "This will remove all linked sections and enrollments!",
            icon: 'warning',
            showCancelButton: true
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('../actions/admin_action.php', { action: 'delete_course', id: id }, function(res) {
                    if (res.status === 'success') {
                        Swal.fire('Deleted!', res.message, 'success');
                        loadCourses();
                    }
                }, 'json');
            }
        });
    });
});
</script>
<?php include '../includes/footer.php'; ?>
