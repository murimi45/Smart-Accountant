{{-- Grading & analysis navigation --}}
<ul class="nav nav-pills exam-nav flex-wrap gap-2 mb-4">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('results.index', 'results.class', 'results.subject', 'teacher.results.index', 'teacher.results.class', 'teacher.results.subject') ? 'active' : '' }}"
           href="{{ route($routes['index'], ['academic_year_id' => $yearId, 'term_id' => $termId]) }}">
            <i class="fa fa-bar-chart me-2"></i>Analysis
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('results.missing', 'teacher.results.missing') ? 'active' : '' }}"
           href="{{ route($routes['missing'], ['academic_year_id' => $yearId, 'term_id' => $termId]) }}">
            <i class="fa fa-user-times me-2"></i>Missing marks
        </a>
    </li>
    @if($routes['recalculate'])
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('grading-schemes.*') ? 'active' : '' }}"
               href="{{ route('grading-schemes.index') }}">
                <i class="fa fa-sliders me-2"></i>Grading schemes
            </a>
        </li>
    @endif
</ul>
