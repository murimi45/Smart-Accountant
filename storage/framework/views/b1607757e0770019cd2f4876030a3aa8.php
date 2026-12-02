<style>
    body:has(.settings-page) #content,
    body:has(.settings-page) .midde_cont {
        background: #F8FAF8;
    }

    .settings-page {
        --set-primary: #79c347;
        --set-primary-hover: #5fa732;
        --set-ink: #3f7d16;
        --set-navy: #1E293B;
        --set-text: #1F2937;
        --set-muted: #64748B;
        --set-border: #E2E8E2;
        --set-sage: #DCFCE7;
        color: var(--set-text);
    }

    .settings-page .page-header h4 {
        color: var(--set-text);
        font-weight: 600;
        letter-spacing: -0.02em;
    }

    .settings-page .page-header p {
        color: var(--set-muted);
    }

    .settings-page .hub-card {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        height: 100%;
        margin: 0;
        padding: 20px 22px;
        background: #FFFFFF;
        border: 1px solid var(--set-border);
        border-radius: 12px;
        box-shadow: none;
        color: inherit;
        text-decoration: none;
    }

    .settings-page .hub-card:hover {
        border-color: var(--set-primary);
        color: inherit;
    }

    .settings-page .hub-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: #F8FAF8;
        border: 1px solid var(--set-border);
        color: var(--set-navy);
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        font-size: 16px;
    }

    .settings-page .hub-card:hover .hub-icon {
        background: var(--set-sage);
        border-color: transparent;
        color: var(--set-ink);
    }

    .settings-page .hub-copy {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }

    .settings-page .hub-title {
        color: var(--set-navy);
        font-size: 16px;
        font-weight: 600;
        line-height: 1.3;
    }

    .settings-page .hub-text {
        color: var(--set-muted);
        font-size: 14px;
        line-height: 1.45;
    }

    .settings-page .settings-card {
        background: #FFFFFF;
        border: 1px solid var(--set-border);
        border-radius: 12px;
        box-shadow: none;
        padding: 22px 24px;
    }

    .settings-page .form-label,
    .settings-page .form-check-label {
        color: var(--set-navy);
    }

    .settings-page .form-text {
        color: var(--set-muted);
    }

    .settings-page .form-control,
    .settings-page .form-select {
        border-color: var(--set-border);
        color: var(--set-text);
        background: #FFFFFF;
    }

    .settings-page .form-control:focus,
    .settings-page .form-select:focus {
        border-color: var(--set-primary);
        box-shadow: 0 0 0 3px rgba(121, 195, 71, 0.28);
    }

    .settings-page .btn-success {
        background: var(--set-primary);
        border-color: var(--set-primary);
        color: #FFFFFF;
    }

    .settings-page .btn-success:hover,
    .settings-page .btn-success:focus {
        background: var(--set-primary-hover);
        border-color: var(--set-primary-hover);
        color: #FFFFFF;
    }

    .settings-page .btn-light {
        background: #FFFFFF;
        border: 1px solid var(--set-border);
        color: var(--set-navy);
    }

    .settings-page .btn-light:hover {
        background: #F8FAF8;
        border-color: #CBD5D0;
        color: var(--set-navy);
    }

    .settings-page .alert-success {
        background: var(--set-sage);
        color: var(--set-ink);
        border: 1px solid var(--set-border);
    }

    .settings-page .form-check-input:checked {
        background-color: var(--set-primary);
        border-color: var(--set-primary);
    }
</style>
<?php /**PATH /Users/allanmurimi/Projects/Smart-Accountant/resources/views/settings/_theme.blade.php ENDPATH**/ ?>