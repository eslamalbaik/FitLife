<!-- start Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold primary-color fs-3 d-flex align-items-center" href="<?= route("home"); ?>">
            FitLife
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link fw-500" href="<?= route("home"); ?>">Home</a>
                </li>
                <?php if(\Core\Session::has('user')): ?>
                <li class="nav-item">
                    <a class="nav-link fw-500" href="<?= route("vegan-plans"); ?>">Diet Plans</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-500" href="<?= route("exercises"); ?>">Exercises</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-500" href="<?= route("bmi-calculator"); ?>">Calculators</a>
                </li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 d-flex align-items-center">
                <?php
                    if(!\Core\Session::has('user')): ?>
                <li class="nav-item">
                    <a class="nav-link fw-500 px-3" href="<?= route("login"); ?>" style="color: var(--primary-color);">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Login
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn ms-2 px-4 py-2 fw-500 register-btn" href="<?= route("register"); ?>" style="background: var(--primary-color); color: white; border-radius: 8px; transition: all 0.3s ease;">
                        <i class="bi bi-person-plus me-1"></i>Register
                    </a>
                </li>
                <?php else: 
                    $user = \Core\Session::get('user');
                ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-500 d-flex align-items-center px-3 py-2" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="border-radius: 8px; transition: all 0.3s ease;">
                        <div class="d-flex align-items-center">
                            <div class="user-avatar me-2" style="width: 36px; height: 36px; background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 0.9rem;">
                                <?= strtoupper(substr($user['name'], 0, 1)) ?>
                            </div>
                            <div class="d-flex flex-column">
                                <span class="fw-semibold" style="font-size: 0.95rem;"><?= htmlspecialchars($user['name']) ?></span>
                                <span class="badge bg-success" style="font-size: 0.65rem; padding: 0.2rem 0.4rem;">
                                    <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i> Online
                                </span>
                            </div>
                            <i class="bi bi-chevron-down ms-2" style="font-size: 0.8rem;"></i>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg" aria-labelledby="userDropdown" style="border-radius: 12px; border: 1px solid #e2e8f0; min-width: 220px; margin-top: 0.5rem;">
                        <li>
                            <a class="dropdown-item py-2 px-3" href="<?= route("profile"); ?>" style="transition: all 0.2s ease;">
                                <i class="bi bi-person me-2" style="color: var(--primary-color);"></i>My Profile
                            </a>
                        </li>
                        <?php if($user['role'] === 'admin'): ?>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <a class="dropdown-item py-2 px-3" href="<?= route("admin-control"); ?>" style="transition: all 0.2s ease;">
                                <i class="bi bi-gear me-2" style="color: var(--primary-color);"></i>Admin Panel
                            </a>
                        </li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <a class="dropdown-item py-2 px-3 text-danger" href="<?= route("logout"); ?>" style="transition: all 0.2s ease;">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<!-- end Navbar -->