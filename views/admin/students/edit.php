<!-- Edit Student Form -->
<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-pencil me-2"></i>Edit Student
                </h5>
            </div>
            <div class="card-body">
                <form action="<?= url('admin', ['action' => 'students-update']) ?>" method="POST" class="needs-validation" novalidate>
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= $student['id'] ?>">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?= e($student['name']) ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?= e($student['email']) ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   value="<?= e($student['phone']) ?>">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="active" <?= $student['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= $student['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                        
                        <div class="col-12">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control" id="address" name="address" rows="2"><?= e($student['address']) ?></textarea>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="password" name="password" minlength="6">
                            <div class="form-text">Leave blank to keep current password</div>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?= url('admin', ['action' => 'students-delete', 'id' => $student['id']]) ?>" 
                           class="btn btn-outline-danger"
                           data-confirm="Are you sure you want to delete this student?">
                            <i class="bi bi-trash me-1"></i>Delete Student
                        </a>
                        <div class="d-flex gap-2">
                            <a href="<?= url('admin', ['action' => 'students']) ?>" class="btn btn-secondary">
                                <i class="bi bi-x-lg me-1"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>Update Student
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Enrolled Classes -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-book me-2"></i>Enrolled Classes
                </h5>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($enrollments)): ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($enrollments as $enrollment): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?= e($enrollment['class_name']) ?></strong>
                            <br>
                            <small class="text-muted"><?= e($enrollment['subject_name']) ?></small>
                        </div>
                        <?= statusBadge($enrollment['status']) ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php else: ?>
                <div class="p-3 text-center text-muted">
                    <i class="bi bi-book d-block mb-2" style="font-size: 2rem;"></i>
                    <small>Not enrolled in any class</small>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-bar-chart me-2"></i>Quick Stats
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Enrolled Classes:</span>
                    <strong><?= $student['enrolled_classes'] ?? 0 ?></strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Unpaid Fees:</span>
                    <strong class="text-danger"><?= $student['unpaid_payments'] ?? 0 ?></strong>
                </div>
            </div>
        </div>
    </div>
</div>
