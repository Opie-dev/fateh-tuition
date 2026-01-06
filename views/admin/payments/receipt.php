<!-- Payment Receipt View -->
<style>
    .receipt-container {
        max-width: 600px;
        margin: 0 auto;
    }
    
    .receipt-card {
        border: none;
        border-radius: 1.5rem;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        background: #fff;
    }
    
    .receipt-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        padding: 2.5rem 2rem;
        text-align: center;
        position: relative;
    }
    
    .receipt-header.paid {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    }
    
    .receipt-header.unpaid {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }
    
    .receipt-header.partial {
        background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
    }
    
    .receipt-header::after {
        content: '';
        position: absolute;
        bottom: -20px;
        left: 50%;
        transform: translateX(-50%);
        width: 40px;
        height: 40px;
        background: #fff;
        border-radius: 50%;
    }
    
    .receipt-header .status-icon {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.25);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 2.5rem;
    }
    
    .receipt-header h2 {
        margin: 0;
        font-weight: 700;
        font-size: 1.75rem;
    }
    
    .receipt-header .subtitle {
        opacity: 0.9;
        margin-top: 0.5rem;
    }
    
    .receipt-body {
        padding: 3rem 2rem 2rem;
    }
    
    .receipt-number {
        text-align: center;
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px dashed #e0e0e0;
    }
    
    .receipt-number .label {
        font-size: 0.8rem;
        color: #999;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .receipt-number .number {
        font-size: 1.5rem;
        font-weight: 800;
        color: #333;
        font-family: 'Courier New', monospace;
        letter-spacing: 2px;
        margin-top: 0.25rem;
    }
    
    .receipt-details {
        margin-bottom: 2rem;
    }
    
    .receipt-row {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .receipt-row:last-child {
        border-bottom: none;
    }
    
    .receipt-row .label {
        color: #666;
        font-size: 0.9rem;
    }
    
    .receipt-row .value {
        font-weight: 600;
        color: #333;
        text-align: right;
    }
    
    .receipt-row.total {
        background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
        margin: 1rem -2rem;
        padding: 1.25rem 2rem;
        border: none;
    }
    
    .receipt-row.total .label {
        font-weight: 700;
        font-size: 1rem;
        color: #333;
    }
    
    .receipt-row.total .value {
        font-size: 1.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.35rem 0.75rem;
        border-radius: 2rem;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
    }
    
    .status-badge.paid {
        background: rgba(67, 233, 123, 0.15);
        color: #2d8a4e;
    }
    
    .status-badge.partial {
        background: rgba(255, 193, 7, 0.15);
        color: #b8860b;
    }
    
    .status-badge.unpaid {
        background: rgba(220, 53, 69, 0.15);
        color: #dc3545;
    }
    
    .receipt-footer {
        padding: 1.5rem 2rem;
        background: #f8f9fa;
        text-align: center;
    }
    
    .receipt-footer .info-text {
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 1.5rem;
    }
    
    .action-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .action-buttons .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 2rem;
        font-weight: 600;
    }
    
    .print-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        border: none;
    }
    
    .print-btn:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    }
    
    .download-btn {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        color: #fff;
        border: none;
    }
    
    .download-btn:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(67, 233, 123, 0.4);
    }
    
    .back-btn {
        background: #fff;
        border: 2px solid #e0e0e0;
        color: #666;
    }
    
    .back-btn:hover {
        border-color: #667eea;
        color: #667eea;
    }
    
    @media print {
        .sidebar, .navbar, .breadcrumb, .action-buttons, .main-footer {
            display: none !important;
        }
        .receipt-container {
            max-width: 100%;
        }
        .receipt-card {
            box-shadow: none;
        }
    }
</style>

<div class="receipt-container">
    <div class="receipt-card">
        <div class="receipt-header <?= $payment['status'] ?>">
            <div class="status-icon">
                <?php if ($payment['status'] === 'paid'): ?>
                    <i class="bi bi-check-lg"></i>
                <?php elseif ($payment['status'] === 'partial'): ?>
                    <i class="bi bi-clock"></i>
                <?php else: ?>
                    <i class="bi bi-exclamation-lg"></i>
                <?php endif; ?>
            </div>
            <h2>Payment Receipt</h2>
            <div class="subtitle">
                <?php if ($payment['status'] === 'paid'): ?>
                    Payment Completed
                <?php elseif ($payment['status'] === 'partial'): ?>
                    Partial Payment
                <?php else: ?>
                    Payment Pending
                <?php endif; ?>
            </div>
        </div>
        
        <div class="receipt-body">
            <div class="receipt-number">
                <div class="label">Receipt Number</div>
                <div class="number"><?= e($payment['receipt_no']) ?></div>
            </div>
            
            <div class="receipt-details">
                <div class="receipt-row">
                    <span class="label">Date</span>
                    <span class="value"><?= $payment['payment_date'] ? formatDate($payment['payment_date'], 'd M Y') : '-' ?></span>
                </div>
                <div class="receipt-row">
                    <span class="label">Student Name</span>
                    <span class="value"><?= e($payment['student_name']) ?></span>
                </div>
                <div class="receipt-row">
                    <span class="label">Email</span>
                    <span class="value"><?= e($payment['student_email']) ?></span>
                </div>
                <?php if (!empty($payment['student_phone'])): ?>
                <div class="receipt-row">
                    <span class="label">Phone</span>
                    <span class="value"><?= e($payment['student_phone']) ?></span>
                </div>
                <?php endif; ?>
                <div class="receipt-row">
                    <span class="label">Class</span>
                    <span class="value"><?= e($payment['class_name']) ?></span>
                </div>
                <div class="receipt-row">
                    <span class="label">Subject</span>
                    <span class="value"><?= e($payment['subject_name']) ?></span>
                </div>
                <div class="receipt-row">
                    <span class="label">Payment Month</span>
                    <span class="value"><?= formatDate($payment['month'] . '-01', 'F Y') ?></span>
                </div>
                <div class="receipt-row">
                    <span class="label">Payment Method</span>
                    <span class="value"><?= ucfirst(str_replace('_', ' ', $payment['payment_method'] ?? 'N/A')) ?></span>
                </div>
                <div class="receipt-row">
                    <span class="label">Status</span>
                    <span class="value">
                        <span class="status-badge <?= $payment['status'] ?>">
                            <?php if ($payment['status'] === 'paid'): ?>
                                <i class="bi bi-check-circle me-1"></i>
                            <?php elseif ($payment['status'] === 'partial'): ?>
                                <i class="bi bi-clock me-1"></i>
                            <?php else: ?>
                                <i class="bi bi-x-circle me-1"></i>
                            <?php endif; ?>
                            <?= ucfirst($payment['status']) ?>
                        </span>
                    </span>
                </div>
                <?php if (!empty($payment['recorded_by_name'])): ?>
                <div class="receipt-row">
                    <span class="label">Recorded By</span>
                    <span class="value"><?= e($payment['recorded_by_name']) ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($payment['notes'])): ?>
                <div class="receipt-row">
                    <span class="label">Notes</span>
                    <span class="value"><?= e($payment['notes']) ?></span>
                </div>
                <?php endif; ?>
                
                <div class="receipt-row total">
                    <span class="label">Amount</span>
                    <span class="value"><?= formatMoney($payment['amount']) ?></span>
                </div>
            </div>
        </div>
        
        <div class="receipt-footer">
            <div class="info-text">
                <i class="bi bi-info-circle me-1"></i>
                This is an official payment receipt from <?= e(APP_NAME ?? 'Fateh Tuition') ?>.
            </div>
            
            <div class="action-buttons">
                <button onclick="window.print()" class="btn print-btn">
                    <i class="bi bi-printer me-2"></i>Print
                </button>
                <a href="<?= url('admin', ['action' => 'payment-download', 'id' => $payment['id']]) ?>" class="btn download-btn">
                    <i class="bi bi-download me-2"></i>Download
                </a>
                <a href="<?= url('admin', ['action' => 'payments']) ?>" class="btn back-btn">
                    <i class="bi bi-arrow-left me-2"></i>Back
                </a>
            </div>
        </div>
    </div>
</div>
