<!-- Admin Dashboard -->
<div class="row g-4 mb-4">
    <!-- Stats Cards -->
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-gradient-primary">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value"><?= $stats['total_students'] ?></div>
                    <div class="stat-label">Total Students</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>
            </div>
            <a href="<?= url('admin', ['action' => 'students']) ?>" class="stretched-link"></a>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-gradient-success">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value"><?= $stats['total_tutors'] ?></div>
                    <div class="stat-label">Total Tutors</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-person-badge"></i>
                </div>
            </div>
            <a href="<?= url('admin', ['action' => 'tutors']) ?>" class="stretched-link"></a>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-gradient-info">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value"><?= $stats['total_classes'] ?></div>
                    <div class="stat-label">Active Classes</div>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-calendar3"></i>
                </div>
            </div>
            <a href="<?= url('admin', ['action' => 'classes']) ?>" class="stretched-link"></a>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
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
            <a href="<?= url('admin', ['action' => 'payments', 'status' => 'unpaid']) ?>" class="stretched-link"></a>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Payment Summary -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-credit-card me-2"></i>Payment Summary - <?= getMonthName(currentMonth()) ?>
                </h5>
                <a href="<?= url('admin', ['action' => 'payments']) ?>" class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>
            <div class="card-body">
                <div class="row text-center g-4">
                    <div class="col-md-4">
                        <div class="p-3 bg-success bg-opacity-10 rounded">
                            <h3 class="text-success mb-1"><?= formatMoney($paymentSummary['total_collected'] ?? 0) ?></h3>
                            <small class="text-muted">Total Collected</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-danger bg-opacity-10 rounded">
                            <h3 class="text-danger mb-1"><?= formatMoney($paymentSummary['total_pending'] ?? 0) ?></h3>
                            <small class="text-muted">Pending Amount</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-info bg-opacity-10 rounded">
                            <h3 class="text-info mb-1"><?= ($paymentSummary['paid_count'] ?? 0) ?></h3>
                            <small class="text-muted">Paid Students</small>
                        </div>
                    </div>
                </div>

                <?php if (!empty($recentPayments)): ?>
                    <hr>
                    <h6 class="mb-3">Recent Payments</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Receipt #</th>
                                    <th>Student</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentPayments as $payment): ?>
                                    <tr>
                                        <td><code><?= e($payment['receipt_no']) ?></code></td>
                                        <td><?= e($payment['student_name']) ?></td>
                                        <td><?= formatMoney($payment['amount']) ?></td>
                                        <td><?= statusBadge($payment['status']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-lightning me-2"></i>Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?= url('admin', ['action' => 'students-create']) ?>" class="btn btn-outline-primary">
                        <i class="bi bi-person-plus me-2"></i>Add New Student
                    </a>
                    <a href="<?= url('admin', ['action' => 'tutors-create']) ?>" class="btn btn-outline-success">
                        <i class="bi bi-person-badge me-2"></i>Add New Tutor
                    </a>
                    <a href="<?= url('admin', ['action' => 'classes-create']) ?>" class="btn btn-outline-info">
                        <i class="bi bi-calendar-plus me-2"></i>Add New Class
                    </a>
                    <a href="<?= url('admin', ['action' => 'payments-record']) ?>" class="btn btn-outline-warning">
                        <i class="bi bi-credit-card me-2"></i>Record Payment
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <!-- Recent Students -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-people me-2"></i>Recent Students
                </h5>
                <a href="<?= url('admin', ['action' => 'students']) ?>" class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($recentStudents)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Registered</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentStudents as $student): ?>
                                    <tr>
                                        <td>
                                            <a href="<?= url('admin', ['action' => 'students-edit', 'id' => $student['id']]) ?>">
                                                <?= e($student['name']) ?>
                                            </a>
                                        </td>
                                        <td><?= e($student['email']) ?></td>
                                        <td><small class="text-muted"><?= formatDate($student['created_at']) ?></small></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state py-4">
                        <i class="bi bi-people"></i>
                        <p class="mb-0">No students registered yet</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Attendance -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-clipboard-check me-2"></i>Recent Attendance
                </h5>
                <a href="<?= url('admin', ['action' => 'attendance']) ?>" class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($recentAttendance)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Class</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentAttendance as $record): ?>
                                    <tr>
                                        <td><?= e($record['student_name']) ?></td>
                                        <td><?= e($record['class_name']) ?></td>
                                        <td><small><?= formatDate($record['date']) ?></small></td>
                                        <td><?= statusBadge($record['status']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state py-4">
                        <i class="bi bi-clipboard-check"></i>
                        <p class="mb-0">No attendance records yet</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>