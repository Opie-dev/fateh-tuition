<!-- Reports Dashboard -->
<div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="bi bi-clipboard-data text-primary" style="font-size: 3rem;"></i>
                </div>
                <h5>Attendance Report</h5>
                <p class="text-muted">View attendance records by class, student, and date range.</p>
                <a href="<?= url('admin', ['action' => 'report-attendance']) ?>" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-right me-1"></i>Generate Report
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="bi bi-cash-stack text-success" style="font-size: 3rem;"></i>
                </div>
                <h5>Payment Report</h5>
                <p class="text-muted">View payment records, collections, and outstanding fees.</p>
                <a href="<?= url('admin', ['action' => 'report-payments']) ?>" class="btn btn-outline-success">
                    <i class="bi bi-arrow-right me-1"></i>Generate Report
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="mb-3">
                    <i class="bi bi-people text-info" style="font-size: 3rem;"></i>
                </div>
                <h5>Student List</h5>
                <p class="text-muted">View student lists by class or status.</p>
                <a href="<?= url('admin', ['action' => 'report-students']) ?>" class="btn btn-outline-info">
                    <i class="bi bi-arrow-right me-1"></i>Generate Report
                </a>
            </div>
        </div>
    </div>
</div>
