<!-- Attendance Report -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-clipboard-data me-2"></i>Attendance Report
        </h5>
        <button class="btn btn-outline-secondary btn-sm btn-print">
            <i class="bi bi-printer me-1"></i>Print
        </button>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <form method="GET" class="row g-3 mb-4">
            <input type="hidden" name="page" value="admin">
            <input type="hidden" name="action" value="report-attendance">
            
            <div class="col-md-4">
                <label for="class_id" class="form-label">Select Class</label>
                <select class="form-select" id="class_id" name="class_id">
                    <option value="">-- All Classes --</option>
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
                       value="<?= e($selectedMonth) ?>">
            </div>
            
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter me-1"></i>Generate
                </button>
            </div>
        </form>
        
        <?php if (!empty($data)): ?>
        <!-- Summary -->
        <?php
        $totalRecords = count($data);
        $presentCount = count(array_filter($data, fn($r) => $r['status'] === 'present'));
        $absentCount = count(array_filter($data, fn($r) => $r['status'] === 'absent'));
        $lateCount = count(array_filter($data, fn($r) => $r['status'] === 'late'));
        $attendanceRate = $totalRecords > 0 ? round((($presentCount + $lateCount) / $totalRecords) * 100, 1) : 0;
        ?>
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="border rounded p-3 text-center">
                    <h4 class="mb-0"><?= $totalRecords ?></h4>
                    <small class="text-muted">Total Records</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="border rounded p-3 text-center bg-success bg-opacity-10">
                    <h4 class="mb-0 text-success"><?= $presentCount ?></h4>
                    <small class="text-muted">Present</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="border rounded p-3 text-center bg-danger bg-opacity-10">
                    <h4 class="mb-0 text-danger"><?= $absentCount ?></h4>
                    <small class="text-muted">Absent</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="border rounded p-3 text-center bg-info bg-opacity-10">
                    <h4 class="mb-0 text-info"><?= $attendanceRate ?>%</h4>
                    <small class="text-muted">Attendance Rate</small>
                </div>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Student</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data as $index => $record): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= e($record['student_name']) ?></td>
                        <td><?= formatDate($record['date']) ?></td>
                        <td><?= statusBadge($record['status']) ?></td>
                        <td><?= e($record['remarks'] ?: '-') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-clipboard-data"></i>
            <h5>No Data Available</h5>
            <p>Select a class and month to generate the attendance report.</p>
        </div>
        <?php endif; ?>
    </div>
</div>
