<!-- Edit Tutor Form -->
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-pencil me-2"></i>Edit Tutor
                </h5>
            </div>
            <div class="card-body">
                <form action="<?= url('admin', ['action' => 'tutors-update']) ?>" method="POST" class="needs-validation" novalidate>
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= $tutor['id'] ?>">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?= e($tutor['name']) ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   value="<?= e($tutor['email']) ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   value="<?= e($tutor['phone']) ?>">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="active" <?= $tutor['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= $tutor['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                        
                        <div class="col-12">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control" id="address" name="address" rows="2"><?= e($tutor['address']) ?></textarea>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="password" name="password" minlength="6">
                            <div class="form-text">Leave blank to keep current password</div>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="d-flex justify-content-between">
                        <a href="<?= url('admin', ['action' => 'tutors-delete', 'id' => $tutor['id']]) ?>" 
                           class="btn btn-outline-danger"
                           data-confirm="Are you sure you want to delete this tutor?">
                            <i class="bi bi-trash me-1"></i>Delete Tutor
                        </a>
                        <div class="d-flex gap-2">
                            <a href="<?= url('admin', ['action' => 'tutors']) ?>" class="btn btn-secondary">
                                <i class="bi bi-x-lg me-1"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i>Update Tutor
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
