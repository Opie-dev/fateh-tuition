<!-- Upload Material Form -->
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-cloud-upload me-2"></i>Upload Learning Material
                </h5>
            </div>
            <div class="card-body">
                <form action="<?= url('tutor', ['action' => 'materials-store']) ?>" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <?= csrfField() ?>
                    
                    <div class="mb-3">
                        <label for="class_id" class="form-label">Select Class <span class="text-danger">*</span></label>
                        <select class="form-select" id="class_id" name="class_id" required>
                            <option value="">-- Select Class --</option>
                            <?php foreach ($classes as $class): ?>
                            <option value="<?= $class['id'] ?>"><?= e($class['name']) ?> (<?= e($class['subject_name']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Material Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" 
                               placeholder="e.g., Chapter 1 Notes" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="2"
                                  placeholder="Brief description of this material"></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label for="file" class="form-label">File <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="file" name="file" 
                               accept=".pdf,.jpg,.jpeg,.png" required>
                        <div class="form-text">
                            Allowed file types: PDF, JPG, PNG. Maximum size: 5MB.
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= url('tutor', ['action' => 'materials']) ?>" class="btn btn-secondary">
                            <i class="bi bi-x-lg me-1"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-cloud-upload me-1"></i>Upload Material
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
