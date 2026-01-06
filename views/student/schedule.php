<!-- Student Class Schedule - Calendar View -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="bi bi-calendar3 me-2"></i>Weekly Schedule
        </h5>
    </div>
    <div class="card-body">
        <?php if (!empty($scheduleByDay)): ?>

        <!-- Calendar View -->
        <div id="calendarView">
            <?php
            $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
            $today = date('l'); // Current day name
            
            // Calculate dates for the current week
            $currentDayNum = date('N'); // 1 (Mon) to 7 (Sun)
            $weekDates = [];
            foreach ($days as $index => $day) {
                $dayNum = $index + 1; // 1 = Monday, 7 = Sunday
                $diff = $dayNum - $currentDayNum;
                $weekDates[$day] = date('j M', strtotime("$diff days")); // e.g., "6 Jan"
            }
            ?>
            
            <!-- Desktop Calendar -->
            <div class="d-none d-lg-block">
                <div class="schedule-calendar">
                    <div class="row g-0 border rounded overflow-hidden">
                        <?php foreach ($days as $day): ?>
                        <div class="col schedule-day <?= $day === $today ? 'today' : '' ?>">
                            <div class="schedule-day-header <?= $day === $today ? 'bg-primary text-white' : 'bg-light' ?>">
                                <div class="fw-bold"><?= substr($day, 0, 3) ?></div>
                                <div class="schedule-date"><?= $weekDates[$day] ?></div>
                            </div>
                                    <div class="schedule-day-content">
                                        <?php if (isset($scheduleByDay[$day])): ?>
                                            <?php foreach ($scheduleByDay[$day] as $class): ?>
                                                <div class="schedule-event">
                                                    <div class="event-time">
                                                        <i class="bi bi-clock me-1"></i>
                                                        <?= $class['schedule_time'] ? date('h:i A', strtotime($class['schedule_time'])) : 'TBD' ?>
                                                        <?php if ($class['schedule_end_time']): ?>
                                                            - <?= date('h:i A', strtotime($class['schedule_end_time'])) ?>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="event-title"><?= e($class['name']) ?></div>
                                                    <div class="event-subject">
                                                        <span class="badge bg-info bg-opacity-10 text-info"><?= e($class['subject_name']) ?></span>
                                                    </div>
                                                    <?php if ($class['tutor_name']): ?>
                                                        <div class="event-tutor">
                                                            <i class="bi bi-person me-1"></i><?= e($class['tutor_name']) ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if ($class['room']): ?>
                                                        <div class="event-room">
                                                            <i class="bi bi-geo-alt me-1"></i><?= e($class['room']) ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <div class="no-class text-muted">
                                                <i class="bi bi-calendar-x"></i>
                                                <small>No class</small>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

            <!-- Mobile Calendar (Card-based) -->
            <div class="d-lg-none">
                <div class="mobile-schedule">
                    <?php foreach ($days as $day): ?>
                        <?php if (isset($scheduleByDay[$day])): ?>
                        <div class="mobile-day-card <?= $day === $today ? 'today' : '' ?>">
                            <div class="mobile-day-header <?= $day === $today ? 'bg-primary text-white' : '' ?>">
                                <i class="bi bi-calendar-event me-2"></i>
                                <strong><?= $day ?></strong>
                                <span class="ms-2 opacity-75"><?= $weekDates[$day] ?></span>
                                <?php if ($day === $today): ?>
                                <span class="badge bg-white text-primary ms-2">Today</span>
                                <?php endif; ?>
                            </div>
                                    <div class="mobile-day-classes">
                                        <?php foreach ($scheduleByDay[$day] as $class): ?>
                                            <div class="mobile-class-item">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <div class="fw-bold"><?= e($class['name']) ?></div>
                                                        <span class="badge bg-info bg-opacity-10 text-info mb-1"><?= e($class['subject_name']) ?></span>
                                                    </div>
                                                    <span class="badge bg-primary">
                                                        <?= $class['schedule_time'] ? date('h:i A', strtotime($class['schedule_time'])) : 'TBD' ?>
                                                    </span>
                                                </div>
                                                <div class="text-muted small">
                                                    <?php if ($class['tutor_name']): ?>
                                                        <span class="me-3"><i class="bi bi-person me-1"></i><?= e($class['tutor_name']) ?></span>
                                                    <?php endif; ?>
                                                    <?php if ($class['room']): ?>
                                                        <span><i class="bi bi-geo-alt me-1"></i><?= e($class['room']) ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>

                        <?php
                        // Show days with no classes
                        $daysWithClasses = array_keys($scheduleByDay);
                        $daysWithoutClasses = array_diff($days, $daysWithClasses);
                        if (!empty($daysWithoutClasses)):
                        ?>
                            <div class="text-muted text-center py-3 small">
                                <i class="bi bi-info-circle me-1"></i>
                                No classes on: <?= implode(', ', $daysWithoutClasses) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-calendar3"></i>
                <h5>No Schedule Available</h5>
                <p>You don't have any scheduled classes yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    /* Calendar Styles */
    .schedule-calendar {
        min-height: 300px;
    }

    .schedule-day {
        border-right: 1px solid var(--border-color);
    }

    .schedule-day:last-child {
        border-right: none;
    }

.schedule-day-header {
    padding: 0.75rem;
    text-align: center;
    border-bottom: 1px solid var(--border-color);
}

.schedule-date {
    font-size: 0.8rem;
    opacity: 0.8;
    margin-top: 2px;
}

    .schedule-day-content {
        padding: 0.5rem;
        min-height: 200px;
    }

    .schedule-event {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 8px;
        padding: 0.75rem;
        margin-bottom: 0.5rem;
        font-size: 0.85rem;
    }

    .schedule-event .event-time {
        font-size: 0.75rem;
        opacity: 0.9;
        margin-bottom: 0.25rem;
    }

    .schedule-event .event-title {
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .schedule-event .event-subject .badge {
        background: rgba(255, 255, 255, 0.2) !important;
        color: white !important;
    }

    .schedule-event .event-tutor,
    .schedule-event .event-room {
        font-size: 0.75rem;
        opacity: 0.9;
    }

    .schedule-day.today {
        background-color: rgba(13, 110, 253, 0.03);
    }

    .no-class {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100px;
        text-align: center;
    }

    .no-class i {
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
    }

    /* Mobile Styles */
    .mobile-day-card {
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        margin-bottom: 1rem;
        overflow: hidden;
    }

    .mobile-day-card.today {
        border-color: var(--primary);
        box-shadow: 0 0 0 1px var(--primary);
    }

    .mobile-day-header {
        padding: 0.75rem 1rem;
        background: var(--bg-light);
        border-bottom: 1px solid var(--border-color);
    }

    .mobile-day-classes {
        padding: 0;
    }

    .mobile-class-item {
        padding: 1rem;
        border-bottom: 1px solid var(--border-color);
    }

    .mobile-class-item:last-child {
        border-bottom: none;
    }
</style>