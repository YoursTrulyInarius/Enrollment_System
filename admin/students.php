<?php
require_once '../includes/db_conn.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../index.php");
    exit();
}
$page_title = "Manage Students";
$active_page = "students";
include '../includes/header.php';
?>

<div class="d-flex">
    <?php include 'sidebar.php'; ?>
    <!-- Main Content -->
    <div class="flex-grow-1" style="background-color: #FFFFFF; min-height: 100vh;">
    <!-- Top Header -->
    <header class="bg-white border-bottom py-3 px-5 d-flex align-items-center justify-content-between sticky-top">
        <div>
            <h4 class="fw-bold mb-0 text-primary-color" style="letter-spacing: -0.5px;">Student Registry</h4>
            <p class="text-muted small mb-0">Monitor and process enrollment applications</p>
        </div>
        <div class="d-flex align-items-center gap-3">
            <select class="form-select form-select-sm border shadow-none" id="statusFilter" style="width: 180px; border-radius: 8px;">
                <option value="All">All Statuses</option>
                <option value="Pending">Pending Review</option>
                <option value="Approved">Verified Students</option>
                <option value="Rejected">Declined Apps</option>
            </select>
        </div>
    </header>

    <div class="p-4 p-lg-5">
        <div class="box-clean animate__animated animate__fadeIn">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="border-0 text-muted small fw-bold text-uppercase pb-3" style="letter-spacing: 0.5px;">Student Profile</th>
                            <th class="border-0 text-muted small fw-bold text-uppercase pb-3" style="letter-spacing: 0.5px;">Program</th>
                            <th class="border-0 text-muted small fw-bold text-uppercase pb-3" style="letter-spacing: 0.5px;">Academic Level</th>
                            <th class="border-0 text-muted small fw-bold text-uppercase pb-3" style="letter-spacing: 0.5px;">Submission</th>
                            <th class="border-0 text-muted small fw-bold text-uppercase pb-3" style="letter-spacing: 0.5px;">Status</th>
                            <th class="border-0 text-muted small fw-bold text-uppercase pb-3 text-end" style="letter-spacing: 0.5px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="enrolleesTableBody">
                        <!-- Loaded via AJAX -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- View Details Modal -->
<div class="modal fade" id="viewDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 box-clean p-0 shadow-lg">
            <div class="modal-header border-bottom px-4 py-3">
                <div>
                    <h5 class="modal-title fw-bold text-primary-color mb-0">Application Dossier</h5>
                    <p class="text-muted small mb-0">Review student credentials and uploaded files</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" id="detailsContent">
                <!-- Loaded via AJAX -->
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    function loadStudents(status = 'All') {
        $.post('../actions/admin_action.php', { action: 'get_enrollees', status: status }, function(res) {
            let html = '';
            if (res.length === 0) {
                html = '<tr><td colspan="6" class="text-center py-5 text-muted small">No applications found matching your criteria</td></tr>';
            } else {
                res.forEach(row => {
                    let statusBadge = '';
                    if(row.status === 'Pending') statusBadge = '<span class="badge border border-dark text-dark rounded-pill px-3">PENDING</span>';
                    else if(row.status === 'Approved') statusBadge = '<span class="badge bg-secondary-color text-white rounded-pill px-3">VERIFIED</span>';
                    else statusBadge = '<span class="badge border border-dark text-dark opacity-50 rounded-pill px-3">DECLINED</span>';

                    html += `<tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="border rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #FFFFFF;">
                                    <i class="fas fa-user-graduate text-primary-color small"></i>
                                </div>
                                <span class="fw-bold text-primary-color">${row.lastname}, ${row.firstname}</span>
                            </div>
                        </td>
                        <td><span class="fw-bold x-small text-muted">${row.course_code}</span></td>
                        <td><span class="small">${row.year_level}</span></td>
                        <td class="small text-muted">${new Date(row.date_enrolled).toLocaleDateString()}</td>
                        <td>${statusBadge}</td>
                        <td class="text-end">
                            <div class="btn-group gap-1">
                                <button class="btn btn-sm btn-light border p-2 px-3 view-details" data-id="${row.enrollment_id}" title="View Details"><i class="fas fa-eye text-primary-color"></i></button>
                                ${row.status === 'Pending' ? `
                                    <button class="btn btn-sm btn-light border p-2 px-3 approve-btn" data-id="${row.enrollment_id}" title="Approve"><i class="fas fa-check text-secondary-color"></i></button>
                                    <button class="btn btn-sm btn-light border p-2 px-3 reject-btn" data-id="${row.enrollment_id}" title="Reject"><i class="fas fa-times text-primary-color"></i></button>
                                ` : ''}
                            </div>
                        </td>
                    </tr>`;
                });
            }
            $('#enrolleesTableBody').html(html);
        }, 'json');
    }
    loadStudents();

    $('#statusFilter').on('change', function() {
        loadStudents($(this).val());
    });

    $(document).on('click', '.view-details', function() {
        const id = $(this).data('id');
        $.post('../actions/admin_action.php', { action: 'view_enrollee_details', id: id }, function(res) {
            let html = `
                <div class="row g-4">
                    <div class="col-md-6 border-end">
                        <h6 class="fw-bold text-primary-color mb-3 text-uppercase x-small" style="letter-spacing: 1px;">Primary Data</h6>
                        <div class="vstack gap-3">
                            <div><label class="x-small text-muted d-block text-uppercase fw-bold">Full Identity</label><p class="fw-bold text-primary-color mb-0">${res.firstname} ${res.middlename || ''} ${res.lastname}</p></div>
                            <div class="row g-2">
                                <div class="col-6"><label class="x-small text-muted d-block text-uppercase fw-bold">Gender</label><p class="fw-bold text-primary-color mb-0">${res.gender}</p></div>
                                <div class="col-6"><label class="x-small text-muted d-block text-uppercase fw-bold">Birthdate</label><p class="fw-bold text-primary-color mb-0">${res.birthdate}</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold text-primary-color mb-3 text-uppercase x-small" style="letter-spacing: 1px;">Academics & Files</h6>
                        <div class="vstack gap-3">
                            <div><label class="x-small text-muted d-block text-uppercase fw-bold">Application Range</label><p class="fw-bold text-primary-color mb-0">${res.course_name} (${res.course_code})</p></div>
                            <div class="d-flex gap-2 mt-2">
                                <a href="../uploads/${res.report_card_path}" target="_blank" class="btn btn-outline-primary btn-sm flex-grow-1 fw-bold"><i class="fas fa-file-pdf me-2"></i> Report Card</a>
                                <a href="../uploads/${res.good_moral_path}" target="_blank" class="btn btn-outline-primary btn-sm flex-grow-1 fw-bold"><i class="fas fa-certificate me-2"></i> Good Moral</a>
                            </div>
                        </div>
                    </div>
                </div>`;
            $('#detailsContent').html(html);
            $('#viewDetailsModal').modal('show');
        }, 'json');
    });

    $(document).on('click', '.approve-btn', function() {
        const id = $(this).data('id');
        updateStatus(id, 'Approved');
    });

    $(document).on('click', '.reject-btn', function() {
        const id = $(this).data('id');
        updateStatus(id, 'Rejected');
    });

    function updateStatus(id, status) {
        Swal.fire({
            title: `Confirm ${status}?`,
            text: `Are you sure you want to mark this application as ${status.toLowerCase()}?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: status === 'Approved' ? 'var(--secondary-color)' : 'var(--primary-color)',
            confirmButtonText: `YES, ${status.toUpperCase()}`
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('../actions/admin_action.php', { action: 'update_enrollment_status', id: id, status: status }, function(res) {
                    if (res.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Status Updated',
                            text: `Student enrollment has been ${status.toLowerCase()} successfully.`
                        });
                        loadStudents($('#statusFilter').val());
                    }
                }, 'json');
            }
        });
    }
});
</script>

<style>
.x-small { font-size: 0.7rem; }
.cursor-pointer { cursor: pointer; }
</style>

<?php include '../includes/footer.php'; ?>

<?php include '../includes/footer.php'; ?>
