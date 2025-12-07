<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Admin Dashboard' ?> - FitLife</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Admin Dashboard CSS -->
    <link rel="stylesheet" href="<?= public_path('css/admin-dashboard.css') ?>">
    
    <?php if (isset($additionalCSS)): ?>
        <?php foreach ($additionalCSS as $css): ?>
            <link rel="stylesheet" href="<?= $css ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
    <?php
    use Core\Session;
    
    if (!Session::has('user')) {
        redirect(route("login"));
    }
    
    $user = Session::get('user');
    
    if ($user['role'] !== 'admin') {
        redirect(route("home"));
    }
    ?>
    
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="admin-sidebar-header">
            <a href="<?= route("admin-control") ?>" class="admin-sidebar-logo">
                <span class="admin-sidebar-logo-text">FitLife Admin</span>
            </a>
            <button class="admin-sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
                <i class="bi bi-chevron-left"></i>
            </button>
        </div>
        
        <nav>
            <ul class="admin-sidebar-nav">
                <li class="admin-sidebar-nav-item">
                    <a href="<?= route("admin-control") ?>" class="admin-sidebar-nav-link <?= (isset($currentPage) && $currentPage === 'dashboard') ? 'active' : '' ?>">
                        <span class="admin-sidebar-nav-icon"><i class="bi bi-speedometer2"></i></span>
                        <span class="admin-sidebar-nav-text">Dashboard</span>
                    </a>
                </li>
                <li class="admin-sidebar-nav-item">
                    <a href="<?= route("admin-diet-management") ?>" class="admin-sidebar-nav-link <?= (isset($currentPage) && $currentPage === 'diet') ? 'active' : '' ?>">
                        <span class="admin-sidebar-nav-icon"><i class="bi bi-egg-fried"></i></span>
                        <span class="admin-sidebar-nav-text">Diet Plans</span>
                    </a>
                </li>
                <li class="admin-sidebar-nav-item">
                    <a href="<?= route("admin-exercise-management") ?>" class="admin-sidebar-nav-link <?= (isset($currentPage) && $currentPage === 'exercise') ? 'active' : '' ?>">
                        <span class="admin-sidebar-nav-icon"><i class="bi bi-activity"></i></span>
                        <span class="admin-sidebar-nav-text">Exercises</span>
                    </a>
                </li>
                <li class="admin-sidebar-nav-item">
                    <a href="<?= route("admin-user-management") ?>" class="admin-sidebar-nav-link <?= (isset($currentPage) && $currentPage === 'user') ? 'active' : '' ?>">
                        <span class="admin-sidebar-nav-icon"><i class="bi bi-people"></i></span>
                        <span class="admin-sidebar-nav-text">Users</span>
                    </a>
                </li>
            </ul>
        </nav>
        
        <div class="admin-sidebar-footer">
            <a href="<?= route("logout") ?>" class="admin-sidebar-nav-link text-danger">
                <span class="admin-sidebar-nav-icon"><i class="bi bi-box-arrow-right"></i></span>
                <span class="admin-sidebar-nav-text">Logout</span>
            </a>
        </div>
    </aside>
    
    <!-- Main Content Wrapper -->
    <div class="admin-main-content">
        <!-- Header -->
        <header class="admin-header">
            <div class="admin-header-search">
                <i class="bi bi-search admin-header-search-icon"></i>
                <input type="text" class="admin-header-search-input" placeholder="Search..." aria-label="Search">
            </div>
            
            <div class="admin-header-actions">
                <button class="admin-header-notification" aria-label="Notifications">
                    <i class="bi bi-bell"></i>
                    <span class="admin-header-notification-badge"></span>
                </button>
                
                <div class="admin-header-user dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                    <div class="admin-header-user-avatar">
                        <?= strtoupper(substr($user['name'], 0, 1)) ?>
                    </div>
                    <div class="admin-header-user-info">
                        <span class="admin-header-user-name"><?= htmlspecialchars($user['name']) ?></span>
                        <span class="admin-header-user-role">Administrator</span>
                    </div>
                    <i class="bi bi-chevron-down"></i>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg" aria-labelledby="userDropdown" style="border-radius: var(--border-radius); border: 1px solid var(--border-color); min-width: 200px;">
                    <li><a class="dropdown-item" href="<?= route("profile") ?>" style="padding: 0.75rem 1rem;"><i class="bi bi-person me-2"></i>Profile</a></li>
                    <li><a class="dropdown-item" href="<?= route("home") ?>" style="padding: 0.75rem 1rem;"><i class="bi bi-house me-2"></i>Back to Site</a></li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li><a class="dropdown-item text-danger" href="<?= route("logout") ?>" style="padding: 0.75rem 1rem;"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
            </div>
        </header>
        
        <!-- Page Content -->
        <main class="admin-content">
            <?= $content ?? '' ?>
        </main>
    </div>
    
    <!-- Mobile Menu Toggle -->
    <button class="admin-mobile-menu-toggle d-lg-none" id="mobileMenuToggle" aria-label="Toggle menu">
        <i class="bi bi-list"></i>
    </button>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Admin Dashboard JS -->
    <script>
        // Sidebar Toggle
        const sidebar = document.getElementById('adminSidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('collapsed');
                localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
            });
        }
        
        if (mobileMenuToggle) {
            mobileMenuToggle.addEventListener('click', () => {
                sidebar.classList.toggle('mobile-open');
            });
        }
        
        // Restore sidebar state
        if (localStorage.getItem('sidebarCollapsed') === 'true') {
            sidebar.classList.add('collapsed');
        }
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 1024 && 
                !sidebar.contains(e.target) && 
                !mobileMenuToggle.contains(e.target) &&
                sidebar.classList.contains('mobile-open')) {
                sidebar.classList.remove('mobile-open');
            }
        });
    </script>
    
    <?php if (isset($additionalJS)): ?>
        <?php foreach ($additionalJS as $js): ?>
            <script type="module" src="<?= $js ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>

