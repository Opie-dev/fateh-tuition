<!-- Student Enrolled Subjects -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <span class="text-muted">You are enrolled in <strong><?= count($classes) ?></strong> class<?= count($classes) !== 1 ? 'es' : '' ?></span>
    </div>
    <a href="<?= url('student', ['action' => 'available-classes']) ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Enroll in More Classes
    </a>
</div>

<div class="row g-4">
    <?php if (!empty($classes)): ?>
    <?php foreach ($classes as $class): ?>
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><?= e($class['name']) ?></h5>
                <span class="badge bg-light text-primary"><?= e($class['subject_name']) ?></span>
            </div>
            <div class="card-body">
                <p class="mb-2">
                    <i class="bi bi-person-badge me-2 text-muted"></i>
                    <strong>Tutor:</strong> <?= e($class['tutor_name'] ?: 'Not assigned') ?>
                </p>
                <p class="mb-2">
                    <i class="bi bi-calendar3 me-2 text-muted"></i>
                    <strong>Schedule:</strong> 
                    <?= e($class['schedule_day'] ?: 'Not set') ?>
                </p>
                <p class="mb-2">
                    <i class="bi bi-clock me-2 text-muted"></i>
                    <strong>Time:</strong> 
                    <?= $class['schedule_time'] ? date('h:i A', strtotime($class['schedule_time'])) : 'Not set' ?>
                </p>
                <p class="mb-0">
                    <i class="bi bi-cash me-2 text-muted"></i>
                    <strong>Monthly Fee:</strong> 
                    <?= formatMoney($class['monthly_fee']) ?>
                </p>
            </div>
            <div class="card-footer bg-light d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    <i class="bi bi-calendar-check me-1"></i>
                    Enrolled: <?= formatDate($class['enrolled_date']) ?>
                </small>
                <a href="<?= url('student', ['action' => 'unenroll', 'class_id' => $class['id']]) ?>" 
                   class="btn btn-sm btn-outline-danger"
                   data-confirm="Are you sure you want to unenroll from <?= e($class['name']) ?>?">
                    <i class="bi bi-x-circle"></i>
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php else: ?>
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="empty-state">
                    <i class="bi bi-book"></i>
                    <h5>No Enrolled Classes</h5>
                    <p>You haven't enrolled in any classes yet. Browse available classes to get started!</p>
                    <a href="<?= url('student', ['action' => 'available-classes']) ?>" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>Browse Available Classes
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
