<style>
    body:has(.users-page) #content,
    body:has(.users-page) .midde_cont {
        background: #F8FAF8;
    }

    .users-page {
        --up-primary: #79c347;
        --up-primary-hover: #5fa732;
        --up-ink: #3f7d16;
        --up-navy: #1E293B;
        --up-text: #1F2937;
        --up-muted: #64748B;
        --up-border: #E2E8E2;
        --up-sage: #DCFCE7;
        color: var(--up-text);
    }

    .users-page .page-header h4 {
        color: var(--up-text);
        font-weight: 600;
        letter-spacing: -0.02em;
    }

    .users-page .page-header p {
        color: var(--up-muted);
    }

    .users-page .filter-card,
    .users-page .table-card,
    .users-page .card {
        background: #FFFFFF;
        border: 1px solid var(--up-border);
        border-radius: 12px;
        box-shadow: none;
    }

    .users-page .card-header,
    .users-page .table-card .card-header,
    .users-page .card-footer {
        background: #FFFFFF;
        border-color: var(--up-border);
        color: var(--up-navy);
    }

    .users-page .card-header h5,
    .users-page .card-header i {
        color: var(--up-navy);
    }

    .users-page .form-label {
        color: var(--up-navy);
    }

    .users-page .form-control,
    .users-page .form-select {
        border-color: var(--up-border);
        color: var(--up-text);
        background: #FFFFFF;
    }

    .users-page .form-control:focus,
    .users-page .form-select:focus {
        border-color: var(--up-primary);
        box-shadow: 0 0 0 3px rgba(121, 195, 71, 0.28);
    }

    .users-page .btn-primary,
    .users-page .btn-success {
        background: var(--up-primary);
        border-color: var(--up-primary);
        color: #FFFFFF;
    }

    .users-page .btn-primary:hover,
    .users-page .btn-success:hover,
    .users-page .btn-primary:focus,
    .users-page .btn-success:focus {
        background: var(--up-primary-hover);
        border-color: var(--up-primary-hover);
        color: #FFFFFF;
    }

    .users-page .btn-light,
    .users-page .btn-outline-secondary,
    .users-page .btn-outline-primary {
        background: #FFFFFF;
        border: 1px solid var(--up-border);
        color: var(--up-navy);
    }

    .users-page .btn-light:hover,
    .users-page .btn-outline-secondary:hover,
    .users-page .btn-outline-primary:hover {
        background: #F8FAF8;
        border-color: #CBD5D0;
        color: var(--up-navy);
    }

    .users-page table thead,
    .users-page .student-table thead {
        background: #F8FAF8;
    }

    .users-page table thead th,
    .users-page .student-table thead th,
    .users-page .table thead th {
        color: var(--up-navy);
        background: #F8FAF8;
        border-bottom: 1px solid var(--up-border);
        font-size: 12px;
        letter-spacing: 0.04em;
    }

    .users-page table tbody td {
        border-bottom-color: var(--up-border);
        color: var(--up-text);
    }

    .users-page table tbody tr:hover,
    .users-page .student-table tbody tr:hover {
        background: #F8FAF8;
    }

    .users-page .student-avatar {
        background: var(--up-sage);
        color: var(--up-ink);
    }

    .users-page .student-name {
        color: var(--up-text);
    }

    .users-page .gender-male,
    .users-page .gender-female,
    .users-page .admission-badge {
        background: #F8FAF8;
        color: var(--up-text);
        border: 1px solid var(--up-border);
    }

    .users-page .badge.bg-light {
        background: var(--up-sage) !important;
        color: var(--up-ink) !important;
        border: none;
    }

    .users-page .alert-success {
        background: var(--up-sage);
        color: var(--up-ink);
        border: 1px solid var(--up-border);
    }

    .users-page .pagination .page-link {
        color: var(--up-navy);
        border-color: var(--up-border);
        background: #FFFFFF;
    }

    .users-page .pagination .page-link:hover,
    .users-page .pagination .page-item.active .page-link {
        background: var(--up-primary);
        border-color: var(--up-primary);
        color: #FFFFFF;
    }

    .user-tabs {
        display: inline-flex;
        gap: 4px;
        background: #FFFFFF;
        border: 1px solid #E2E8E2;
        border-radius: 12px;
        padding: 4px;
    }

    .user-tabs .nav-link {
        color: #1E293B;
        border-radius: 8px;
        padding: 8px 16px;
        font-weight: 500;
        font-size: 14px;
    }

    .user-tabs .nav-link:hover {
        background: #F8FAF8;
        color: #1E293B;
    }

    .user-tabs .nav-link.active {
        background: #DCFCE7;
        color: #3f7d16;
    }
</style>
<ul class="nav nav-pills user-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link <?php echo e(request()->is('student*') ? 'active' : ''); ?>" href="<?php echo e(route('listStudents')); ?>">Students</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo e(request()->routeIs('teachers.*') ? 'active' : ''); ?>" href="<?php echo e(route('teachers.index')); ?>">Teachers</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo e(request()->routeIs('admins.*') ? 'active' : ''); ?>" href="<?php echo e(route('admins.index')); ?>">Admins</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo e(request()->routeIs('accountants.*') ? 'active' : ''); ?>" href="<?php echo e(route('accountants.index')); ?>">Accountants</a>
    </li>
</ul>
<?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/users/_tabs.blade.php ENDPATH**/ ?>