<?php
require_once 'includes/config.php';
$page_title = "Login";
include 'includes/header.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'Admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: student/status.php");
    }
    exit();
}
?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 85vh;">
    <div class="box-clean animate__animated animate__zoomIn" style="max-width: 420px; width: 100%;">
        <div class="text-center mb-5">
            <h3 class="fw-bold text-primary-color mb-2">Student Portal</h3>
            <p class="text-muted small">Enter your credentials to access your account</p>
        </div>
        <form id="loginForm">
            <div class="mb-4">
                <label class="form-label small fw-bold text-uppercase" style="letter-spacing: 1px;">Email or Username</label>
                <div class="input-group border rounded-3 p-1">
                    <span class="input-group-text bg-transparent border-0"><i class="fas fa-envelope text-muted"></i></span>
                    <input type="text" class="form-control border-0 shadow-none py-2" id="username" name="username" placeholder="email@example.com / jdoe_123" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold text-uppercase" style="letter-spacing: 1px;">Password</label>
                <div class="input-group border rounded-3 p-1">
                    <span class="input-group-text bg-transparent border-0"><i class="fas fa-lock text-muted"></i></span>
                    <input type="password" class="form-control border-0 shadow-none py-2" id="password" name="password" placeholder="••••••••" required>
                    <span class="input-group-text bg-transparent border-0"><i class="fas fa-eye text-muted toggle-password cursor-pointer" data-target="#password"></i></span>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold mb-4" id="loginBtn">
                SIGN IN
            </button>
        </form>
        <div class="text-center">
            <p class="small text-muted mb-0">Don't have an account yet?</p>
            <a href="register.php" class="text-secondary-color fw-bold text-decoration-none small">Register Here</a>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('.toggle-password').on('click', function() {
        const target = $(this).data('target');
        const input = $(target);
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            $(this).removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            input.attr('type', 'password');
            $(this).removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });

    $('#loginForm').on('submit', function(e) {
        e.preventDefault();
        const username = $('#username').val();
        const password = $('#password').val();
        
        $('#loginBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Logging in...');
        
        $.ajax({
            url: 'actions/auth_action.php',
            type: 'POST',
            data: {
                action: 'login',
                username: username,
                password: password
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = response.redirect;
                    });
                } else {
                    $('#loginBtn').prop('disabled', false).text('LOG IN');
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: response.message
                    });
                }
            },
            error: function() {
                $('#loginBtn').prop('disabled', false).text('LOG IN');
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An unexpected error occurred.'
                });
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
