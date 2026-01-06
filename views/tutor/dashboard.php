<!-- Tutor Dashboard -->
<div class="row g-4 mb-4">
    <!-- Stats Cards -->
    <div class="col-sm-6 col-lg-4">
        <div class="stat-card bg-gradient-primary">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value"><?= $stats['total_classes'] ?></div>
                    <div class="stat-label">Assigned Classes</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-calendar3"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-4">
        <div class="stat-card bg-gradient-success">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value"><?= $stats['total_students'] ?></div>
                    <div class="stat-label">Total Students</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-4">
        <div class="stat-card bg-gradient-info">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value"><?= $stats['materials_uploaded'] ?></div>
                    <div class="stat-label">Materials Uploaded</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- My Classes -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-calendar3 me-2"></i>My Classes
                </h5>
                <a href="<?= url('tutor', ['action' => 'classes']) ?>" class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($classes)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Class</th>
                                <th>Subject</th>
                                <th>Schedule</th>
                                <th>Students</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($classes as $class): ?>
                            <tr>
                                <td><strong><?= e($class['name']) ?></strong></td>
                                <td><span class="badge bg-secondary"><?= e($class['subject_name']) ?></span></td>
                                <td>
                                    <?php if ($class['schedule_day']): ?>
                                    <?= e($class['schedule_day']) ?><br>
                                    <small class="text-muted"><?= $class['schedule_time'] ? date('h:i A', strtotime($class['schedule_time'])) : '' ?></small>
                                    <?php else: ?>
                                    <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge bg-info"><?= $class['student_count'] ?></span></td>
                                <td>
                                    <a href="<?= url('tutor', ['action' => 'attendance-mark', 'class_id' => $class['id']]) ?>" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-clipboard-check"></i> Attendance
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state py-4">
                    <i class="bi bi-calendar3"></i>
                    <p class="mb-0">No classes assigned yet</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-lightning me-2"></i>Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?= url('tutor', ['action' => 'attendance']) ?>" class="btn btn-outline-primary">
                        <i class="bi bi-clipboard-check me-2"></i>Mark Attendance
                    </a>
                    <a href="<?= url('tutor', ['action' => 'materials-upload']) ?>" class="btn btn-outline-success">
                        <i class="bi bi-cloud-upload me-2"></i>Upload Material
                    </a>
                    <a href="<?= url('tutor', ['action' => 'profile']) ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-person me-2"></i>Edit Profile
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Today's Schedule -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-clock me-2"></i>Today's Schedule
                </h5>
            </div>
            <div class="card-body">
                <?php 
                $today = date('l');
                $todayClasses = array_filter($classes, fn($c) => stripos($c['schedule_day'] ?? '', $today) !== false);
                ?>
                <?php if (!empty($todayClasses)): ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($todayClasses as $class): ?>
                    <li class="list-group-item px-0">
                        <strong><?= e($class['name']) ?></strong>
                        <br>
                        <small class="text-muted">
                            <i class="bi bi-clock me-1"></i>
                            <?= $class['schedule_time'] ? date('h:i A', strtotime($class['schedule_time'])) : 'Time not set' ?>
                        </small>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php else: ?>
                <p class="text-muted mb-0 text-center">No classes scheduled for today</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
