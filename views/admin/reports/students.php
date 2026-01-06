<!-- Student List Report -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-people me-2"></i>Student List Report
        </h5>
        <div class="btn-group">
            <a href="<?= url('admin', ['action' => 'export-students', 'class_id' => $selectedClass, 'status' => $selectedStatus]) ?>"
                class="btn btn-outline-success btn-sm">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export CSV
            </a>
            <button class="btn btn-outline-secondary btn-sm btn-print">
                <i class="bi bi-printer me-1"></i>Print
            </button>
        </div>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <form method="GET" class="row g-3 mb-4">
            <input type="hidden" name="page" value="admin">
            <input type="hidden" name="action" value="report-students">

            <div class="col-md-4">
                <label for="class_id" class="form-label">Filter by Class</label>
                <select class="form-select" id="class_id" name="class_id">
                    <option value="">-- All Students --</option>
                    <?php foreach ($classes as $class): ?>
                        <option value="<?= $class['id'] ?>" <?= $selectedClass == $class['id'] ? 'selected' : '' ?>>
                            <?= e($class['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <?php if (!$selectedClass): ?>
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="active" <?= $selectedStatus === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= $selectedStatus === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
            <?php endif; ?>

            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter me-1"></i>Generate
                </button>
            </div>
        </form>

        <?php if (!empty($data)): ?>
            <div class="mb-3">
                <span class="badge bg-primary fs-6">Total: <?= count($data) ?> students</span>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <?php if ($selectedClass): ?>
                                <th>Enrolled Date</th>
                            <?php else: ?>
                                <th>Status</th>
                                <th>Registered</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data as $index => $student): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= e($student['name']) ?></td>
                                <td><?= e($student['email']) ?></td>
                                <td><?= e($student['phone'] ?: '-') ?></td>
                                <?php if ($selectedClass): ?>
                                    <td><?= formatDate($student['enrolled_date'] ?? '') ?></td>
                                <?php else: ?>
                                    <td><?= statusBadge($student['status']) ?></td>
                                    <td><?= formatDate($student['created_at']) ?></td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-people"></i>
                <h5>No Students Found</h5>
                <p>No students found matching your criteria.</p>
            </div>
        <?php endif; ?>
    </div>
</div>