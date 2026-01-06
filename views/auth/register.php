<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - <?= APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= asset('css/style.css') ?>" rel="stylesheet">
    <style>
        .auth-card {
            max-width: 480px;
        }
    </style>
</head>
<body class="auth-page">
    <div class="auth-card">
        <div class="auth-logo">
            <i class="bi bi-mortarboard-fill"></i>
        </div>
        
        <h1 class="auth-title">Create Account</h1>
        <p class="auth-subtitle">Join <?= APP_NAME ?> as a Tutor or Student</p>
        
        <?php if ($flash = getFlash()): ?>
            <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : $flash['type'] ?> alert-dismissible fade show" role="alert">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form action="<?= url('register') ?>" method="POST" class="needs-validation" novalidate>
            <?= csrfField() ?>
            
            <!-- Role Selection -->
            <div class="mb-4">
                <label class="form-label">Register as</label>
                <div class="d-flex gap-3">
                    <div class="form-check flex-fill">
                        <input class="form-check-input" type="radio" name="role" id="roleStudent" 
                               value="student" <?= old('role', 'student') === 'student' ? 'checked' : '' ?> required>
                        <label class="form-check-label w-100 p-3 border rounded cursor-pointer text-center" for="roleStudent">
                            <i class="bi bi-person-circle d-block fs-2 mb-1 text-primary"></i>
                            <span class="fw-bold">Student</span>
                        </label>
                    </div>
                    <div class="form-check flex-fill">
                        <input class="form-check-input" type="radio" name="role" id="roleTutor" 
                               value="tutor" <?= old('role') === 'tutor' ? 'checked' : '' ?> required>
                        <label class="form-check-label w-100 p-3 border rounded cursor-pointer text-center" for="roleTutor">
                            <i class="bi bi-person-badge d-block fs-2 mb-1 text-success"></i>
                            <span class="fw-bold">Tutor</span>
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Full Name -->
            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control" id="name" name="name" 
                           value="<?= old('name') ?>" placeholder="Enter your full name" required>
                </div>
            </div>
            
            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" id="email" name="email" 
                           value="<?= old('email') ?>" placeholder="Enter your email" required>
                </div>
            </div>
            
            <!-- Phone -->
            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                    <input type="tel" class="form-control" id="phone" name="phone" 
                           value="<?= old('phone') ?>" placeholder="Enter your phone number">
                </div>
            </div>
            
            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="Create a password" required minlength="6">
                    <button type="button" class="btn btn-outline-secondary password-toggle" data-target="#password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <div class="form-text">Minimum 6 characters</div>
            </div>
            
            <!-- Confirm Password -->
            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" class="form-control" id="password_confirmation" 
                           name="password_confirmation" placeholder="Confirm your password" required>
                </div>
            </div>
            
            <!-- Terms -->
            <div class="mb-4 form-check">
                <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                <label class="form-check-label" for="terms">
                    I agree to the <a href="#" class="fw-bold">Terms & Conditions</a>
                </label>
            </div>
            
            <button type="submit" class="btn btn-primary w-100 py-2">
                <i class="bi bi-person-plus me-2"></i>Create Account
            </button>
        </form>
        
        <hr class="my-4">
        
        <p class="text-center mb-0">
            Already have an account? 
            <a href="<?= url('login') ?>" class="fw-bold">Sign in here</a>
        </p>
        
        <p class="text-center mt-3">
            <a href="<?= APP_URL ?>" class="text-muted">
                <i class="bi bi-arrow-left me-1"></i>Back to Home
            </a>
        </p>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= asset('js/app.js') ?>"></script>
    <script>
        // Style selected role card
        document.querySelectorAll('input[name="role"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.querySelectorAll('input[name="role"] + label').forEach(function(label) {
                    label.classList.remove('border-primary', 'bg-primary', 'bg-opacity-10');
                });
                if (this.checked) {
                    this.nextElementSibling.classList.add('border-primary', 'bg-primary', 'bg-opacity-10');
                }
            });
            // Trigger on load
            if (radio.checked) {
                radio.nextElementSibling.classList.add('border-primary', 'bg-primary', 'bg-opacity-10');
            }
        });
    </script>
</body>
</html>
