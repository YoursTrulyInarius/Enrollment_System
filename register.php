<?php
require_once 'includes/config.php';
$page_title = "Register Applicant";
include 'includes/header.php';
?>

<div class="container py-5" style="min-height: 85vh;">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="box-clean animate__animated animate__fadeIn">
                <div class="text-center mb-5">
                    <h3 class="fw-bold text-primary-color mb-2">New Applicant Registration</h3>
                    <p class="text-muted small">Fill out the form below to create your student account</p>
                    
                    <!-- Simplified Step Progress -->
                    <div class="d-flex justify-content-between align-items-center mt-5 mb-3 px-2">
                        <div class="step-box d-flex flex-column align-items-center active-step" id="stepIndicator1">
                            <span class="step-num bg-secondary-color text-white mb-2">1</span>
                            <span class="step-label small fw-bold">Personal</span>
                        </div>
                        <div class="step-line flex-grow-1 mx-2 mb-4 border-top" style="height: 2px;"></div>
                        <div class="step-box d-flex flex-column align-items-center" id="stepIndicator2">
                        <div class="step-num border text-muted mb-2">2</div>
                            <span class="step-label small fw-bold">Contact</span>
                        </div>
                        <div class="step-line flex-grow-1 mx-2 mb-4 bg-light" style="height: 2px;"></div>
                        <div class="step-box d-flex flex-column align-items-center" id="stepIndicator3">
                        <div class="step-num border text-muted mb-2">3</div>
                            <span class="step-label small fw-bold">Account</span>
                        </div>
                    </div>
                </div>
                
                <form id="registrationForm">
                    <!-- Step 1: Personal Information -->
                    <div id="step1">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase">First Name</label>
                                <input type="text" class="form-control border shadow-none py-2 px-3" name="firstname" placeholder="Ex. John" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase">Last Name</label>
                                <input type="text" class="form-control border shadow-none py-2 px-3" name="lastname" placeholder="Ex. Doe" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-uppercase">Middle Name</label>
                                <input type="text" class="form-control border shadow-none py-2 px-3" name="middlename" placeholder="Optional">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase">Gender</label>
                                <select class="form-select border shadow-none py-2 px-3" name="gender" required>
                                    <option value="">Choose...</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase">Birthday</label>
                                <input type="date" class="form-control border shadow-none py-2 px-3" name="birthdate" required>
                            </div>
                        </div>
                        <div class="mt-5 pt-3">
                            <button type="button" class="btn btn-primary w-100 py-3 next-step">CONTINUE TO CONTACT</button>
                        </div>
                    </div>

                    <!-- Step 2: Contact Details -->
                    <div id="step2" style="display: none;">
                        <div class="row g-4">
                            <div class="col-12">
                                <label class="form-label small fw-bold text-uppercase">Current Residential Address</label>
                                <textarea class="form-control border shadow-none py-2 px-3" name="address" rows="3" placeholder="Full address details..." required></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-uppercase">Active Mobile Number</label>
                                <div class="input-group border rounded p-1">
                                    <span class="input-group-text bg-transparent border-0 text-muted">+63</span>
                                    <input type="text" class="form-control border-0 shadow-none py-2" name="contact" placeholder="9123456789" maxlength="10" required>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 d-flex gap-3">
                            <button type="button" class="btn btn-light flex-grow-1 py-3 prev-step">BACK</button>
                            <button type="button" class="btn btn-primary flex-grow-2 w-100 py-3 next-step">CONTINUE TO ACCOUNT</button>
                        </div>
                    </div>

                    <!-- Step 3: Account Setup -->
                    <div id="step3" style="display: none;">
                        <div class="row g-4">
                            <div class="col-12">
                                <label class="form-label small fw-bold text-uppercase">Email Address</label>
                                <input type="email" class="form-control border shadow-none py-2 px-3" name="email" placeholder="email@example.com" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-uppercase">Choose Username</label>
                                <input type="text" class="form-control border shadow-none py-2 px-3" id="reg_username" name="username" placeholder="john_doe_2024" required>
                                <div id="usernameFeedback" class="form-text small mt-2"></div>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label small fw-bold text-uppercase">Create Password</label>
                                <div class="input-group border rounded p-1">
                                    <input type="password" class="form-control border-0 shadow-none py-2" name="password" id="reg_password" placeholder="••••••••" required>
                                    <span class="input-group-text bg-transparent border-0"><i class="fas fa-eye text-muted toggle-password cursor-pointer" data-target="#reg_password"></i></span>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label small fw-bold text-uppercase">Verify Password</label>
                                <div class="input-group border rounded p-1">
                                    <input type="password" class="form-control border-0 shadow-none py-2" id="confirm_password" placeholder="••••••••" required>
                                    <span class="input-group-text bg-transparent border-0"><i class="fas fa-eye text-muted toggle-password cursor-pointer" data-target="#confirm_password"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 d-flex gap-3">
                            <button type="button" class="btn btn-light flex-grow-1 py-3 prev-step">BACK</button>
                            <button type="submit" class="btn btn-primary w-100 py-3 shadow" id="registerBtn">COMPLETE REGISTRATION</button>
                        </div>
                    </div>
                </form>
                <div class="text-center mt-5 pt-3 border-top">
                    <p class="small text-muted mb-0">Existing applicant?</p>
                    <a href="login.php" class="text-secondary-color fw-bold text-decoration-none small text-uppercase">Log in to your account</a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.step-num {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-size: 0.85rem;
    font-weight: bold;
    transition: 0.3s;
}
.active-step .step-num {
    background-color: var(--secondary-color) !important;
    color: white !important;
    box-shadow: 0 0 0 4px rgba(0, 184, 148, 0.1);
}
.cursor-pointer { cursor: pointer; }
.form-label { letter-spacing: 0.5px; color: #4A5568; }
.form-control::placeholder { color: #A0AEC0; font-size: 0.9rem; }
</style>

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

    let currentStep = 1;

    $('.next-step').on('click', function() {
        if (validateStep(currentStep)) {
            currentStep++;
            showStep(currentStep);
        }
    });

    $('.prev-step').on('click', function() {
        currentStep--;
        showStep(currentStep);
    });

    function showStep(step) {
        $('#step1, #step2, #step3').hide();
        $(`#step${step}`).fadeIn();
        
        // Update indicators
        for(let i=1; i<=3; i++) {
            if(i <= step) {
                $(`#stepIndicator${i}`).addClass('active-step');
                $(`#stepIndicator${i} .step-num`).removeClass('bg-light text-muted').addClass('bg-secondary-color text-white');
            } else {
                $(`#stepIndicator${i}`).removeClass('active-step');
                $(`#stepIndicator${i} .step-num`).removeClass('bg-secondary-color text-white').addClass('bg-light text-muted');
            }
        }
    }

    function validateStep(step) {
        let valid = true;
        $(`#step${step} [required]`).each(function() {
            if ($(this).val() === '') {
                $(this).addClass('is-invalid');
                valid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        return valid;
    }

    $('#reg_username').on('keyup', function() {
        const username = $(this).val();
        if (username.length > 3) {
            $.post('actions/auth_action.php', { action: 'check_username', username: username }, function(res) {
                if (res.exists) {
                    $('#usernameFeedback').text('Username already taken').addClass('text-danger').removeClass('text-success');
                    $('#registerBtn').prop('disabled', true);
                } else {
                    $('#usernameFeedback').text('Username available').addClass('text-success').removeClass('text-danger');
                    $('#registerBtn').prop('disabled', false);
                }
            }, 'json');
        }
    });

    $('#registrationForm').on('submit', function(e) {
        e.preventDefault();
        
        if ($('#reg_password').val() !== $('#confirm_password').val()) {
            Swal.fire('Error', 'Passwords do not match.', 'error');
            return;
        }

        const formData = $(this).serialize() + '&action=register';
        
        $('#registerBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Processing...');

        $.ajax({
            url: 'actions/auth_action.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Registration Successful!',
                        text: response.message,
                        confirmButtonText: 'Log In Now'
                    }).then(() => {
                        window.location.href = 'index.php';
                    });
                } else {
                    $('#registerBtn').prop('disabled', false).text('Complete Registration');
                    Swal.fire('Error', response.message, 'error');
                }
            }
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
