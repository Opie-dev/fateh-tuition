<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - <?= e($payment['receipt_no']) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 20px;
            line-height: 1.6;
        }
        
        .receipt {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 30px;
            text-align: center;
        }
        
        .header.paid {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }
        
        .header.unpaid {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .header.partial {
            background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
        }
        
        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .header p {
            opacity: 0.9;
            font-size: 14px;
        }
        
        .body {
            padding: 30px;
        }
        
        .receipt-no {
            text-align: center;
            padding-bottom: 20px;
            margin-bottom: 20px;
            border-bottom: 2px dashed #e0e0e0;
        }
        
        .receipt-no .label {
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .receipt-no .number {
            font-size: 22px;
            font-weight: 700;
            color: #333;
            font-family: 'Courier New', monospace;
            letter-spacing: 2px;
        }
        
        .details {
            margin-bottom: 20px;
        }
        
        .row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .row:last-child {
            border-bottom: none;
        }
        
        .row .label {
            color: #666;
            font-size: 14px;
        }
        
        .row .value {
            font-weight: 600;
            color: #333;
            text-align: right;
        }
        
        .row.total {
            background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
            margin: 20px -30px;
            padding: 20px 30px;
            border: none;
        }
        
        .row.total .label {
            font-weight: 700;
            font-size: 16px;
            color: #333;
        }
        
        .row.total .value {
            font-size: 24px;
            font-weight: 800;
            color: #667eea;
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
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
        
        .footer {
            padding: 20px 30px;
            background: #f8f9fa;
            text-align: center;
            font-size: 13px;
            color: #666;
        }
        
        .print-btn {
            display: block;
            width: 100%;
            padding: 15px;
            margin-top: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }
        
        .print-btn:hover {
            opacity: 0.9;
        }
        
        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            
            .receipt {
                box-shadow: none;
            }
            
            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header <?= $payment['status'] ?>">
            <h1>Payment Receipt</h1>
            <p><?= e(APP_NAME ?? 'Fateh Tuition Centre') ?></p>
        </div>
        
        <div class="body">
            <div class="receipt-no">
                <div class="label">Receipt Number</div>
                <div class="number"><?= e($payment['receipt_no']) ?></div>
            </div>
            
            <div class="details">
                <div class="row">
                    <span class="label">Date</span>
                    <span class="value"><?= $payment['payment_date'] ? formatDate($payment['payment_date'], 'd M Y') : '-' ?></span>
                </div>
                <div class="row">
                    <span class="label">Student Name</span>
                    <span class="value"><?= e($payment['student_name']) ?></span>
                </div>
                <div class="row">
                    <span class="label">Email</span>
                    <span class="value"><?= e($payment['student_email']) ?></span>
                </div>
                <?php if (!empty($payment['student_phone'])): ?>
                <div class="row">
                    <span class="label">Phone</span>
                    <span class="value"><?= e($payment['student_phone']) ?></span>
                </div>
                <?php endif; ?>
                <div class="row">
                    <span class="label">Class</span>
                    <span class="value"><?= e($payment['class_name']) ?></span>
                </div>
                <div class="row">
                    <span class="label">Subject</span>
                    <span class="value"><?= e($payment['subject_name']) ?></span>
                </div>
                <div class="row">
                    <span class="label">Payment Month</span>
                    <span class="value"><?= formatDate($payment['month'] . '-01', 'F Y') ?></span>
                </div>
                <div class="row">
                    <span class="label">Payment Method</span>
                    <span class="value"><?= ucfirst(str_replace('_', ' ', $payment['payment_method'] ?? 'N/A')) ?></span>
                </div>
                <div class="row">
                    <span class="label">Status</span>
                    <span class="value">
                        <span class="status-badge <?= $payment['status'] ?>">
                            <?= ucfirst($payment['status']) ?>
                        </span>
                    </span>
                </div>
                <?php if (!empty($payment['recorded_by_name'])): ?>
                <div class="row">
                    <span class="label">Recorded By</span>
                    <span class="value"><?= e($payment['recorded_by_name']) ?></span>
                </div>
                <?php endif; ?>
                <?php if (!empty($payment['notes'])): ?>
                <div class="row">
                    <span class="label">Notes</span>
                    <span class="value"><?= e($payment['notes']) ?></span>
                </div>
                <?php endif; ?>
                
                <div class="row total">
                    <span class="label">Amount</span>
                    <span class="value"><?= formatMoney($payment['amount']) ?></span>
                </div>
            </div>
        </div>
        
        <div class="footer">
            <p>Thank you for your payment!</p>
            <p>This is an official receipt from <?= e(APP_NAME ?? 'Fateh Tuition Centre') ?>.</p>
            <p>Generated on: <?= date('d M Y, h:i A') ?></p>
        </div>
        
        <button class="print-btn" onclick="window.print()">
            🖨️ Print / Save as PDF
        </button>
    </div>
    
    <script>
        // Auto-trigger print dialog after a short delay
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
    </script>
</body>
</html>
