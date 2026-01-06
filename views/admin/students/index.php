<!-- Students List -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-people me-2"></i>All Students
        </h5>
        <a href="<?= url('admin', ['action' => 'students-create']) ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Add New Student
        </a>
    </div>
    <div class="card-body">
        <?php if (!empty($students)): ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Registered</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $index => $student): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-info text-white me-2" style="width: 36px; height: 36px; font-size: 0.875rem;">
                                    <?= strtoupper(substr($student['name'], 0, 1)) ?>
                                </div>
                                <div>
                                    <strong><?= e($student['name']) ?></strong>
                                </div>
                            </div>
                        </td>
                        <td><?= e($student['email']) ?></td>
                        <td><?= e($student['phone'] ?: '-') ?></td>
                        <td><?= statusBadge($student['status']) ?></td>
                        <td><?= formatDate($student['created_at']) ?></td>
                        <td class="text-end">
                            <a href="<?= url('admin', ['action' => 'students-edit', 'id' => $student['id']]) ?>" 
                               class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="<?= url('admin', ['action' => 'students-delete', 'id' => $student['id']]) ?>" 
                               class="btn btn-sm btn-outline-danger" 
                               data-confirm="Are you sure you want to delete this student?"
                               title="Delete">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-people"></i>
            <h5>No Students Found</h5>
            <p>Get started by adding your first student.</p>
            <a href="<?= url('admin', ['action' => 'students-create']) ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Add New Student
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>
