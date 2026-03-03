<?php
require_once 'includes/config.php';
$page_title = "Home";
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section bg-white border-bottom d-flex align-items-center" style="min-height: 60vh;">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8 animate__animated animate__fadeIn">
                <h1 class="display-3 fw-bold mb-4" style="color: var(--primary-color); letter-spacing: -2px;">
                    West Prime Horizon <br><span class="text-secondary-color">Institute Inc.</span>
                </h1>
                <p class="lead mb-5 text-muted mx-auto" style="max-width: 600px;">Crafting the future of 21st-century learners through excellence, innovation, and a holistic curriculum designed for global competence.</p>
                <div class="d-flex gap-3 justify-content-center">
                    <a href="login.php" class="btn btn-primary btn-lg px-5 shadow-sm" style="border-radius: 8px;">Enroll Now</a>
                    <a href="#about" class="btn btn-outline-secondary btn-lg px-5" style="border-radius: 8px;">Learn More</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Bar (Clean Boxes) -->
<section class="py-5 bg-white border-bottom">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-3">
                    <h2 class="fw-bold text-primary-color mb-1">21st</h2>
                    <p class="text-muted small mb-0 font-weight-bold">Century Learning</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3">
                    <h2 class="fw-bold text-secondary-color mb-1">Global</h2>
                    <p class="text-muted small mb-0 font-weight-bold">Competence Standards</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3">
                    <h2 class="fw-bold text-primary-color mb-1">Modern</h2>
                    <p class="text-muted small mb-0 font-weight-bold">Advanced Facilities</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-5">
    <div class="container py-4">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h6 class="text-secondary-color text-uppercase fw-bold mb-3 ls-2">About Us</h6>
                <h2 class="display-5 fw-bold mb-4 text-primary-color">Excellence Beyond Frontiers.</h2>
                <p class="text-muted mb-4 lead">WPHII is a sanctuary of learning, where tradition meets innovation. We provide a holistic environment designed to nurture mature, highly-skilled professionals ready for the global stage.</p>
                <div class="border-top pt-4 mt-4 d-flex justify-content-center gap-5">
                    <div class="text-center">
                        <i class="fas fa-certificate text-secondary-color mb-2 fa-lg"></i>
                        <p class="small fw-bold mb-0">Accredited</p>
                    </div>
                    <div class="text-center">
                        <i class="fas fa-user-graduate text-secondary-color mb-2 fa-lg"></i>
                        <p class="small fw-bold mb-0">Certified</p>
                    </div>
                    <div class="text-center">
                        <i class="fas fa-globe text-secondary-color mb-2 fa-lg"></i>
                        <p class="small fw-bold mb-0">Global</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision Section (Boxed) -->
<section class="py-5">
    <div class="container py-4">
        <div class="row g-4 d-flex">
            <div class="col-md-6">
                <div class="box-clean h-100 border-top border-secondary border-4">
                    <h4 class="fw-bold mb-3 text-primary-color">Our Vision</h4>
                    <p class="text-muted mb-0">West Prime Horizon Institute envisions mature, highly-skilled and competent graduates who live with a quality life locally and globally.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="box-clean h-100 border-top border-primary border-4">
                    <h4 class="fw-bold mb-3 text-primary-color">Our Mission</h4>
                    <p class="text-muted mb-0">We provide quality education for the 21st century learners through highly competent teachers, a holistic curriculum, and advanced facilities.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section (Smaller & Concise) -->
<footer class="py-4 bg-primary-color text-white text-center">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="text-start">
                <h5 class="fw-bold mb-1">Ready to join WPHII?</h5>
                <p class="small mb-0 opacity-75">Secure your future with world-class education.</p>
            </div>
            <a href="register.php" class="btn btn-secondary-color px-4 fw-bold">APPLY NOW</a>
        </div>
        <div class="border-top border-white border-opacity-10 mt-4 pt-3">
            <p class="mb-0 x-small opacity-50">&copy; 2024 West Prime Horizon Institute Inc. All Rights Reserved.</p>
        </div>
    </div>
</footer>

<style>
.ls-2 { letter-spacing: 2px; }
.rounded-Soft { border-radius: 12px; }
.hover-translate-y { transition: transform 0.3s ease; }
.hover-translate-y:hover { transform: translateY(-5px); }
</style>

<style>
.hero-section {
    position: relative;
    overflow: hidden;
}
.text-primary-color { color: #003366; }
.text-secondary-color { color: #FFD700; }
.btn-primary { background-color: #003366; border-color: #003366; }
.btn-primary:hover { background-color: #002244; border-color: #002244; }
.btn-secondary { background-color: #FFD700; border-color: #FFD700; color: #003366; font-weight: bold; }
.btn-secondary:hover { background-color: #e6c200; border-color: #e6c200; color: #003366; }
</style>

<?php include 'includes/footer.php'; ?>
