<!-- Student Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="<?= url('student') ?>" class="sidebar-brand">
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
                <a href="<?= url('student') ?>" class="nav-link <?= activeClass('student', 'dashboard') ?> <?= activeClass('student', 'index') ?>">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Academic Section -->
            <li class="nav-header">Academic</li>

            <!-- My Subjects -->
            <li class="nav-item">
                <a href="<?= url('student', ['action' => 'subjects']) ?>" class="nav-link <?= activeClass('student', 'subjects') ?>">
                    <i class="bi bi-book"></i>
                    <span>My Subjects</span>
                </a>
            </li>

            <!-- Enroll in Classes -->
            <li class="nav-item">
                <a href="<?= url('student', ['action' => 'available-classes']) ?>" class="nav-link <?= activeClass('student', 'available-classes') ?>">
                    <i class="bi bi-plus-circle"></i>
                    <span>Enroll in Classes</span>
                </a>
            </li>

            <!-- Class Schedule -->
            <li class="nav-item">
                <a href="<?= url('student', ['action' => 'schedule']) ?>" class="nav-link <?= activeClass('student', 'schedule') ?>">
                    <i class="bi bi-calendar3"></i>
                    <span>Class Schedule</span>
                </a>
            </li>

            <!-- My Attendance -->
            <li class="nav-item">
                <a href="<?= url('student', ['action' => 'attendance']) ?>" class="nav-link <?= activeClass('student', 'attendance') ?>">
                    <i class="bi bi-clipboard-check"></i>
                    <span>My Attendance</span>
                </a>
            </li>

            <!-- Learning Materials -->
            <li class="nav-item">
                <a href="<?= url('student', ['action' => 'materials']) ?>" class="nav-link <?= activeClass('student', 'materials') ?>">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Learning Materials</span>
                </a>
            </li>

            <!-- Payments Section -->
            <li class="nav-header">Payments</li>

            <!-- Payment History -->
            <li class="nav-item">
                <a href="<?= url('student', ['action' => 'payments']) ?>" class="nav-link <?= activeClass('student', 'payments') ?>">
                    <i class="bi bi-credit-card"></i>
                    <span>Payment History</span>
                </a>
            </li>

            <!-- Account Section -->
            <li class="nav-header">Account</li>

            <!-- Profile -->
            <li class="nav-item">
                <a href="<?= url('student', ['action' => 'profile']) ?>" class="nav-link <?= activeClass('student', 'profile') ?>">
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