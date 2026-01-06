<!-- Classes List -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-calendar3 me-2"></i>All Classes
        </h5>
        <a href="<?= url('admin', ['action' => 'classes-create']) ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Add New Class
        </a>
    </div>
    <div class="card-body">
        <?php if (!empty($classes)): ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Class Name</th>
                        <th>Subject</th>
                        <th>Tutor</th>
                        <th>Schedule</th>
                        <th>Fee</th>
                        <th>Students</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($classes as $index => $class): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                            <strong><?= e($class['name']) ?></strong>
                            <?php if ($class['room']): ?>
                            <br><small class="text-muted">Room: <?= e($class['room']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge bg-secondary"><?= e($class['subject_name']) ?></span>
                        </td>
                        <td>
                            <?php if ($class['tutor_name']): ?>
                                <i class="bi bi-person-badge text-success me-1"></i>
                                <?= e($class['tutor_name']) ?>
                            <?php else: ?>
                                <span class="text-muted">Not assigned</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($class['schedule_day']): ?>
                                <?= e($class['schedule_day']) ?><br>
                                <small class="text-muted">
                                    <?= $class['schedule_time'] ? date('h:i A', strtotime($class['schedule_time'])) : '' ?>
                                </small>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td><?= formatMoney($class['monthly_fee']) ?></td>
                        <td>
                            <span class="badge bg-info"><?= $class['student_count'] ?></span>
                        </td>
                        <td><?= statusBadge($class['status']) ?></td>
                        <td class="text-end">
                            <a href="<?= url('admin', ['action' => 'classes-edit', 'id' => $class['id']]) ?>" 
                               class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php if ($class['student_count'] == 0): ?>
                            <a href="<?= url('admin', ['action' => 'classes-delete', 'id' => $class['id']]) ?>" 
                               class="btn btn-sm btn-outline-danger" 
                               data-confirm="Are you sure you want to delete this class?"
                               title="Delete">
                                <i class="bi bi-trash"></i>
                            </a>
                            <?php else: ?>
                            <button class="btn btn-sm btn-outline-secondary" disabled title="Cannot delete: has students">
                                <i class="bi bi-trash"></i>
                            </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-calendar3"></i>
            <h5>No Classes Found</h5>
            <p>Get started by adding your first class.</p>
            <a href="<?= url('admin', ['action' => 'classes-create']) ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Add New Class
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>
