<!-- Student Attendance -->
<div class="row g-4 mb-4">
    <!-- Summary Cards -->
    <div class="col-md-3">
        <div class="card bg-primary bg-opacity-10 border-0 text-center">
            <div class="card-body">
                <h3 class="text-primary mb-0"><?= $summary['total'] ?? 0 ?></h3>
                <small class="text-muted">Total Classes</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success bg-opacity-10 border-0 text-center">
            <div class="card-body">
                <h3 class="text-success mb-0"><?= $summary['present'] ?? 0 ?></h3>
                <small class="text-muted">Present</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning bg-opacity-10 border-0 text-center">
            <div class="card-body">
                <h3 class="text-warning mb-0"><?= $summary['late'] ?? 0 ?></h3>
                <small class="text-muted">Late</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger bg-opacity-10 border-0 text-center">
            <div class="card-body">
                <h3 class="text-danger mb-0"><?= $summary['absent'] ?? 0 ?></h3>
                <small class="text-muted">Absent</small>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-clipboard-check me-2"></i>Attendance History
        </h5>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <form method="GET" class="row g-3 mb-4">
            <input type="hidden" name="page" value="student">
            <input type="hidden" name="action" value="attendance">
            
            <div class="col-md-4">
                <label for="class_id" class="form-label">Filter by Class</label>
                <select class="form-select" id="class_id" name="class_id">
                    <option value="">All Classes</option>
                    <?php foreach ($classes as $class): ?>
                    <option value="<?= $class['id'] ?>" <?= $selectedClass == $class['id'] ? 'selected' : '' ?>>
                        <?= e($class['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="col-md-3">
                <label for="month" class="form-label">Filter by Month</label>
                <input type="month" class="form-control" id="month" name="month" 
                       value="<?= e($selectedMonth) ?>">
            </div>
            
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter me-1"></i>Filter
                </button>
            </div>
        </form>
        
        <?php if (!empty($attendance)): ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Class</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($attendance as $record): ?>
                    <tr>
                        <td><?= formatDate($record['date']) ?></td>
                        <td><?= e($record['class_name']) ?></td>
                        <td><span class="badge bg-secondary"><?= e($record['subject_name']) ?></span></td>
                        <td><?= statusBadge($record['status']) ?></td>
                        <td><?= e($record['remarks'] ?: '-') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-clipboard-check"></i>
            <h5>No Attendance Records</h5>
            <p>No attendance records found for the selected criteria.</p>
        </div>
        <?php endif; ?>
    </div>
</div>
