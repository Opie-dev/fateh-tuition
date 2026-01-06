<!-- Attendance Records -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-clipboard-check me-2"></i>Attendance Records
        </h5>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <form method="GET" class="row g-3 mb-4">
            <input type="hidden" name="page" value="admin">
            <input type="hidden" name="action" value="attendance">
            
            <div class="col-md-4">
                <label for="class_id" class="form-label">Select Class</label>
                <select class="form-select" id="class_id" name="class_id" onchange="this.form.submit()">
                    <option value="">-- Select Class --</option>
                    <?php foreach ($classes as $class): ?>
                    <option value="<?= $class['id'] ?>" <?= $selectedClass == $class['id'] ? 'selected' : '' ?>>
                        <?= e($class['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="col-md-3">
                <label for="month" class="form-label">Month</label>
                <input type="month" class="form-control" id="month" name="month" 
                       value="<?= e($selectedMonth) ?>" onchange="this.form.submit()">
            </div>
            
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter me-1"></i>Filter
                </button>
            </div>
        </form>
        
        <?php if ($selectedClass && !empty($attendance)): ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Remarks</th>
                        <th>Marked At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($attendance as $index => $record): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= e($record['student_name']) ?></td>
                        <td><?= formatDate($record['date']) ?></td>
                        <td><?= statusBadge($record['status']) ?></td>
                        <td><?= e($record['remarks'] ?: '-') ?></td>
                        <td><small class="text-muted"><?= formatDateTime($record['created_at']) ?></small></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php elseif ($selectedClass): ?>
        <div class="empty-state">
            <i class="bi bi-clipboard-check"></i>
            <h5>No Attendance Records</h5>
            <p>No attendance records found for the selected class and month.</p>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-funnel"></i>
            <h5>Select a Class</h5>
            <p>Please select a class to view attendance records.</p>
        </div>
        <?php endif; ?>
    </div>
</div>
