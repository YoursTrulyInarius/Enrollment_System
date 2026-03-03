<div class="sidebar d-flex flex-column p-4 border-end bg-white" style="min-height: 100vh; width: 280px; position: sticky; top: 0;">
    <div class="mb-5 mt-2 px-2">
        <a href="../index.php" class="text-decoration-none">
            <span class="fw-bold text-primary-color" style="letter-spacing: -0.5px; font-size: 1.15rem;">WPHII <span class="text-secondary-color">Portal</span></span>
        </a>
    </div>
    
    <div class="small fw-bold text-muted text-uppercase mb-3 px-2" style="font-size: 0.7rem; letter-spacing: 1px;">Main Administration</div>
    <nav class="nav flex-column gap-2 mb-auto">
        <a href="dashboard.php" class="sidebar-item <?php echo ($active_page == 'dashboard') ? 'active' : ''; ?>">
            <i class="fas fa-chart-pie"></i> <span>Insights Hub</span>
        </a>
        <a href="courses.php" class="sidebar-item <?php echo ($active_page == 'courses') ? 'active' : ''; ?>">
            <i class="fas fa-graduation-cap"></i> <span>Academic Programs</span>
        </a>
        <a href="students.php" class="sidebar-item <?php echo ($active_page == 'students') ? 'active' : ''; ?>">
            <i class="fas fa-user-graduate"></i> <span>Student Registry</span>
        </a>
        
        <div class="small fw-bold text-muted text-uppercase mt-4 mb-3 px-2" style="font-size: 0.7rem; letter-spacing: 1px;">Configuration</div>
        <a href="sections.php" class="sidebar-item <?php echo ($active_page == 'sections') ? 'active' : ''; ?>">
            <i class="fas fa-th-list"></i> <span>Institutional Sections</span>
        </a>
        <a href="subjects.php" class="sidebar-item <?php echo ($active_page == 'subjects') ? 'active' : ''; ?>">
            <i class="fas fa-book-open"></i> <span>Curriculum Mgr</span>
        </a>
        <a href="reports.php" class="sidebar-item <?php echo ($active_page == 'reports') ? 'active' : ''; ?>">
            <i class="fas fa-file-invoice"></i> <span>Analytics & Reports</span>
        </a>
    </nav>
    
    <div class="mt-5 border-top pt-4">
        <div class="p-3 border rounded-3 mb-3 d-flex align-items-center gap-3">
            <div class="bg-primary-color text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                <i class="fas fa-shield-alt small"></i>
            </div>
            <div class="overflow-hidden">
                <p class="fw-bold text-primary-color small mb-0 text-truncate">Administrator</p>
                <p class="text-muted xx-small mb-0">System Superuser</p>
            </div>
        </div>
        <a href="../logout.php" class="btn btn-outline-primary w-100 py-2 small fw-bold">
            <i class="fas fa-sign-out-alt me-2"></i> EXIT PORTAL
        </a>
    </div>
</div>

<style>
.sidebar-item {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    text-decoration: none;
    color: #4A5568 !important;
    font-weight: 500;
    font-size: 0.9rem;
    border-radius: 8px;
    transition: 0.2s;
    gap: 12px;
}
.sidebar-item i { width: 20px; text-align: center; font-size: 1rem; color: #718096; }
.sidebar-item:hover { background: #FFFFFF; border-left: 4px solid var(--secondary-color); color: var(--primary-color) !important; }
.sidebar-item.active {
    background: var(--primary-color);
    color: white !important;
    font-weight: 600;
}
.sidebar-item.active i { color: var(--secondary-color); }
.xx-small { font-size: 0.65rem; }
</style>
