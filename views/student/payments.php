<!-- Student Payment History -->
<style>
    .payment-summary-card {
        border: none;
        border-radius: 1rem;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .payment-summary-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }
    
    .payment-summary-card.success {
        background: linear-gradient(135deg, rgba(67, 233, 123, 0.15) 0%, rgba(56, 249, 215, 0.15) 100%);
    }
    
    .payment-summary-card.danger {
        background: linear-gradient(135deg, rgba(220, 53, 69, 0.15) 0%, rgba(253, 126, 20, 0.15) 100%);
    }
    
    .payment-summary-card.info {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.15) 0%, rgba(118, 75, 162, 0.15) 100%);
    }
    
    .payment-summary-card .icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }
    
    .payment-summary-card.success .icon { background: linear-gradient(135deg, #43e97b, #38f9d7); color: #fff; }
    .payment-summary-card.danger .icon { background: linear-gradient(135deg, #dc3545, #fd7e14); color: #fff; }
    .payment-summary-card.info .icon { background: linear-gradient(135deg, #667eea, #764ba2); color: #fff; }
    
    .payment-summary-card .amount {
        font-size: 1.5rem;
        font-weight: 800;
    }
    
    .payment-summary-card.success .amount { color: #2d8a4e; }
    .payment-summary-card.danger .amount { color: #dc3545; }
    .payment-summary-card.info .amount { color: #667eea; }
    
    .payment-row {
        background: #fff;
        border-radius: 1rem;
        padding: 1.25rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        border: 1px solid #f0f0f0;
    }
    
    .payment-row:hover {
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        border-color: #667eea;
    }
    
    .payment-row .receipt-no {
        font-family: 'Courier New', monospace;
        font-weight: 700;
        color: #667eea;
        font-size: 0.9rem;
    }
    
    .payment-row .class-name {
        font-weight: 600;
        color: #333;
    }
    
    .payment-row .subject-name {
        font-size: 0.8rem;
        color: #999;
    }
    
    .payment-row .amount {
        font-size: 1.25rem;
        font-weight: 700;
    }
    
    .payment-row .amount.paid { color: #2d8a4e; }
    .payment-row .amount.unpaid { color: #dc3545; }
    .payment-row .amount.partial { color: #fd7e14; }
    
    .payment-row .meta {
        font-size: 0.85rem;
        color: #666;
    }
    
    .payment-row .meta i {
        color: #999;
        margin-right: 0.25rem;
    }
    
    .view-receipt-btn {
        padding: 0.5rem 1rem;
        border-radius: 2rem;
        font-weight: 600;
        font-size: 0.85rem;
        border: 2px solid #667eea;
        color: #667eea;
        background: transparent;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }
    
    .view-receipt-btn:hover {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: #fff;
        border-color: transparent;
    }
    
    .status-pill {
        padding: 0.35rem 0.75rem;
        border-radius: 2rem;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }
    
    .status-pill.paid {
        background: rgba(67, 233, 123, 0.15);
        color: #2d8a4e;
    }
    
    .status-pill.unpaid {
        background: rgba(220, 53, 69, 0.15);
        color: #dc3545;
    }
    
    .status-pill.partial {
        background: rgba(253, 126, 20, 0.15);
        color: #fd7e14;
    }
</style>

<div class="row g-4 mb-4">
    <!-- Summary Cards -->
    <div class="col-md-4">
        <div class="card payment-summary-card success">
            <div class="card-body d-flex align-items-center">
                <div class="icon me-3">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <div class="amount"><?= formatMoney($totalPaid) ?></div>
                    <small class="text-muted">Total Paid</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card payment-summary-card danger">
            <div class="card-body d-flex align-items-center">
                <div class="icon me-3">
                    <i class="bi bi-exclamation-circle"></i>
                </div>
                <div>
                    <div class="amount"><?= formatMoney($totalUnpaid) ?></div>
                    <small class="text-muted">Outstanding</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card payment-summary-card info">
            <div class="card-body d-flex align-items-center">
                <div class="icon me-3">
                    <i class="bi bi-receipt"></i>
                </div>
                <div>
                    <div class="amount"><?= count($payments) ?></div>
                    <small class="text-muted">Total Records</small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($totalUnpaid > 0): ?>
<div class="alert alert-warning border-0 rounded-3 shadow-sm">
    <div class="d-flex align-items-center">
        <div class="me-3">
            <i class="bi bi-exclamation-triangle-fill fs-4"></i>
        </div>
        <div>
            <strong>Payment Reminder</strong><br>
            <small>You have outstanding fees of <strong><?= formatMoney($totalUnpaid) ?></strong>. Please make payment at the counter.</small>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="card border-0 shadow-sm" style="border-radius: 1rem;">
    <div class="card-header bg-white border-0 pt-4 px-4">
        <h5 class="mb-0">
            <i class="bi bi-clock-history me-2 text-primary"></i>Payment History
        </h5>
    </div>
    <div class="card-body p-4">
        <?php if (!empty($payments)): ?>
        
        <?php foreach ($payments as $payment): ?>
        <div class="payment-row">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <div class="receipt-no mb-1">
                        <i class="bi bi-receipt me-1"></i><?= e($payment['receipt_no']) ?>
                    </div>
                    <div class="class-name"><?= e($payment['class_name']) ?></div>
                    <div class="subject-name"><?= e($payment['subject_name']) ?></div>
                </div>
                <div class="col-md-3">
                    <div class="meta">
                        <i class="bi bi-calendar3"></i> <?= getMonthName($payment['month']) ?>
                    </div>
                    <?php if ($payment['payment_date']): ?>
                    <div class="meta">
                        <i class="bi bi-clock"></i> Paid: <?= formatDate($payment['payment_date']) ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-2 text-center">
                    <span class="status-pill <?= $payment['status'] ?>">
                        <?= ucfirst($payment['status']) ?>
                    </span>
                </div>
                <div class="col-md-2 text-end">
                    <div class="amount <?= $payment['status'] ?>"><?= formatMoney($payment['amount']) ?></div>
                </div>
                <div class="col-md-1 text-end">
                    <?php if ($payment['status'] === 'paid' || $payment['status'] === 'partial'): ?>
                    <a href="<?= url('student', ['action' => 'receipt', 'id' => $payment['id']]) ?>" 
                       class="view-receipt-btn" 
                       title="View Receipt">
                        <i class="bi bi-eye"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-credit-card"></i>
            <h5>No Payment Records</h5>
            <p>No payment records found. Enroll in a class to see your payment history.</p>
            <a href="<?= url('student', ['action' => 'available-classes']) ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>Browse Classes
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>
