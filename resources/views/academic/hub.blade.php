@extends('layouts.app')
@section('main')

<div class="main-wrapper academics-page">
    <div class="page-header mb-4">
        <h4 class="mb-1">Academics</h4>
        <p class="mb-0">Subjects, exams, results, report cards and the attendance register</p>
    </div>

    <div class="row g-3">
        @foreach([
            ['Subjects & classes', 'Learning areas, class offerings and who teaches them', 'subjects.hub', 'fa-solid fa-book'],
            ['Examinations', 'Open exams and the marks window', 'exams.index', 'fa-regular fa-file-lines'],
            ['Grading', 'Marks schemes and CBC levels', 'grading-schemes.index', 'fa-solid fa-signal'],
            ['Results', 'Class, subject and learner performance', 'results.index', 'fa-solid fa-chart-column'],
            ['Report cards', 'Comments, publishing and downloads', 'reports.index', 'fa-solid fa-address-card'],
            ['Attendance', 'Registers for the current term', 'attendance.index', 'fa-regular fa-square-check'],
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
    </div>
</div>

<style>
    body:has(.academics-page) #content,
    body:has(.academics-page) .midde_cont {
        background: #F8FAF8;
    }

    .academics-page {
        --ac-primary: #79c347;
        --ac-ink: #3f7d16;
        --ac-navy: #1E293B;
        --ac-text: #1F2937;
        --ac-muted: #64748B;
        --ac-border: #E2E8E2;
        --ac-sage: #DCFCE7;
        color: var(--ac-text);
    }

    .academics-page .page-header h4 {
        color: var(--ac-text);
        font-weight: 600;
        letter-spacing: -0.02em;
    }

    .academics-page .page-header p {
        color: var(--ac-muted);
    }

    .academics-page .hub-card {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        height: 100%;
        margin: 0;
        padding: 20px 22px;
        background: #FFFFFF;
        border: 1px solid var(--ac-border);
        border-radius: 12px;
        box-shadow: none;
        color: inherit;
        text-decoration: none;
    }

    .academics-page .hub-card:hover {
        border-color: var(--ac-primary);
        color: inherit;
    }

    .academics-page .hub-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: #F8FAF8;
        border: 1px solid var(--ac-border);
        color: var(--ac-navy);
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        font-size: 16px;
    }

    .academics-page .hub-card:hover .hub-icon {
        background: var(--ac-sage);
        border-color: transparent;
        color: var(--ac-ink);
    }

    .academics-page .hub-copy {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }

    .academics-page .hub-title {
        color: var(--ac-navy);
        font-size: 16px;
        font-weight: 600;
        line-height: 1.3;
    }

    .academics-page .hub-text {
        color: var(--ac-muted);
        font-size: 14px;
        line-height: 1.45;
    }
</style>
@endsection
