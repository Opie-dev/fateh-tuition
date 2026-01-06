<!-- Top Navigation Bar -->
<nav class="navbar navbar-light bg-white border-bottom sticky-top py-2">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <!-- Left: Sidebar Toggle -->
        <div class="d-flex align-items-center">
            <button class="btn btn-link text-dark p-0 d-lg-none" id="sidebarToggle" style="line-height: 1;">
                <i class="bi bi-list fs-4"></i>
            </button>
        </div>

        <!-- Right: Notifications & User (always horizontal) -->
        <div class="d-flex align-items-center flex-nowrap">
            <!-- Notifications Dropdown -->
            <?php 
            // TODO: Replace with actual notification count from database
            $notificationCount = 0; 
            ?>
            <div class="dropdown">
                <a class="nav-link position-relative p-2" href="#" id="notificationsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell fs-5 text-secondary"></i>
                    <?php if ($notificationCount > 0): ?>
                    <span class="position-absolute badge rounded-pill bg-danger" style="font-size: 0.6rem; top: 2px; right: 2px; min-width: 16px; height: 16px; line-height: 10px;">
                        <?= $notificationCount > 9 ? '9+' : $notificationCount ?>
                    </span>
                    <?php endif; ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="notificationsDropdown" style="min-width: 280px;">
                    <li>
                        <h6 class="dropdown-header">Notifications</h6>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <?php if ($notificationCount > 0): ?>
                    <!-- TODO: Loop through actual notifications here -->
                    <li>
                        <a class="dropdown-item py-2" href="#">
                            <small class="text-muted">You have new notifications</small>
                        </a>
                    </li>
                    <?php else: ?>
                    <li class="text-center py-3">
                        <i class="bi bi-bell-slash text-muted d-block mb-2" style="font-size: 1.5rem;"></i>
                        <small class="text-muted">No new notifications</small>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- User Dropdown -->
            <div class="dropdown ms-2">
                <a class="nav-link dropdown-toggle d-flex align-items-center p-1" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="avatar-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 14px; border-radius: 50%;">
                        <?= strtoupper(substr(Auth::name(), 0, 1)) ?>
                    </div>
                    <span class="d-none d-sm-inline ms-2 text-dark" style="max-width: 120px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= e(Auth::name()) ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                    <li>
                        <div class="dropdown-header">
                            <strong><?= e(Auth::name()) ?></strong>
                            <br>
                            <small class="text-muted"><?= e(Auth::email()) ?></small>
                            <br>
                            <?= roleBadge(Auth::role()) ?>
                        </div>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <a class="dropdown-item" href="<?= url(Auth::role(), ['action' => 'profile']) ?>">
                            <i class="bi bi-person me-2"></i> My Profile
                        </a>
                    </li>
                    <?php if (Auth::isAdmin()): ?>
                        <li>
                            <a class="dropdown-item" href="<?= url('admin', ['action' => 'settings']) ?>">
                                <i class="bi bi-gear me-2"></i> Settings
                            </a>
                        </li>
                    <?php endif; ?>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <a class="dropdown-item text-danger" href="<?= url('logout') ?>">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>
