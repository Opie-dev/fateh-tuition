<!-- Student Dashboard -->
<div class="row g-4 mb-4">
    <!-- Stats Cards -->
    <div class="col-sm-6 col-lg-4">
        <div class="stat-card bg-gradient-primary">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value"><?= $stats['enrolled_classes'] ?></div>
                    <div class="stat-label">Enrolled Classes</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-book"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-4">
        <div class="stat-card bg-gradient-success">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value"><?= $stats['attendance_rate'] ?>%</div>
                    <div class="stat-label">Attendance Rate</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-clipboard-check"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-4">
        <div class="stat-card bg-gradient-warning">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value"><?= $stats['unpaid_fees'] ?></div>
                    <div class="stat-label">Unpaid Fees</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Unpaid Fees Alert -->
<?php if (!empty($unpaidPayments)): ?>
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-triangle me-2"></i>
    <strong>Payment Reminder:</strong> You have <?= count($unpaidPayments) ?> unpaid fee(s). Please make payment at the counter.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row g-4">
    <!-- My Classes -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-book me-2"></i>My Classes
                </h5>
                <a href="<?= url('student', ['action' => 'subjects']) ?>" class="btn btn-sm btn-outline-primary">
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
                                <th>Tutor</th>
                                <th>Schedule</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($classes as $class): ?>
                            <tr>
                                <td><strong><?= e($class['name']) ?></strong></td>
                                <td><span class="badge bg-secondary"><?= e($class['subject_name']) ?></span></td>
                                <td><?= e($class['tutor_name'] ?: 'Not assigned') ?></td>
                                <td>
                                    <?php if ($class['schedule_day']): ?>
                                    <?= e($class['schedule_day']) ?><br>
                                    <small class="text-muted"><?= $class['schedule_time'] ? date('h:i A', strtotime($class['schedule_time'])) : '' ?></small>
                                    <?php else: ?>
                                    <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state py-4">
                    <i class="bi bi-book"></i>
                    <p class="mb-0">You are not enrolled in any classes yet</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions & Info -->
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-lightning me-2"></i>Quick Links
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?= url('student', ['action' => 'schedule']) ?>" class="btn btn-outline-primary">
                        <i class="bi bi-calendar3 me-2"></i>View Schedule
                    </a>
                    <a href="<?= url('student', ['action' => 'attendance']) ?>" class="btn btn-outline-success">
                        <i class="bi bi-clipboard-check me-2"></i>My Attendance
                    </a>
                    <a href="<?= url('student', ['action' => 'materials']) ?>" class="btn btn-outline-info">
                        <i class="bi bi-file-earmark-text me-2"></i>Learning Materials
                    </a>
                    <a href="<?= url('student', ['action' => 'payments']) ?>" class="btn btn-outline-warning">
                        <i class="bi bi-credit-card me-2"></i>Payment History
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Attendance Summary -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-graph-up me-2"></i>Attendance Summary
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="display-4 text-<?= $stats['attendance_rate'] >= 80 ? 'success' : ($stats['attendance_rate'] >= 60 ? 'warning' : 'danger') ?>">
                        <?= $stats['attendance_rate'] ?>%
                    </div>
                    <p class="text-muted mb-0">Overall Attendance Rate</p>
                </div>
                <hr>
                <div class="row text-center">
                    <div class="col-4">
                        <h5 class="text-success mb-0"><?= $attendanceSummary['present'] ?? 0 ?></h5>
                        <small class="text-muted">Present</small>
                    </div>
                    <div class="col-4">
                        <h5 class="text-warning mb-0"><?= $attendanceSummary['late'] ?? 0 ?></h5>
                        <small class="text-muted">Late</small>
                    </div>
                    <div class="col-4">
                        <h5 class="text-danger mb-0"><?= $attendanceSummary['absent'] ?? 0 ?></h5>
                        <small class="text-muted">Absent</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
