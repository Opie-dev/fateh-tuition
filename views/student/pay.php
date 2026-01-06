<!-- Student Payment Page -->
<style>
    .payment-container {
        max-width: 600px;
        margin: 0 auto;
    }
    
    .payment-card {
        border: none;
        border-radius: 1.5rem;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    }
    
    .payment-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        padding: 2rem;
        text-align: center;
    }
    
    .payment-header .icon {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 2rem;
    }
    
    .payment-header h2 {
        margin: 0;
        font-weight: 700;
    }
    
    .payment-header .class-name {
        opacity: 0.9;
        font-size: 1.1rem;
        margin-top: 0.5rem;
    }
    
    .payment-body {
        padding: 2rem;
    }
    
    .fee-display {
        background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
        border-radius: 1rem;
        padding: 1.5rem;
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .fee-display .label {
        font-size: 0.85rem;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 0.5rem;
    }
    
    .fee-display .amount {
        font-size: 2.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .payment-input-group {
        margin-bottom: 1.5rem;
    }
    
    .payment-input-group label {
        font-weight: 600;
        color: #333;
        margin-bottom: 0.5rem;
        display: block;
    }
    
    .payment-input-group .form-control {
        border-radius: 0.75rem;
        padding: 0.875rem 1rem;
        border: 2px solid #e0e0e0;
        font-size: 1rem;
        transition: all 0.3s ease;
    }
    
    .payment-input-group .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
    }
    
    .payment-input-group .input-group-text {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        border: none;
        border-radius: 0.75rem 0 0 0.75rem;
        font-weight: 600;
        padding: 0 1.25rem;
    }
    
    .payment-input-group .form-control.amount-input {
        border-radius: 0 0.75rem 0.75rem 0;
        font-size: 1.5rem;
        font-weight: 700;
        text-align: right;
    }
    
    .payment-methods {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .payment-method {
        position: relative;
    }
    
    .payment-method input {
        position: absolute;
        opacity: 0;
    }
    
    .payment-method label {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 1.25rem;
        border: 2px solid #e0e0e0;
        border-radius: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
    }
    
    .payment-method label i {
        font-size: 1.75rem;
        margin-bottom: 0.5rem;
        color: #667eea;
    }
    
    .payment-method label span {
        font-weight: 600;
        font-size: 0.9rem;
        color: #333;
    }
    
    .payment-method input:checked + label {
        border-color: #667eea;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
    }
    
    .payment-method input:checked + label i {
        color: #764ba2;
    }
    
    .submit-btn {
        width: 100%;
        padding: 1rem;
        border: none;
        border-radius: 1rem;
        font-size: 1.1rem;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        box-shadow: 0 4px 15px rgba(67, 233, 123, 0.4);
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(67, 233, 123, 0.5);
    }
    
    .cancel-btn {
        display: block;
        text-align: center;
        margin-top: 1rem;
        color: #999;
        text-decoration: none;
        font-weight: 500;
    }
    
    .cancel-btn:hover {
        color: #666;
    }
    
    .secure-badge {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 1.5rem;
        color: #999;
        font-size: 0.85rem;
    }
    
    .secure-badge i {
        color: #43e97b;
        margin-right: 0.5rem;
    }
</style>

<div class="payment-container">
    <div class="payment-card">
        <div class="payment-header">
            <div class="icon">
                <i class="bi bi-credit-card"></i>
            </div>
            <h2>Complete Your Payment</h2>
            <div class="class-name"><?= e($class['name']) ?></div>
        </div>
        
        <div class="payment-body">
            <div class="fee-display">
                <div class="label">Monthly Fee</div>
                <div class="amount"><?= formatMoney($monthlyFee) ?></div>
            </div>
            
            <form action="<?= url('student', ['action' => 'process-payment']) ?>" method="POST">
                <?= csrfField() ?>
                
                <div class="payment-input-group">
                    <label>Payment Amount</label>
                    <div class="input-group">
                        <span class="input-group-text">RM</span>
                        <input type="number" 
                               name="amount" 
                               class="form-control amount-input" 
                               step="0.01" 
                               min="1" 
                               value="<?= number_format($monthlyFee, 2, '.', '') ?>" 
                               required>
                    </div>
                    <small class="text-muted mt-2 d-block">
                        <i class="bi bi-info-circle me-1"></i>
                        You can pay the full amount or a partial payment
                    </small>
                </div>
                
                <div class="payment-input-group">
                    <label>Payment Method</label>
                    <div class="payment-methods">
                        <div class="payment-method">
                            <input type="radio" name="payment_method" id="cash" value="cash" checked>
                            <label for="cash">
                                <i class="bi bi-cash-stack"></i>
                                <span>Cash</span>
                            </label>
                        </div>
                        <div class="payment-method">
                            <input type="radio" name="payment_method" id="bank_transfer" value="bank_transfer">
                            <label for="bank_transfer">
                                <i class="bi bi-bank"></i>
                                <span>Bank Transfer</span>
                            </label>
                        </div>
                        <div class="payment-method">
                            <input type="radio" name="payment_method" id="online" value="online">
                            <label for="online">
                                <i class="bi bi-phone"></i>
                                <span>Online Banking</span>
                            </label>
                        </div>
                        <div class="payment-method">
                            <input type="radio" name="payment_method" id="ewallet" value="ewallet">
                            <label for="ewallet">
                                <i class="bi bi-wallet2"></i>
                                <span>E-Wallet</span>
                            </label>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="submit-btn">
                    <i class="bi bi-check-circle me-2"></i>Confirm Payment
                </button>
                
                <a href="<?= url('student', ['action' => 'available-classes']) ?>" class="cancel-btn">
                    <i class="bi bi-x me-1"></i>Cancel Enrollment
                </a>
                
                <div class="secure-badge">
                    <i class="bi bi-shield-check"></i>
                    Your payment is secure
                </div>
            </form>
        </div>
    </div>
</div>
