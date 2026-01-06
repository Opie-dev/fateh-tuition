<!-- Edit Class Form -->
<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-pencil me-2"></i>Edit Class
                </h5>
            </div>
            <div class="card-body">
                <form action="<?= url('admin', ['action' => 'classes-update']) ?>" method="POST" class="needs-validation" novalidate>
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= $class['id'] ?>">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Class Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?= e($class['name']) ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="subject_id" class="form-label">Subject <span class="text-danger">*</span></label>
                            <select class="form-select" id="subject_id" name="subject_id" required>
                                <?php foreach ($subjects as $subject): ?>
                                <option value="<?= $subject['id'] ?>" <?= $class['subject_id'] == $subject['id'] ? 'selected' : '' ?>>
                                    <?= e($subject['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="tutor_id" class="form-label">Assign Tutor</label>
                            <select class="form-select" id="tutor_id" name="tutor_id">
                                <option value="">No Tutor Assigned</option>
                                <?php foreach ($tutors as $tutor): ?>
                                <option value="<?= $tutor['id'] ?>" <?= ($assignedTutor && $assignedTutor['tutor_id'] == $tutor['id']) ? 'selected' : '' ?>>
                                    <?= e($tutor['name']) ?> (<?= e($tutor['email']) ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="monthly_fee" class="form-label">Monthly Fee (RM) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="monthly_fee" name="monthly_fee" 
                                   value="<?= $class['monthly_fee'] ?>" step="0.01" min="0" required>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Schedule Day(s)</label>
                            <?php 
                            $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                            $selectedDays = array_map('trim', explode(',', $class['schedule_day'] ?? ''));
                            ?>
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach ($days as $day): ?>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input schedule-day-check" type="checkbox" 
                                           id="day_<?= strtolower($day) ?>" value="<?= $day ?>"
                                           <?= in_array($day, $selectedDays) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="day_<?= strtolower($day) ?>">
                                        <?= substr($day, 0, 3) ?>
                                    </label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <input type="hidden" name="schedule_day" id="schedule_day" value="<?= e($class['schedule_day']) ?>">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="schedule_time" class="form-label">Start Time</label>
                            <input type="time" class="form-control" id="schedule_time" name="schedule_time"
                                   value="<?= $class['schedule_time'] ?>">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="schedule_end_time" class="form-label">End Time</label>
                            <input type="time" class="form-control" id="schedule_end_time" name="schedule_end_time"
                                   value="<?= $class['schedule_end_time'] ?>">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="room" class="form-label">Room</label>
                            <input type="text" class="form-control" id="room" name="room"
                                   value="<?= e($class['room']) ?>">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="max_students" class="form-label">Max Students</label>
                            <input type="number" class="form-control" id="max_students" name="max_students" 
                                   value="<?= $class['max_students'] ?>" min="1">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="active" <?= $class['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= $class['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                        
                        <div class="col-12">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="2"><?= e($class['description']) ?></textarea>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= url('admin', ['action' => 'classes']) ?>" class="btn btn-secondary">
                            <i class="bi bi-x-lg me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Update Class
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Enrolled Students -->
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-people me-2"></i>Enrolled Students
                </h5>
                <span class="badge bg-info"><?= count($enrolledStudents) ?></span>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($enrolledStudents)): ?>
                <ul class="list-group list-group-flush" style="max-height: 300px; overflow-y: auto;">
                    <?php foreach ($enrolledStudents as $student): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?= e($student['name']) ?></strong>
                            <br>
                            <small class="text-muted"><?= e($student['email']) ?></small>
                        </div>
                        <a href="<?= url('admin', ['action' => 'classes-unenroll', 'class_id' => $class['id'], 'student_id' => $student['id']]) ?>" 
                           class="btn btn-sm btn-outline-danger" 
                           data-confirm="Remove this student from the class?"
                           title="Remove">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php else: ?>
                <div class="p-3 text-center text-muted">
                    <i class="bi bi-people d-block mb-2" style="font-size: 2rem;"></i>
                    <small>No students enrolled</small>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Enroll Student -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-person-plus me-2"></i>Enroll Student
                </h5>
            </div>
            <div class="card-body">
                <form action="<?= url('admin', ['action' => 'classes-enroll']) ?>" method="POST">
                    <?= csrfField() ?>
                    <input type="hidden" name="class_id" value="<?= $class['id'] ?>">
                    
                    <div class="mb-3">
                        <select class="form-select" name="student_id" required>
                            <option value="">Select Student</option>
                            <?php 
                            $enrolledIds = array_column($enrolledStudents, 'id');
                            foreach ($availableStudents as $student): 
                                if (!in_array($student['id'], $enrolledIds)):
                            ?>
                            <option value="<?= $student['id'] ?>"><?= e($student['name']) ?> (<?= e($student['email']) ?>)</option>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-success btn-sm w-100">
                        <i class="bi bi-plus-lg me-1"></i>Enroll Student
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
