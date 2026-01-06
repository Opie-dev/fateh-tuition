<!-- Admin Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="<?= url('admin') ?>" class="sidebar-brand">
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
                <a href="<?= url('admin') ?>" class="nav-link <?= activeClass('admin', 'dashboard') ?> <?= activeClass('admin', 'index') ?>">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Management Section -->
            <li class="nav-header">Management</li>

            <!-- Tutors -->
            <li class="nav-item">
                <a href="<?= url('admin', ['action' => 'tutors']) ?>" class="nav-link <?= activeClass('admin', 'tutors') ?>">
                    <i class="bi bi-person-badge"></i>
                    <span>Tutors</span>
                </a>
            </li>

            <!-- Students -->
            <li class="nav-item">
                <a href="<?= url('admin', ['action' => 'students']) ?>" class="nav-link <?= activeClass('admin', 'students') ?>">
                    <i class="bi bi-people"></i>
                    <span>Students</span>
                </a>
            </li>

            <!-- Subjects -->
            <li class="nav-item">
                <a href="<?= url('admin', ['action' => 'subjects']) ?>" class="nav-link <?= activeClass('admin', 'subjects') ?>">
                    <i class="bi bi-book"></i>
                    <span>Subjects</span>
                </a>
            </li>

            <!-- Classes -->
            <li class="nav-item">
                <a href="<?= url('admin', ['action' => 'classes']) ?>" class="nav-link <?= activeClass('admin', 'classes') ?>">
                    <i class="bi bi-calendar3"></i>
                    <span>Classes</span>
                </a>
            </li>

            <!-- Records Section -->
            <li class="nav-header">Records</li>

            <!-- Attendance -->
            <li class="nav-item">
                <a href="<?= url('admin', ['action' => 'attendance']) ?>" class="nav-link <?= activeClass('admin', 'attendance') ?>">
                    <i class="bi bi-clipboard-check"></i>
                    <span>Attendance</span>
                </a>
            </li>

            <!-- Payments -->
            <li class="nav-item">
                <a href="<?= url('admin', ['action' => 'payments']) ?>" class="nav-link <?= activeClass('admin', 'payments') ?>">
                    <i class="bi bi-credit-card"></i>
                    <span>Payments</span>
                </a>
            </li>

            <!-- Reports Section -->
            <li class="nav-header">Reports</li>

            <!-- Reports -->
            <li class="nav-item">
                <a href="#reportsSubmenu" class="nav-link has-submenu" data-bs-toggle="collapse">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Reports</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <ul class="collapse submenu" id="reportsSubmenu">
                    <li>
                        <a href="<?= url('admin', ['action' => 'report-attendance']) ?>" class="nav-link">
                            Attendance Report
                        </a>
                    </li>
                    <li>
                        <a href="<?= url('admin', ['action' => 'report-payments']) ?>" class="nav-link">
                            Payment Report
                        </a>
                    </li>
                    <li>
                        <a href="<?= url('admin', ['action' => 'report-students']) ?>" class="nav-link">
                            Student List
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>

    <div class="sidebar-footer">
        <a href="<?= url('logout') ?>" class="btn btn-outline-light btn-sm w-100">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </a>
    </div>
</aside>