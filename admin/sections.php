<?php
require_once '../includes/db_conn.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../index.php");
    exit();
}
$page_title = "Manage Sections";
$active_page = "sections";
include '../includes/header.php';
?>

<div class="d-flex">
    <?php include 'sidebar.php'; ?>
    <!-- Main Content -->
    <div class="flex-grow-1" style="background-color: #FFFFFF; min-height: 100vh;">
    <!-- Top Header -->
    <header class="bg-white border-bottom py-3 px-5 d-flex align-items-center justify-content-between sticky-top">
        <div>
            <h4 class="fw-bold mb-0 text-primary-color" style="letter-spacing: -0.5px;">Institutional Sections</h4>
            <p class="text-muted small mb-0">Organize and manage student class groupings</p>
        </div>
        <button class="btn btn-primary px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#addSectionModal">
            <i class="fas fa-plus me-2 small"></i> NEW SECTION
        </button>
    </header>

    <div class="p-4 p-lg-5">
        <div class="box-clean animate__animated animate__fadeIn">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="border-0 text-muted small fw-bold text-uppercase pb-3" style="letter-spacing: 0.5px;">Program Code</th>
                            <th class="border-0 text-muted small fw-bold text-uppercase pb-3" style="letter-spacing: 0.5px;">Section Identity</th>
                            <th class="border-0 text-muted small fw-bold text-uppercase pb-3" style="letter-spacing: 0.5px;">Target Level</th>
                            <th class="border-0 text-muted small fw-bold text-uppercase pb-3" style="letter-spacing: 0.5px;">Faculty Adviser</th>
                            <th class="border-0 text-muted small fw-bold text-uppercase pb-3 text-end" style="letter-spacing: 0.5px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="sectionsTableBody">
                        <!-- Loaded via AJAX -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Section Modal -->
<div class="modal fade" id="addSectionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="addSectionForm">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Section</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Course</label>
                        <select class="form-select" name="course_id" id="courseSelectModal" required>
                            <!-- Loaded via AJAX -->
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Section Name</label>
                        <input type="text" class="form-control" name="section_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Year Level</label>
                        <select class="form-select" name="year_level" required>
                            <option value="1st Year">1st Year</option>
                            <option value="2nd Year">2nd Year</option>
                            <option value="3rd Year">3rd Year</option>
                            <option value="4th Year">4th Year</option>
                            <option value="Grade 11">Grade 11</option>
                            <option value="Grade 12">Grade 12</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Adviser</label>
                        <input type="text" class="form-control" name="adviser" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Section</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    function loadSections() {
        $.post('../actions/admin_action.php', { action: 'get_sections' }, function(res) {
            let html = '';
            res.forEach(row => {
                html += `<tr>
                    <td><span class="badge bg-light text-dark border">${row.course_code}</span></td>
                    <td class="fw-bold">${row.section_name}</td>
                    <td>${row.year_level}</td>
                    <td>${row.adviser}</td>
                    <td>
                        <button class="btn btn-sm btn-danger delete-section" data-id="${row.section_id}"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>`;
            });
            $('#sectionsTableBody').html(html);
        }, 'json');
    }
    loadSections();

    // Load courses for modal
    $.post('../actions/admin_action.php', { action: 'get_courses' }, function(res) {
        let html = '<option value="">Select Course</option>';
        res.forEach(c => {
            html += `<option value="${c.course_id}">${c.course_code} - ${c.course_name}</option>`;
        });
        $('#courseSelectModal').html(html);
    }, 'json');

    $('#addSectionForm').on('submit', function(e) {
        e.preventDefault();
        $.post('../actions/admin_action.php', $(this).serialize() + '&action=add_section', function(res) {
            if (res.status === 'success') {
                $('#addSectionModal').modal('hide');
                Swal.fire('Success', res.message, 'success');
                loadSections();
            }
        }, 'json');
    });

    $(document).on('click', '.delete-section', function() {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('../actions/admin_action.php', { action: 'delete_section', id: id }, function(res) {
                    if (res.status === 'success') {
                        Swal.fire('Deleted!', res.message, 'success');
                        loadSections();
                    }
                }, 'json');
            }
        });
    });
});
</script>
<?php include '../includes/footer.php'; ?>
