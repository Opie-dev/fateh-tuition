<!-- Tutor Materials List -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-file-earmark-text me-2"></i>Learning Materials
        </h5>
        <a href="<?= url('tutor', ['action' => 'materials-upload']) ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-cloud-upload me-1"></i>Upload New
        </a>
    </div>
    <div class="card-body">
        <?php if (!empty($materials)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Class</th>
                            <th>Type</th>
                            <th>Size</th>
                            <th>Uploaded</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($materials as $material): ?>
                            <tr>
                                <td>
                                    <i class="bi bi-file-earmark-<?= $material['file_type'] === 'pdf' ? 'pdf text-danger' : 'image text-success' ?> me-2"></i>
                                    <strong><?= e($material['title']) ?></strong>
                                    <?php if ($material['description']): ?>
                                        <br><small class="text-muted"><?= e(truncate($material['description'], 50)) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?= e($material['class_name']) ?></span>
                                </td>
                                <td><code><?= strtoupper($material['file_type']) ?></code></td>
                                <td><?= formatFileSize($material['file_size']) ?></td>
                                <td><?= formatDate($material['uploaded_at']) ?></td>
                                <td class="text-end">
                                    <a href="<?= asset($material['file_path']) ?>"
                                        target="_blank"
                                        class="btn btn-sm btn-outline-primary me-1"
                                        title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= asset($material['file_path']) ?>"
                                        download="<?= e($material['file_name']) ?>"
                                        class="btn btn-sm btn-outline-success me-1"
                                        title="Download">
                                        <i class="bi bi-download"></i>
                                    </a>
                                    <a href="<?= url('tutor', ['action' => 'materials-delete', 'id' => $material['id']]) ?>"
                                        class="btn btn-sm btn-outline-danger"
                                        data-confirm="Are you sure you want to delete this material?"
                                        title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-file-earmark-text"></i>
                <h5>No Materials Uploaded</h5>
                <p>You haven't uploaded any learning materials yet.</p>
                <a href="<?= url('tutor', ['action' => 'materials-upload']) ?>" class="btn btn-primary">
                    <i class="bi bi-cloud-upload me-1"></i>Upload Material
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>