<!-- Subjects List -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-book me-2"></i>All Subjects
        </h5>
        <a href="<?= url('admin', ['action' => 'subjects-create']) ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Add New Subject
        </a>
    </div>
    <div class="card-body">
        <?php if (!empty($subjects)): ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Subject Name</th>
                        <th>Description</th>
                        <th>Classes</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subjects as $index => $subject): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                            <strong><?= e($subject['name']) ?></strong>
                        </td>
                        <td><?= e(truncate($subject['description'] ?? '', 50)) ?></td>
                        <td>
                            <span class="badge bg-info"><?= $subject['class_count'] ?> classes</span>
                        </td>
                        <td><?= statusBadge($subject['status']) ?></td>
                        <td class="text-end">
                            <a href="<?= url('admin', ['action' => 'subjects-edit', 'id' => $subject['id']]) ?>" 
                               class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php if ($subject['class_count'] == 0): ?>
                            <a href="<?= url('admin', ['action' => 'subjects-delete', 'id' => $subject['id']]) ?>" 
                               class="btn btn-sm btn-outline-danger" 
                               data-confirm="Are you sure you want to delete this subject?"
                               title="Delete">
                                <i class="bi bi-trash"></i>
                            </a>
                            <?php else: ?>
                            <button class="btn btn-sm btn-outline-secondary" disabled title="Cannot delete: has classes">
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
            <i class="bi bi-book"></i>
            <h5>No Subjects Found</h5>
            <p>Get started by adding your first subject.</p>
            <a href="<?= url('admin', ['action' => 'subjects-create']) ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Add New Subject
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>
