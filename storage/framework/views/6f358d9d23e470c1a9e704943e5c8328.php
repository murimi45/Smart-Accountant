<style>
    body:has(.app-form) #content,
    body:has(.app-form) .midde_cont {
        background: #F8FAF8;
    }

    .app-form {
        --af-primary: #79c347;
        --af-hover: #5fa732;
        --af-ink: #3f7d16;
        --af-navy: #1E293B;
        --af-text: #1F2937;
        --af-muted: #64748B;
        --af-border: #E2E8E2;
        --af-sage: #DCFCE7;
        color: var(--af-text);
    }

    .app-form .page-header h4,
    .app-form .page_title h4 {
        color: var(--af-text);
        font-weight: 600;
        letter-spacing: -0.02em;
    }

    .app-form .page-header p,
    .app-form .page_title p {
        color: var(--af-muted);
    }

    .app-form .table-card,
    .app-form .form-card,
    .app-form .filter-card,
    .app-form .actions-card,
    .app-form .card,
    .app-form .summary-card,
    .app-form .white_shd {
        background: #FFFFFF !important;
        border: 1px solid var(--af-border) !important;
        border-radius: 12px !important;
        box-shadow: none !important;
    }

    .app-form .table-card,
    .app-form .form-card {
        overflow: hidden;
    }

    .app-form .summary-card,
    .app-form .summary-card:hover {
        transform: none !important;
    }

    .app-form .table-card .card-header,
    .app-form .form-card .card-header,
    .app-form .graph_head,
    .app-form .full.graph_head {
        background: #FFFFFF !important;
        color: var(--af-navy) !important;
        border-bottom: 1px solid var(--af-border) !important;
        border-radius: 0 !important;
        padding: 16px 24px !important;
    }

    .app-form .table-card .card-header h5,
    .app-form .form-card .card-header h5,
    .app-form .graph_head h2,
    .app-form .graph_head .heading1 h2 {
        color: var(--af-navy) !important;
        font-size: 16px;
        font-weight: 600;
        margin: 0;
    }

    .app-form .graph_head p {
        color: var(--af-muted) !important;
    }

    .app-form .table-card .card-body,
    .app-form .form-card .card-body,
    .app-form .padding_infor_info {
        padding: 22px 24px !important;
    }

    .app-form .form-section {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        border-radius: 0 !important;
        margin-bottom: 1.25rem !important;
    }

    .app-form .section-title {
        color: var(--af-navy) !important;
        font-size: 15px !important;
        font-weight: 600 !important;
        border-bottom: 1px solid var(--af-border) !important;
        padding-bottom: 8px !important;
        margin-bottom: 16px !important;
    }

    .app-form .section-title i,
    .app-form .form-label i,
    .app-form .card-header i,
    .app-form .graph_head i {
        display: none !important;
    }

    .app-form .form-label,
    .app-form .form-check-label {
        color: var(--af-navy);
        font-weight: 500;
    }

    .app-form .form-control,
    .app-form .form-select {
        border-color: var(--af-border);
        color: var(--af-text);
        background: #FFFFFF;
        border-radius: 8px;
    }

    .app-form .form-control:focus,
    .app-form .form-select:focus {
        border-color: var(--af-primary);
        box-shadow: 0 0 0 3px rgba(121, 195, 71, 0.28);
    }

    .app-form .btn-primary,
    .app-form .btn-success {
        background: var(--af-primary) !important;
        border-color: var(--af-primary) !important;
        color: #FFFFFF !important;
        box-shadow: none !important;
    }

    .app-form .btn-primary:hover,
    .app-form .btn-success:hover,
    .app-form .btn-primary:focus,
    .app-form .btn-success:focus {
        background: var(--af-hover) !important;
        border-color: var(--af-hover) !important;
        color: #FFFFFF !important;
    }

    .app-form .btn-light,
    .app-form .btn-secondary,
    .app-form .btn-outline-secondary {
        background: #FFFFFF !important;
        border: 1px solid var(--af-border) !important;
        color: var(--af-navy) !important;
        box-shadow: none !important;
    }

    .app-form .btn-light:hover,
    .app-form .btn-secondary:hover,
    .app-form .btn-outline-secondary:hover {
        background: #F8FAF8 !important;
        border-color: #CBD5D0 !important;
        color: var(--af-navy) !important;
    }

    .app-form .alert-success {
        background: var(--af-sage);
        color: var(--af-ink);
        border: 1px solid var(--af-border);
    }

    .app-form .form-check-input:checked {
        background-color: var(--af-primary);
        border-color: var(--af-primary);
    }

    .app-form .table {
        color: var(--af-text);
        margin-bottom: 0;
    }

    .app-form .table thead,
    .app-form .table thead th,
    .app-form .table thead.table-light th {
        background: #F8FAF8 !important;
        color: var(--af-navy) !important;
        border-bottom: 1px solid var(--af-border) !important;
        font-size: 12px;
        letter-spacing: 0.04em;
    }

    .app-form .table td {
        border-color: var(--af-border);
        color: var(--af-text);
    }

    .app-form .table tbody tr:hover {
        background: #F8FAF8;
    }

    .app-form .card-footer {
        background: #FFFFFF;
        border-top: 1px solid var(--af-border);
    }

    .app-form .table-responsive {
        overflow-x: auto;
    }
</style>
<?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/layouts/partials/app-form.blade.php ENDPATH**/ ?>