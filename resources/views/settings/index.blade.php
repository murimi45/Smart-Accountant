@extends('layouts.app')
@section('main')

<div class="main-wrapper settings-page">
    <div class="page-header mb-4">
        <h4 class="mb-1">Settings</h4>
        <p class="mb-0">School configuration. Password changes stay under Account.</p>
    </div>

    <div class="row g-3">
        @role('admin', 'superadmin')
            @foreach([
                ['School', 'Name, logo, motto, address and phone', 'settings.school', 'fa-solid fa-building-columns'],
                ['Structure', 'Academic years, terms, classes and streams', 'settings.structure', 'fa-regular fa-calendar'],
                ['Report cards', 'What to print, signatures and the fee rule', 'report-settings.edit', 'fa-solid fa-address-card'],
                ['Attendance', 'How the register is counted', 'attendance-settings.edit', 'fa-regular fa-square-check'],
                ['Payments', 'Payment channels', 'payment_channels.index', 'fa-solid fa-gear'],
            ] as [$title, $text, $route, $icon])
                <div class="col-md-6 col-xl-4">
                    <a href="{{ route($route) }}" class="hub-card">
                        <span class="hub-icon"><i class="{{ $icon }}"></i></span>
                        <span class="hub-copy">
                            <span class="hub-title">{{ $title }}</span>
                            <span class="hub-text">{{ $text }}</span>
                        </span>
                    </a>
                </div>
            @endforeach
        @endrole

        @role('accountant')
            @foreach([
                ['Income categories', 'Groups for other income', 'income_categories.index', 'fa-solid fa-chart-line'],
                ['Expense categories', 'Groups for school spending', 'expense_categories.index', 'fa-solid fa-cart-shopping'],
                ['Chart of accounts', 'Ledger account names', 'accounts.index', 'fa-solid fa-book'],
                ['Fee reminders', 'When overdue fee SMS goes out', 'reminders.edit', 'fa-regular fa-envelope'],
            ] as [$title, $text, $route, $icon])
                <div class="col-md-6 col-xl-4">
                    <a href="{{ route($route) }}" class="hub-card">
                        <span class="hub-icon"><i class="{{ $icon }}"></i></span>
                        <span class="hub-copy">
                            <span class="hub-title">{{ $title }}</span>
                            <span class="hub-text">{{ $text }}</span>
                        </span>
                    </a>
                </div>
            @endforeach
        @endrole
    </div>
</div>

@include('settings._theme')
@endsection
