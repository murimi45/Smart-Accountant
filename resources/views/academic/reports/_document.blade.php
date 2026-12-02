<div class="report-sheet">
    <table class="letterhead">
        <tr>
            <td class="logo-cell">
                @if(!empty($document['school']['logo']))
                    <img class="school-logo" src="{{ $document['school']['logo'] }}" alt="">
                @else
                    <div class="logo-mark">{{ strtoupper(substr($document['school']['name'], 0, 1)) }}</div>
                @endif
            </td>
            <td class="letterhead-center">
                <div class="report-school">{{ $document['school']['name'] }}</div>
                @if(!empty($document['school']['motto']))
                    <div class="report-motto">{{ $document['school']['motto'] }}</div>
                @endif
                <div class="report-contact">
                    {{ $document['school']['address'] }}
                    @if(!empty($document['school']['phone'])) · {{ $document['school']['phone'] }} @endif
                    @if(!empty($document['school']['email'])) · {{ $document['school']['email'] }} @endif
                </div>
            </td>
            <td class="term-badge">
                <div class="badge-label">Report card</div>
                <div>{{ $document['year'] }}</div>
                <div>{{ $document['term'] }}</div>
            </td>
        </tr>
    </table>

    <div class="report-title">Learner report card</div>
    <div class="report-meta">{{ $document['status'] }}@if(!empty($document['version'])) · version {{ $document['version'] }}@endif @if(!empty($document['published_on'])) · {{ $document['published_on'] }}@endif</div>

    <table class="report-identity">
        <tr>
            <td><span class="identity-label">Learner</span>{{ $document['learner'] }}</td>
            <td><span class="identity-label">Admission</span>{{ $document['admission'] }}</td>
            <td><span class="identity-label">Class</span>{{ $document['class'] }}</td>
        </tr>
    </table>

    <table class="report-results">
        <thead>
            <tr>
                <th>Learning area</th>
                @if($document['show_scores'])<th>Score</th>@endif
                @if($document['show_grades'])<th>{{ $document['grade_heading'] }}</th>@endif
                @if($document['show_positions'])<th>Position</th>@endif
                @if($document['show_comments'])<th>Comment</th>@endif
            </tr>
        </thead>
        <tbody>
            @forelse($document['subjects'] as $subject)
                <tr>
                    <td>
                        {{ $subject['name'] }}
                        @if(!empty($subject['detail']))<div class="report-detail">{{ $subject['detail'] }}</div>@endif
                    </td>
                    @if($document['show_scores'])<td>{{ $subject['score'] }}</td>@endif
                    @if($document['show_grades'])<td>{{ $subject['grade'] }}</td>@endif
                    @if($document['show_positions'])<td>{{ $subject['position'] ?? '—' }}</td>@endif
                    @if($document['show_comments'])<td>{{ $subject['comment'] ?: '—' }}</td>@endif
                </tr>
            @empty
                <tr>
                    <td colspan="5">No approved results for this term yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="report-summary">
        <tr>
            <td><span class="identity-label">Mean</span>{{ $document['mean'] !== null ? \App\Models\ExamResult::formatNumber($document['mean']).'%' : '—' }}</td>
            @if($document['show_attendance'])
                <td><span class="identity-label">Attendance</span>{{ $document['attendance'] }}</td>
            @endif
            <td><span class="identity-label">Next term opens</span>{{ $document['next_term'] }}</td>
        </tr>
    </table>

    @if($document['show_comments'])
        <table class="report-comments">
            <tr>
                <td>
                    <span class="comment-label">{{ $document['class_teacher_label'] }}</span>
                    {{ $document['class_teacher_comment'] ?: '—' }}
                </td>
                <td>
                    <span class="comment-label">{{ $document['headteacher_label'] }}@if(!empty($document['headteacher_name'])) · {{ $document['headteacher_name'] }}@endif</span>
                    {{ $document['headteacher_comment'] ?: '—' }}
                </td>
            </tr>
        </table>
    @endif

    @if(!empty($document['fee_line']))
        <p><strong>{{ $document['fee_line'] }}</strong></p>
    @endif
    @if(!empty($document['fee_warning']))
        <p class="report-warning">{{ $document['fee_warning'] }}</p>
    @endif

    <table class="report-sign">
        <tr>
            <td>
                {{ $document['class_teacher_label'] }}
                <span class="report-line"></span>
            </td>
            <td>
                {{ $document['headteacher_label'] }}
                <span class="report-line"></span>
                @if(!empty($document['headteacher_name']))
                    <span class="sign-name">{{ $document['headteacher_name'] }}</span>
                @endif
            </td>
        </tr>
    </table>
</div>
