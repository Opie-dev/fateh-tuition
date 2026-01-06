<!-- Create Class Form -->
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-plus-circle me-2"></i>Add New Class
                </h5>
            </div>
            <div class="card-body">
                <form action="<?= url('admin', ['action' => 'classes-store']) ?>" method="POST" class="needs-validation" novalidate>
                    <?= csrfField() ?>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Class Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   placeholder="e.g., Math Form 4A" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="subject_id" class="form-label">Subject <span class="text-danger">*</span></label>
                            <select class="form-select" id="subject_id" name="subject_id" required>
                                <option value="">Select Subject</option>
                                <?php foreach ($subjects as $subject): ?>
                                <option value="<?= $subject['id'] ?>"><?= e($subject['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="tutor_id" class="form-label">Assign Tutor</label>
                            <select class="form-select" id="tutor_id" name="tutor_id">
                                <option value="">Select Tutor (Optional)</option>
                                <?php foreach ($tutors as $tutor): ?>
                                <option value="<?= $tutor['id'] ?>"><?= e($tutor['name']) ?> (<?= e($tutor['email']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="monthly_fee" class="form-label">Monthly Fee (RM) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="monthly_fee" name="monthly_fee" 
                                   step="0.01" min="0" placeholder="0.00" required>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">Schedule Day(s)</label>
                            <?php $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday']; ?>
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach ($days as $day): ?>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input schedule-day-check" type="checkbox" 
                                           id="day_<?= strtolower($day) ?>" value="<?= $day ?>">
                                    <label class="form-check-label" for="day_<?= strtolower($day) ?>">
                                        <?= substr($day, 0, 3) ?>
                                    </label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <input type="hidden" name="schedule_day" id="schedule_day" value="">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="schedule_time" class="form-label">Start Time</label>
                            <input type="time" class="form-control" id="schedule_time" name="schedule_time">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="schedule_end_time" class="form-label">End Time</label>
                            <input type="time" class="form-control" id="schedule_end_time" name="schedule_end_time">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="room" class="form-label">Room</label>
                            <input type="text" class="form-control" id="room" name="room"
                                   placeholder="e.g., Room 101">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="max_students" class="form-label">Max Students</label>
                            <input type="number" class="form-control" id="max_students" name="max_students" 
                                   value="30" min="1">
                        </div>
                        
                        <div class="col-12">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="2"
                                      placeholder="Brief description of the class"></textarea>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= url('admin', ['action' => 'classes']) ?>" class="btn btn-secondary">
                            <i class="bi bi-x-lg me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>Save Class
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
