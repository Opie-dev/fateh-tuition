<!-- Student Learning Materials -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-file-earmark-text me-2"></i>Learning Materials
        </h5>
    </div>
    <div class="card-body">
        <?php if (!empty($materialsByClass)): ?>
        <div class="accordion" id="materialsAccordion">
            <?php foreach ($materialsByClass as $className => $classMaterials): ?>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" 
                            data-bs-target="#class_<?= md5($className) ?>">
                        <i class="bi bi-folder me-2"></i>
                        <?= e($className) ?>
                        <span class="badge bg-primary ms-2"><?= count($classMaterials) ?></span>
                    </button>
                </h2>
                <div id="class_<?= md5($className) ?>" class="accordion-collapse collapse show" 
                     data-bs-parent="#materialsAccordion">
                    <div class="accordion-body p-0">
                        <ul class="list-group list-group-flush">
                            <?php foreach ($classMaterials as $material): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="bi bi-file-earmark-<?= $material['file_type'] === 'pdf' ? 'pdf text-danger' : 'image text-success' ?> me-2"></i>
                                    <strong><?= e($material['title']) ?></strong>
                                    <?php if ($material['description']): ?>
                                    <br>
                                    <small class="text-muted"><?= e($material['description']) ?></small>
                                    <?php endif; ?>
                                    <br>
                                    <small class="text-muted">
                                        By <?= e($material['tutor_name']) ?> | 
                                        <?= formatFileSize($material['file_size']) ?> | 
                                        <?= formatDate($material['uploaded_at']) ?>
                                    </small>
                                </div>
                                <div class="btn-group">
                                    <a href="<?= asset($material['file_path']) ?>" 
                                       target="_blank"
                                       class="btn btn-sm btn-outline-primary"
                                       title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= asset($material['file_path']) ?>" 
                                       download="<?= e($material['file_name']) ?>"
                                       class="btn btn-sm btn-outline-success"
                                       title="Download">
                                        <i class="bi bi-download"></i>
                                    </a>
                                </div>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-file-earmark-text"></i>
            <h5>No Materials Available</h5>
            <p>No learning materials have been uploaded for your enrolled classes yet.</p>
        </div>
        <?php endif; ?>
    </div>
</div>
