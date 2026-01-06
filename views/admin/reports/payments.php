<!-- Payment Report -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-cash-stack me-2"></i>Payment Report
        </h5>
        <div class="btn-group">
            <a href="<?= url('admin', ['action' => 'export-payments', 'month' => $selectedMonth, 'status' => $selectedStatus]) ?>" 
               class="btn btn-outline-success btn-sm">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export CSV
            </a>
            <button class="btn btn-outline-secondary btn-sm btn-print">
                <i class="bi bi-printer me-1"></i>Print
            </button>
        </div>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <form method="GET" class="row g-3 mb-4">
            <input type="hidden" name="page" value="admin">
            <input type="hidden" name="action" value="report-payments">
            
            <div class="col-md-3">
                <label for="month" class="form-label">Month</label>
                <select class="form-select" id="month" name="month">
                    <option value="">All Months</option>
                    <?php foreach ($months as $key => $value): ?>
                    <option value="<?= $key ?>" <?= $selectedMonth === $key ? 'selected' : '' ?>>
                        <?= $value ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">All Status</option>
                    <option value="paid" <?= $selectedStatus === 'paid' ? 'selected' : '' ?>>Paid</option>
                    <option value="unpaid" <?= $selectedStatus === 'unpaid' ? 'selected' : '' ?>>Unpaid</option>
                    <option value="partial" <?= $selectedStatus === 'partial' ? 'selected' : '' ?>>Partial</option>
                </select>
            </div>
            
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter me-1"></i>Generate
                </button>
            </div>
        </form>
        
        <!-- Summary -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="border rounded p-3 text-center">
                    <h4 class="mb-0"><?= $summary['total_payments'] ?? 0 ?></h4>
                    <small class="text-muted">Total Records</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="border rounded p-3 text-center bg-success bg-opacity-10">
                    <h4 class="mb-0 text-success"><?= formatMoney($summary['total_collected'] ?? 0) ?></h4>
                    <small class="text-muted">Collected</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="border rounded p-3 text-center bg-danger bg-opacity-10">
                    <h4 class="mb-0 text-danger"><?= formatMoney($summary['total_pending'] ?? 0) ?></h4>
                    <small class="text-muted">Pending</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="border rounded p-3 text-center bg-info bg-opacity-10">
                    <h4 class="mb-0 text-info"><?= $summary['paid_count'] ?? 0 ?> / <?= $summary['unpaid_count'] ?? 0 ?></h4>
                    <small class="text-muted">Paid / Unpaid</small>
                </div>
            </div>
        </div>
        
        <?php if (!empty($data)): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Receipt No</th>
                        <th>Student</th>
                        <th>Class</th>
                        <th>Month</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Payment Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data as $index => $payment): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><code><?= e($payment['receipt_no']) ?></code></td>
                        <td><?= e($payment['student_name']) ?></td>
                        <td><?= e($payment['class_name']) ?></td>
                        <td><?= getMonthName($payment['month']) ?></td>
                        <td><?= formatMoney($payment['amount']) ?></td>
                        <td><?= statusBadge($payment['status']) ?></td>
                        <td><?= $payment['payment_date'] ? formatDate($payment['payment_date']) : '-' ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="table-secondary">
                    <tr>
                        <td colspan="5" class="text-end"><strong>Total:</strong></td>
                        <td colspan="3"><strong><?= formatMoney(array_sum(array_column($data, 'amount'))) ?></strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-cash-stack"></i>
            <h5>No Data Available</h5>
            <p>No payment records found matching your criteria.</p>
        </div>
        <?php endif; ?>
    </div>
</div>
