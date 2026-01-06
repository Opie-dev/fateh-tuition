<!-- Available Classes for Enrollment -->
<style>
    .class-card {
        border: none;
        border-radius: 1rem;
        overflow: hidden;
        transition: all 0.3s ease;
        background: #fff;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .class-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }

    .class-card-header {
        position: relative;
        padding: 1.5rem;
        color: #fff;
        overflow: hidden;
    }

    .class-card-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 200%;
        background: rgba(255, 255, 255, 0.1);
        transform: rotate(30deg);
    }

    .class-card-header.gradient-1 {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .class-card-header.gradient-2 {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .class-card-header.gradient-3 {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }

    .class-card-header.gradient-4 {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
    }

    .class-card-header.gradient-5 {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
    }

    .class-card-header.gradient-6 {
        background: linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%);
    }

    .class-card-header .subject-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        background: rgba(255, 255, 255, 0.25);
        border-radius: 2rem;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        backdrop-filter: blur(10px);
    }

    .class-card-header h4 {
        font-weight: 700;
        margin: 0.5rem 0 0;
        font-size: 1.25rem;
    }

    .class-card-body {
        padding: 1.5rem;
    }

    .class-info-item {
        display: flex;
        align-items: center;
        padding: 0.6rem 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .class-info-item:last-child {
        border-bottom: none;
    }

    .class-info-item .info-icon {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 0.5rem;
        margin-right: 0.75rem;
        font-size: 1rem;
    }

    .class-info-item .info-icon.tutor {
        background: #e8f4fd;
        color: #0d6efd;
    }

    .class-info-item .info-icon.schedule {
        background: #fff3e0;
        color: #fb8c00;
    }

    .class-info-item .info-icon.time {
        background: #e8f5e9;
        color: #43a047;
    }

    .class-info-item .info-icon.room {
        background: #fce4ec;
        color: #e91e63;
    }

    .class-info-item .info-icon.students {
        background: #f3e5f5;
        color: #9c27b0;
    }

    .class-info-item .info-content {
        flex: 1;
    }

    .class-info-item .info-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #999;
        font-weight: 600;
    }

    .class-info-item .info-value {
        font-weight: 600;
        color: #333;
        font-size: 0.9rem;
    }

    .class-card-footer {
        padding: 1.25rem 1.5rem;
        background: linear-gradient(to right, #f8f9fa, #fff);
        border-top: 1px solid #f0f0f0;
        text-align: center;
    }

    .price-tag {
        margin-bottom: 1rem;
    }

    .price-tag .price {
        font-size: 1.75rem;
        font-weight: 800;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1;
    }

    .price-tag .period {
        font-size: 0.8rem;
        color: #999;
        font-weight: 500;
        display: block;
        margin-top: 0.25rem;
    }

    .enroll-btn {
        padding: 0.75rem 2rem;
        border-radius: 2rem;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        border: none;
        width: 100%;
    }

    .enroll-btn.available {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        color: #fff;
        box-shadow: 0 4px 15px rgba(67, 233, 123, 0.4);
    }

    .enroll-btn.available:hover {
        transform: scale(1.02);
        box-shadow: 0 6px 20px rgba(67, 233, 123, 0.5);
    }

    .enroll-btn.full {
        background: #e0e0e0;
        color: #999;
        cursor: not-allowed;
    }

    .capacity-bar {
        height: 4px;
        background: #e0e0e0;
        border-radius: 2px;
        overflow: hidden;
        margin-top: 0.25rem;
    }

    .capacity-bar .fill {
        height: 100%;
        border-radius: 2px;
        transition: width 0.3s ease;
    }

    .capacity-bar .fill.low {
        background: linear-gradient(90deg, #43e97b, #38f9d7);
    }

    .capacity-bar .fill.medium {
        background: linear-gradient(90deg, #ffc107, #ff9800);
    }

    .capacity-bar .fill.high {
        background: linear-gradient(90deg, #f44336, #e91e63);
    }

    
    .empty-state-modern {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-state-modern .icon-wrapper {
        width: 120px;
        height: 120px;
        margin: 0 auto 1.5rem;
        background: linear-gradient(135deg, #e8f4fd 0%, #f3e5f5 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .empty-state-modern .icon-wrapper i {
        font-size: 3rem;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .empty-state-modern h4 {
        font-weight: 700;
        color: #333;
        margin-bottom: 0.5rem;
    }

    .empty-state-modern p {
        color: #666;
        max-width: 400px;
        margin: 0 auto 1.5rem;
    }
</style>

<!-- Available Classes Grid -->
<?php if (!empty($classes)): ?>
    <div class="row g-4 mb-4">
        <?php
        $gradients = ['gradient-1', 'gradient-2', 'gradient-3', 'gradient-4', 'gradient-5', 'gradient-6'];
        $index = 0;
        foreach ($classes as $class):
            $gradient = $gradients[$index % count($gradients)];
            $index++;

            $studentCount = $class['student_count'] ?? 0;
            $maxStudents = $class['max_students'] ?? 0;
            $isFull = $maxStudents > 0 && $studentCount >= $maxStudents;
            $capacityPercent = $maxStudents > 0 ? ($studentCount / $maxStudents) * 100 : 0;
            $capacityClass = $capacityPercent < 50 ? 'low' : ($capacityPercent < 80 ? 'medium' : 'high');
        ?>
            <div class="col-md-6 col-xl-4">
                <div class="class-card h-100">
                    <div class="class-card-header <?= $gradient ?>">
                        <span class="subject-badge"><?= e($class['subject_name']) ?></span>
                        <h4><?= e($class['name']) ?></h4>
                    </div>
                    <div class="class-card-body">
                        <div class="class-info-item">
                            <div class="info-icon tutor">
                                <i class="bi bi-person-circle"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Tutor</div>
                                <div class="info-value"><?= e($class['tutor_name'] ?: 'To be assigned') ?></div>
                            </div>
                        </div>

                        <div class="class-info-item">
                            <div class="info-icon schedule">
                                <i class="bi bi-calendar-week"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Schedule</div>
                                <div class="info-value"><?= e($class['schedule_day'] ?: 'To be announced') ?></div>
                            </div>
                        </div>

                        <div class="class-info-item">
                            <div class="info-icon time">
                                <i class="bi bi-clock"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Time</div>
                                <div class="info-value">
                                    <?= $class['schedule_time'] ? date('h:i A', strtotime($class['schedule_time'])) : 'TBD' ?>
                                    <?php if (!empty($class['schedule_end_time'])): ?>
                                        - <?= date('h:i A', strtotime($class['schedule_end_time'])) ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <?php if (!empty($class['room'])): ?>
                            <div class="class-info-item">
                                <div class="info-icon room">
                                    <i class="bi bi-door-open"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Room</div>
                                    <div class="info-value"><?= e($class['room']) ?></div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="class-info-item">
                            <div class="info-icon students">
                                <i class="bi bi-people"></i>
                            </div>
                            <div class="info-content">
                                <div class="info-label">Capacity</div>
                                <div class="info-value">
                                    <?= $studentCount ?><?php if ($maxStudents > 0): ?> / <?= $maxStudents ?> students<?php else: ?> students<?php endif; ?>
                                </div>
                                <?php if ($maxStudents > 0): ?>
                                    <div class="capacity-bar">
                                        <div class="fill <?= $capacityClass ?>" style="width: <?= min($capacityPercent, 100) ?>%"></div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="class-card-footer">
                        <div class="price-tag">
                            <span class="price"><?= formatMoney($class['monthly_fee']) ?></span>
                            <span class="period">per month</span>
                        </div>

                        <?php if ($isFull): ?>
                            <button class="enroll-btn full" disabled>
                                <i class="bi bi-x-circle me-1"></i>Class Full
                            </button>
                        <?php else: ?>
                <form action="<?= url('student', ['action' => 'enroll']) ?>" method="POST">
                    <?= csrfField() ?>
                    <input type="hidden" name="class_id" value="<?= $class['id'] ?>">
                    <button type="submit" class="enroll-btn available">
                        <i class="bi bi-plus-circle me-1"></i>Enroll Now
                    </button>
                </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="card mb-4">
        <div class="card-body">
            <div class="empty-state-modern">
                <div class="icon-wrapper">
                    <i class="bi bi-patch-check"></i>
                </div>
                <h4>All Caught Up!</h4>
                <p>You're already enrolled in all available classes, or there are no new classes available at the moment.</p>
                <a href="<?= url('student', ['action' => 'subjects']) ?>" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-book me-2"></i>View My Classes
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>
