<!-- Mark Attendance Form -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0"><?= e($class['name']) ?></h5>
            <small class="text-muted"><?= e($class['subject_name']) ?> | <?= formatDate($date) ?></small>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-success" id="markAllPresent">
                <i class="bi bi-check-all me-1"></i>All Present
            </button>
            <button type="button" class="btn btn-sm btn-danger" id="markAllAbsent">
                <i class="bi bi-x-circle me-1"></i>All Absent
            </button>
        </div>
    </div>
    <div class="card-body">
        <?php if (!empty($students)): ?>
            <form action="<?= url('tutor', ['action' => 'attendance-store']) ?>" method="POST">
                <?= csrfField() ?>
                <input type="hidden" name="class_id" value="<?= $class['id'] ?>">
                <input type="hidden" name="date" value="<?= e($date) ?>">

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student Name</th>
                                <th>Status</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $index => $student):
                                $existing = $attendanceMap[$student['id']] ?? null;
                                $currentStatus = $existing['status'] ?? 'present';
                                $currentRemarks = $existing['remarks'] ?? '';
                            ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td>
                                        <strong><?= e($student['name']) ?></strong>
                                        <br>
                                        <small class="text-muted"><?= e($student['email']) ?></small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <input type="radio" class="btn-check"
                                                name="attendance[<?= $student['id'] ?>]"
                                                id="present_<?= $student['id'] ?>"
                                                value="present"
                                                <?= $currentStatus === 'present' ? 'checked' : '' ?>>
                                            <label class="btn btn-outline-success btn-sm" for="present_<?= $student['id'] ?>">
                                                Present
                                            </label>

                                            <input type="radio" class="btn-check"
                                                name="attendance[<?= $student['id'] ?>]"
                                                id="late_<?= $student['id'] ?>"
                                                value="late"
                                                <?= $currentStatus === 'late' ? 'checked' : '' ?>>
                                            <label class="btn btn-outline-warning btn-sm" for="late_<?= $student['id'] ?>">
                                                Late
                                            </label>

                                            <input type="radio" class="btn-check"
                                                name="attendance[<?= $student['id'] ?>]"
                                                id="absent_<?= $student['id'] ?>"
                                                value="absent"
                                                <?= $currentStatus === 'absent' ? 'checked' : '' ?>>
                                            <label class="btn btn-outline-danger btn-sm" for="absent_<?= $student['id'] ?>">
                                                Absent
                                            </label>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm"
                                            name="remarks[<?= $student['id'] ?>]"
                                            value="<?= e($currentRemarks) ?>"
                                            placeholder="Optional remarks">
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <a href="<?= url('tutor', ['action' => 'attendance']) ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>Back
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Save Attendance
                    </button>
                </div>
            </form>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-people"></i>
                <h5>No Students Enrolled</h5>
                <p>There are no students enrolled in this class yet.</p>
                <a href="<?= url('tutor', ['action' => 'attendance']) ?>" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>