<!-- Tutor Classes List -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">
        <i class="bi bi-calendar3 me-2"></i>My Classes
    </h4>
    <a href="<?= url('tutor', ['action' => 'classes-create']) ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Create Class
    </a>
</div>

<div class="row g-4">
    <?php if (!empty($classes)): ?>
    <?php foreach ($classes as $class): ?>
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><?= e($class['name']) ?></h5>
            </div>
            <div class="card-body">
                <p class="mb-2">
                    <i class="bi bi-book me-2 text-muted"></i>
                    <strong>Subject:</strong> <?= e($class['subject_name']) ?>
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
                    <i class="bi bi-people me-2 text-muted"></i>
                    <strong>Students:</strong> 
                    <span class="badge bg-info"><?= $class['student_count'] ?></span>
                </p>
            </div>
            <div class="card-footer bg-light">
                <div class="d-flex gap-2">
                    <a href="<?= url('tutor', ['action' => 'attendance-mark', 'class_id' => $class['id']]) ?>" 
                       class="btn btn-sm btn-primary flex-fill">
                        <i class="bi bi-clipboard-check me-1"></i>Attendance
                    </a>
                    <a href="<?= url('tutor', ['action' => 'materials', 'class_id' => $class['id']]) ?>" 
                       class="btn btn-sm btn-outline-secondary flex-fill">
                        <i class="bi bi-file-earmark me-1"></i>Materials
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php else: ?>
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="empty-state">
                    <i class="bi bi-calendar3"></i>
                    <h5>No Classes Yet</h5>
                    <p>You don't have any classes yet. Create your first class to get started!</p>
                    <a href="<?= url('tutor', ['action' => 'classes-create']) ?>" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>Create Class
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
