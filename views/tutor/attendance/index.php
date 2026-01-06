<!-- Tutor Attendance - Select Class -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-clipboard-check me-2"></i>Select Class to Mark Attendance
        </h5>
    </div>
    <div class="card-body">
        <?php if (!empty($classes)): ?>
            <div class="row g-4">
                <?php foreach ($classes as $class): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card border h-100">
                            <div class="card-body">
                                <h5 class="card-title"><?= e($class['name']) ?></h5>
                                <p class="card-text text-muted">
                                    <i class="bi bi-book me-1"></i><?= e($class['subject_name']) ?><br>
                                    <i class="bi bi-people me-1"></i><?= $class['student_count'] ?> students
                                </p>
                            </div>
                            <div class="card-footer bg-light">
                                <form method="GET" action="<?= url('tutor', ['action' => 'attendance-mark']) ?>" class="d-flex gap-2">
                                    <input type="hidden" name="page" value="tutor">
                                    <input type="hidden" name="action" value="attendance-mark">
                                    <input type="hidden" name="class_id" value="<?= $class['id'] ?>">
                                    <input type="date" class="form-control form-control-sm" name="date"
                                        value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="bi bi-arrow-right"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-calendar3"></i>
                <h5>No Classes Assigned</h5>
                <p>You haven't been assigned to any classes yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>