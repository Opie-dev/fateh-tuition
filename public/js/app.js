/**
 * Fateh Tuition Center Management System
 * Custom JavaScript
 */

(function() {
    'use strict';

    // ==========================================
    // Sidebar Toggle
    // ==========================================
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarClose = document.getElementById('sidebarClose');
    
    // Create overlay element
    const overlay = document.createElement('div');
    overlay.className = 'sidebar-overlay';
    document.body.appendChild(overlay);
    
    function toggleSidebar() {
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
    }
    
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', toggleSidebar);
    }
    
    if (sidebarClose) {
        sidebarClose.addEventListener('click', toggleSidebar);
    }
    
    overlay.addEventListener('click', toggleSidebar);

    // ==========================================
    // Auto-dismiss Alerts
    // ==========================================
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 5000);
    });

    // ==========================================
    // Confirm Delete
    // ==========================================
    document.querySelectorAll('[data-confirm]').forEach(function(element) {
        element.addEventListener('click', function(e) {
            const message = this.getAttribute('data-confirm') || 'Are you sure you want to delete this item?';
            if (!confirm(message)) {
                e.preventDefault();
                return false;
            }
        });
    });

    // ==========================================
    // Form Validation
    // ==========================================
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // ==========================================
    // Password Toggle
    // ==========================================
    document.querySelectorAll('.password-toggle').forEach(function(toggle) {
        toggle.addEventListener('click', function() {
            const input = document.querySelector(this.getAttribute('data-target'));
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });
    });

    // ==========================================
    // Tooltips
    // ==========================================
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipTriggerList.forEach(function(tooltipTriggerEl) {
        new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // ==========================================
    // Select All Checkbox
    // ==========================================
    const selectAllCheckbox = document.getElementById('selectAll');
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('input[name="selected[]"]');
            checkboxes.forEach(function(checkbox) {
                checkbox.checked = selectAllCheckbox.checked;
            });
        });
    }

    // ==========================================
    // Dynamic Table Search
    // ==========================================
    const tableSearch = document.getElementById('tableSearch');
    if (tableSearch) {
        tableSearch.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('table tbody tr');
            
            tableRows.forEach(function(row) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }

    // ==========================================
    // File Input Preview
    // ==========================================
    document.querySelectorAll('.custom-file-input').forEach(function(input) {
        input.addEventListener('change', function() {
            const fileName = this.files[0]?.name || 'Choose file...';
            const label = this.nextElementSibling;
            if (label && label.classList.contains('custom-file-label')) {
                label.textContent = fileName;
            }
        });
    });

    // ==========================================
    // Print Button
    // ==========================================
    document.querySelectorAll('.btn-print').forEach(function(btn) {
        btn.addEventListener('click', function() {
            window.print();
        });
    });

    // ==========================================
    // Date Picker Default Value
    // ==========================================
    document.querySelectorAll('input[type="date"][data-default-today]').forEach(function(input) {
        if (!input.value) {
            input.value = new Date().toISOString().split('T')[0];
        }
    });

    // ==========================================
    // Loading State for Forms
    // ==========================================
    document.querySelectorAll('form[data-loading]').forEach(function(form) {
        form.addEventListener('submit', function() {
            const btn = form.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                const originalText = btn.innerHTML;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
                btn.setAttribute('data-original-text', originalText);
            }
        });
    });

    // ==========================================
    // Sidebar Submenu Active State
    // ==========================================
    const activeSubmenuLink = document.querySelector('.submenu .nav-link.active');
    if (activeSubmenuLink) {
        const submenu = activeSubmenuLink.closest('.submenu');
        if (submenu) {
            submenu.classList.add('show');
            const parentLink = submenu.previousElementSibling;
            if (parentLink) {
                parentLink.setAttribute('aria-expanded', 'true');
            }
        }
    }

    // ==========================================
    // Number Input Formatting
    // ==========================================
    document.querySelectorAll('input[data-type="currency"]').forEach(function(input) {
        input.addEventListener('blur', function() {
            const value = parseFloat(this.value) || 0;
            this.value = value.toFixed(2);
        });
    });

    // ==========================================
    // Schedule Day Checkboxes
    // ==========================================
    const scheduleDayCheckboxes = document.querySelectorAll('.schedule-day-check');
    const scheduleDayHidden = document.getElementById('schedule_day');
    
    if (scheduleDayCheckboxes.length > 0 && scheduleDayHidden) {
        function updateScheduleDays() {
            const selectedDays = [];
            scheduleDayCheckboxes.forEach(function(checkbox) {
                if (checkbox.checked) {
                    selectedDays.push(checkbox.value);
                }
            });
            scheduleDayHidden.value = selectedDays.join(', ');
        }
        
        scheduleDayCheckboxes.forEach(function(checkbox) {
            checkbox.addEventListener('change', updateScheduleDays);
        });
        
        // Initialize on page load
        updateScheduleDays();
    }

    // ==========================================
    // Attendance Bulk Actions
    // ==========================================
    const markAllPresent = document.getElementById('markAllPresent');
    const markAllAbsent = document.getElementById('markAllAbsent');
    
    if (markAllPresent) {
        markAllPresent.addEventListener('click', function() {
            document.querySelectorAll('input[value="present"]').forEach(function(radio) {
                radio.checked = true;
            });
        });
    }
    
    if (markAllAbsent) {
        markAllAbsent.addEventListener('click', function() {
            document.querySelectorAll('input[value="absent"]').forEach(function(radio) {
                radio.checked = true;
            });
        });
    }

})();
