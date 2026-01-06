<!-- Tutors List -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-person-badge me-2"></i>All Tutors
        </h5>
        <a href="<?= url('admin', ['action' => 'tutors-create']) ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Add New Tutor
        </a>
    </div>
    <div class="card-body">
        <?php if (!empty($tutors)): ?>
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
                    <?php foreach ($tutors as $index => $tutor): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-circle bg-success text-white me-2" style="width: 36px; height: 36px; font-size: 0.875rem;">
                                    <?= strtoupper(substr($tutor['name'], 0, 1)) ?>
                                </div>
                                <div>
                                    <strong><?= e($tutor['name']) ?></strong>
                                </div>
                            </div>
                        </td>
                        <td><?= e($tutor['email']) ?></td>
                        <td><?= e($tutor['phone'] ?: '-') ?></td>
                        <td><?= statusBadge($tutor['status']) ?></td>
                        <td><?= formatDate($tutor['created_at']) ?></td>
                        <td class="text-end">
                            <a href="<?= url('admin', ['action' => 'tutors-edit', 'id' => $tutor['id']]) ?>" 
                               class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="<?= url('admin', ['action' => 'tutors-delete', 'id' => $tutor['id']]) ?>" 
                               class="btn btn-sm btn-outline-danger" 
                               data-confirm="Are you sure you want to delete this tutor?"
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
            <i class="bi bi-person-badge"></i>
            <h5>No Tutors Found</h5>
            <p>Get started by adding your first tutor.</p>
            <a href="<?= url('admin', ['action' => 'tutors-create']) ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Add New Tutor
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>
