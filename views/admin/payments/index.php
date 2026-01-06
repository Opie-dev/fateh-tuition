<!-- Payment Records -->
<div class="row g-4 mb-4">
    <!-- Summary Cards -->
    <div class="col-md-4">
        <div class="card bg-success bg-opacity-10 border-0">
            <div class="card-body text-center">
                <h3 class="text-success mb-1"><?= formatMoney($summary['total_collected'] ?? 0) ?></h3>
                <small class="text-muted">Total Collected</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-danger bg-opacity-10 border-0">
            <div class="card-body text-center">
                <h3 class="text-danger mb-1"><?= formatMoney($summary['total_pending'] ?? 0) ?></h3>
                <small class="text-muted">Total Pending</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info bg-opacity-10 border-0">
            <div class="card-body text-center">
                <h3 class="text-info mb-1"><?= ($summary['paid_count'] ?? 0) ?> / <?= ($summary['total_payments'] ?? 0) ?></h3>
                <small class="text-muted">Paid / Total</small>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-credit-card me-2"></i>Payment Records
        </h5>
        <a href="<?= url('admin', ['action' => 'payments-record']) ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Record Payment
        </a>
    </div>
    <div class="card-body">
        <!-- Filters -->
        <form method="GET" class="row g-3 mb-4">
            <input type="hidden" name="page" value="admin">
            <input type="hidden" name="action" value="payments">
            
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
                    <i class="bi bi-filter me-1"></i>Filter
                </button>
            </div>
        </form>
        
        <?php if (!empty($payments)): ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Receipt #</th>
                        <th>Student</th>
                        <th>Class</th>
                        <th>Month</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Payment Date</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td><code><?= e($payment['receipt_no']) ?></code></td>
                        <td><?= e($payment['student_name']) ?></td>
                        <td><?= e($payment['class_name']) ?></td>
                        <td><?= getMonthName($payment['month']) ?></td>
                        <td><?= formatMoney($payment['amount']) ?></td>
                        <td><?= statusBadge($payment['status']) ?></td>
                        <td><?= $payment['payment_date'] ? formatDate($payment['payment_date']) : '-' ?></td>
                        <td class="text-center">
                            <a href="<?= url('admin', ['action' => 'payment-receipt', 'id' => $payment['id']]) ?>" 
                               class="btn btn-sm btn-outline-primary" 
                               title="View Receipt">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="<?= url('admin', ['action' => 'payment-download', 'id' => $payment['id']]) ?>" 
                               class="btn btn-sm btn-outline-success" 
                               title="Download Receipt">
                                <i class="bi bi-download"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-credit-card"></i>
            <h5>No Payment Records</h5>
            <p>No payment records found matching your criteria.</p>
            <a href="<?= url('admin', ['action' => 'payments-record']) ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Record Payment
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>
