<style>
/* Base Variables */
:root {
    --primary-color: #79c347;
    --success-color: #79c347;
    --success-dark: #5fa732;
    --danger-color: #ef4444;
    --warning-color: #f59e0b;
    --gray-50: #f9fafb;
    --gray-100: #f3f4f6;
    --gray-200: #e5e7eb;
    --gray-300: #d1d5db;
    --gray-400: #9ca3af;
    --gray-500: #6b7280;
    --gray-600: #4b5563;
    --gray-700: #374151;
    --gray-900: #111827;
    --border-radius: 8px;
}

/* Page Header */
.page-header h4 {
    font-size: 24px;
    font-weight: 600;
    color: var(--gray-900);
    margin: 0;
}

.page-header p {
    font-size: 14px;
    color: var(--gray-500);
}

/* Cards */
.table-card,
.filter-card {
    border: 1px solid var(--gray-200);
    border-radius: var(--border-radius);
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.table-card .card-header {
    background: var(--gray-50);
    border-bottom: 1px solid var(--gray-200);
    padding: 16px 20px;
}

.table-card .card-header h5 {
    font-size: 16px;
    font-weight: 600;
    color: var(--gray-900);
}

.table-card .card-footer {
    background: var(--gray-50);
    border-top: 1px solid var(--gray-200);
    padding: 12px 20px;
}

.filter-card .card-body,
.form-body {
    padding: 16px 20px;
}

.form-body.roomy {
    padding: 24px 20px;
}

/* Form Sections */
.form-section {
    padding-bottom: 24px;
    margin-bottom: 24px;
    border-bottom: 1px solid var(--gray-100);
}

.section-title {
    font-size: 14px;
    font-weight: 600;
    color: var(--gray-900);
    margin-bottom: 12px;
}

/* Form Controls */
.form-label {
    font-size: 13px;
    font-weight: 600;
    color: var(--gray-700);
    margin-bottom: 6px;
}

.form-control,
.form-select {
    border: 1px solid var(--gray-300);
    border-radius: var(--border-radius);
    font-size: 14px;
    color: var(--gray-900);
    padding: 8px 12px;
}

.form-control:focus,
.form-select:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(54, 169, 226, 0.15);
}

.form-control::placeholder {
    color: var(--gray-400);
}

.form-check-input:checked {
    background-color: var(--success-color);
    border-color: var(--success-color);
}

.form-check-input:focus {
    border-color: var(--success-color);
    box-shadow: 0 0 0 3px rgba(121, 195, 71, 0.2);
}

.form-check-label {
    font-size: 14px;
    color: var(--gray-700);
}

.form-hint {
    font-size: 12px;
    color: var(--gray-500);
    margin-top: 4px;
}

.form-actions {
    display: flex;
    gap: 8px;
    align-items: center;
}

/* Table */
.fee-table {
    font-size: 14px;
}

.fee-table thead {
    background-color: var(--gray-50);
    border-bottom: 2px solid var(--gray-200);
}

.fee-table thead th {
    font-weight: 600;
    color: var(--gray-700);
    padding: 12px 16px;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    white-space: nowrap;
}

.fee-table tbody td {
    padding: 16px;
    vertical-align: middle;
    border-bottom: 1px solid var(--gray-100);
}

.fee-table tbody tr:hover {
    background-color: var(--gray-50);
}

/* Name icon + text */
.grade-icon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    background-color: var(--gray-100);
    color: var(--gray-700);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 16px;
    flex-shrink: 0;
}

.grade-name {
    font-weight: 500;
    color: var(--gray-900);
}

.description-text {
    color: var(--gray-500);
    font-size: 13px;
}

.description-empty {
    font-size: 13px;
    font-style: italic;
}

.subject-text {
    color: var(--gray-900);
    font-weight: 500;
}

.amount-text {
    font-weight: 600;
    font-size: 15px;
    color: var(--gray-900);
}

.year-text {
    color: var(--gray-600);
    font-weight: 500;
    font-size: 13px;
}

/* Pills & badges */
.term-badge,
.badge-method {
    background-color: var(--gray-100);
    color: var(--gray-700);
    padding: 4px 10px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 12px;
    display: inline-block;
}

.badge {
    padding: 4px 10px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 12px;
}

.badge-success {
    background-color: #e8f5e0;
    color: #3d7a1f;
}

.badge-warning {
    background-color: #fef3c7;
    color: #92400e;
}

.badge-info {
    background-color: #e0f2fb;
    color: #1b6f9e;
}

.badge-muted {
    background-color: var(--gray-100);
    color: var(--gray-700);
}

.badge.bg-light {
    background-color: var(--gray-100) !important;
    color: var(--gray-700);
    padding: 4px 12px;
    font-weight: 500;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 6px;
}

.action-buttons .btn-sm {
    padding: 6px 12px;
    font-size: 13px;
}

/* Buttons */
.btn {
    border-radius: var(--border-radius);
    padding: 8px 16px;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s;
}

.btn-primary {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

.btn-primary:hover {
    background-color: #5fa732;
    border-color: #5fa732;
}

.btn-success {
    background-color: var(--success-color);
    border-color: var(--success-color);
}

.btn-success:hover {
    background-color: var(--success-dark);
    border-color: var(--success-dark);
}

.btn-danger {
    background-color: var(--danger-color);
    border-color: var(--danger-color);
}

.btn-danger:hover {
    background-color: #dc2626;
    border-color: #dc2626;
}

.btn-warning {
    background-color: var(--warning-color);
    border-color: var(--warning-color);
    color: #fff;
}

.btn-warning:hover {
    background-color: #d97706;
    border-color: #d97706;
    color: #fff;
}

.btn-light {
    background-color: var(--gray-100);
    border-color: var(--gray-200);
    color: var(--gray-700);
}

.btn-light:hover {
    background-color: var(--gray-200);
    border-color: var(--gray-300);
}

/* Summary tiles (exam detail) */
.summary-label {
    font-size: 12px;
    font-weight: 600;
    color: var(--gray-500);
    text-transform: uppercase;
    letter-spacing: 0.3px;
    margin-bottom: 2px;
}

.summary-value {
    font-size: 15px;
    font-weight: 600;
    color: var(--gray-900);
}

/* Exam setup: class blocks */
.class-block {
    border: 1px solid var(--gray-200);
    border-radius: var(--border-radius);
    margin-bottom: 12px;
    background: #fff;
}

.class-block-head {
    padding: 12px 16px;
    background: var(--gray-50);
    border-bottom: 1px solid var(--gray-200);
    border-radius: var(--border-radius) var(--border-radius) 0 0;
}

.class-block.is-off .class-block-head {
    border-bottom: 0;
    border-radius: var(--border-radius);
}

.class-block-body {
    padding: 14px 16px;
}

.class-block.is-off .class-block-body {
    display: none;
}

.class-name {
    font-weight: 600;
    color: var(--gray-900);
}

.subject-row {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 8px 0;
    border-bottom: 1px solid var(--gray-100);
}

.subject-row:last-child {
    border-bottom: 0;
}

.subject-row .subject-pick {
    flex: 1;
    min-width: 0;
}

.subject-row .marks-input {
    width: 130px;
    flex-shrink: 0;
}

/* Locked exam: one collapsed row per class, chips for learning areas */
.class-fold {
    border: 1px solid var(--gray-200);
    border-radius: var(--border-radius);
    margin-bottom: 12px;
    background: #fff;
}

.class-fold summary {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 16px;
    background: var(--gray-50);
    border-radius: var(--border-radius);
    cursor: pointer;
    list-style: none;
}

.class-fold summary::-webkit-details-marker {
    display: none;
}

.class-fold-side {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
}

.class-fold summary .class-name {
    min-width: 0;
}

.class-fold-meta {
    font-size: 13px;
    font-weight: 500;
    color: var(--gray-500);
    white-space: nowrap;
}

.class-fold summary .fa-chevron-down {
    color: var(--gray-400);
    font-size: 12px;
    transition: transform 0.15s;
}

.class-fold[open] summary {
    border-bottom: 1px solid var(--gray-200);
    border-radius: var(--border-radius) var(--border-radius) 0 0;
}

.class-fold[open] summary .fa-chevron-down {
    transform: rotate(180deg);
}

.class-fold-body {
    padding: 14px 16px;
}

.area-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.area-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 10px;
    background: var(--gray-50);
    border: 1px solid var(--gray-200);
    border-radius: 999px;
    font-size: 13px;
    font-weight: 500;
    color: var(--gray-900);
}

.area-chip-marks {
    font-weight: 600;
    color: var(--gray-500);
}

/* Timeline (audit trail) */
.audit-item {
    padding: 12px 0;
    border-bottom: 1px solid var(--gray-100);
}

.audit-item:last-child {
    border-bottom: 0;
}

.audit-title {
    font-weight: 600;
    color: var(--gray-900);
    font-size: 14px;
}

.audit-meta {
    font-size: 12px;
    color: var(--gray-500);
}

.audit-reason {
    margin-top: 6px;
    font-size: 13px;
    color: var(--gray-700);
    background: var(--gray-50);
    border-left: 3px solid var(--gray-300);
    padding: 6px 10px;
    border-radius: 4px;
}

/* Notice */
.notice {
    border-radius: var(--border-radius);
    padding: 12px 16px;
    font-size: 13px;
}

.notice-info {
    background-color: #e0f2fb;
    color: #1b6f9e;
}

.notice-warning {
    background-color: #fef3c7;
    color: #92400e;
}

/* Empty State */
.empty-state {
    color: var(--gray-400);
}

.empty-state i {
    opacity: 0.3;
}

.empty-state p {
    font-size: 16px;
    font-weight: 500;
    color: var(--gray-600);
}

.empty-state small {
    color: var(--gray-500);
    max-width: 480px;
    margin-left: auto;
    margin-right: auto;
}

/* Alerts */
.alert {
    border-radius: var(--border-radius);
    border: none;
    padding: 12px 16px;
}

.alert-success {
    background-color: #e8f5e0;
    color: #3d7a1f;
}

.alert-danger {
    background-color: #fee2e2;
    color: #991b1b;
}

/* Exam detail: stepper, checklist, history */
.exam-stepper {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px 0;
    list-style: none;
    padding: 0;
    margin: 0 0 8px;
}

.exam-stepper li {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--gray-400);
    font-size: 13px;
    font-weight: 600;
}

.exam-stepper li:not(:last-child)::after {
    content: "";
    width: 24px;
    height: 1px;
    background: var(--gray-300);
    margin: 0 10px;
}

.exam-stepper .step-mark {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--gray-300);
    flex-shrink: 0;
}

.exam-stepper .is-done {
    color: var(--gray-600);
}

.exam-stepper .is-done .step-mark {
    background: var(--success-color);
}

.exam-stepper .is-current {
    color: var(--gray-900);
}

.exam-stepper .is-current .step-mark {
    background: var(--success-color);
    box-shadow: 0 0 0 3px #e8f5e0;
}

.exam-status-line {
    margin: 0 0 16px;
    font-size: 14px;
    color: var(--gray-600);
}

.weight-note {
    margin-top: 2px;
    font-size: 12px;
    font-weight: 500;
    color: var(--gray-500);
}

.exam-checklist {
    display: flex;
    flex-wrap: wrap;
    gap: 8px 18px;
    list-style: none;
    padding: 14px 0 0;
    margin: 16px 0 0;
    border-top: 1px solid var(--gray-100);
}

.exam-checklist li {
    font-size: 13px;
    font-weight: 500;
}

.exam-checklist a {
    color: inherit;
    text-decoration: underline;
}

.exam-checklist .is-done {
    color: #3d7a1f;
}

.exam-checklist .is-missing {
    color: #92400e;
}

.exam-history {
    border: 1px solid var(--gray-200);
    border-radius: var(--border-radius);
    background: #fff;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.exam-history summary {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 14px 20px;
    font-weight: 600;
    font-size: 15px;
    color: var(--gray-900);
    cursor: pointer;
    list-style: none;
}

.exam-history summary::-webkit-details-marker {
    display: none;
}

.exam-history summary .fa-chevron-down {
    color: var(--gray-400);
    font-size: 12px;
    transition: transform 0.15s;
}

.exam-history[open] summary {
    background: var(--gray-50);
    border-bottom: 1px solid var(--gray-200);
}

.exam-history[open] summary .fa-chevron-down {
    transform: rotate(180deg);
}

.btn:disabled {
    opacity: 0.45;
    cursor: not-allowed;
}

/* Responsive Design */
@media (max-width: 768px) {
    .grade-icon {
        width: 32px;
        height: 32px;
        font-size: 14px;
    }

    .action-buttons .btn-sm {
        padding: 6px 10px;
        font-size: 12px;
    }

    .fee-table {
        font-size: 13px;
    }

    .fee-table thead th,
    .fee-table tbody td {
        padding: 10px;
    }

    .form-body.roomy {
        padding: 16px;
    }

    .form-actions .btn {
        flex: 1;
    }

    .subject-row {
        flex-wrap: wrap;
    }

    .subject-row .marks-input {
        width: 100%;
    }

    .exam-stepper li:not(:last-child)::after {
        width: 12px;
        margin: 0 6px;
    }
}
</style>
<?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/academic/exams/_styles.blade.php ENDPATH**/ ?>