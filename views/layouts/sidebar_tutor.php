<!-- Tutor Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="<?= url('tutor') ?>" class="sidebar-brand">
            <i class="bi bi-mortarboard-fill me-2"></i>
            <span><?= APP_NAME ?></span>
        </a>
        <button class="btn btn-link text-white d-lg-none" id="sidebarClose">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="sidebar-body">
        <ul class="sidebar-nav">
            <!-- Dashboard -->
            <li class="nav-item">
                <a href="<?= url('tutor') ?>" class="nav-link <?= activeClass('tutor', 'dashboard') ?> <?= activeClass('tutor', 'index') ?>">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Classes Section -->
            <li class="nav-header">Classes</li>

            <!-- My Classes -->
            <li class="nav-item">
                <a href="<?= url('tutor', ['action' => 'classes']) ?>" class="nav-link <?= activeClass('tutor', 'classes') ?>">
                    <i class="bi bi-calendar3"></i>
                    <span>My Classes</span>
                </a>
            </li>

            <!-- Attendance -->
            <li class="nav-item">
                <a href="<?= url('tutor', ['action' => 'attendance']) ?>" class="nav-link <?= activeClass('tutor', 'attendance') ?>">
                    <i class="bi bi-clipboard-check"></i>
                    <span>Mark Attendance</span>
                </a>
            </li>

            <!-- Materials Section -->
            <li class="nav-header">Materials</li>

            <!-- Upload Materials -->
            <li class="nav-item">
                <a href="<?= url('tutor', ['action' => 'materials']) ?>" class="nav-link <?= activeClass('tutor', 'materials') ?>">
                    <i class="bi bi-file-earmark-arrow-up"></i>
                    <span>Learning Materials</span>
                </a>
            </li>

            <!-- Account Section -->
            <li class="nav-header">Account</li>

            <!-- Profile -->
            <li class="nav-item">
                <a href="<?= url('tutor', ['action' => 'profile']) ?>" class="nav-link <?= activeClass('tutor', 'profile') ?>">
                    <i class="bi bi-person"></i>
                    <span>My Profile</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="sidebar-footer">
        <a href="<?= url('logout') ?>" class="btn btn-outline-light btn-sm w-100">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </a>
    </div>
</aside>