@php
    $school = auth()->user()->school;
    $role = auth()->user()->role;
    $portal = match ($role) {
        'accountant' => 'Accountant',
        'teacher' => 'Teacher',
        'hr_manager' => 'HR',
        default => auth()->user()->is_headteacher ? 'Headteacher' : 'School admin',
    };
@endphp
<div class="sidebar_blog_1">
    <div class="sidebar_user_info">
        <div class="user_profle_side">
            <div class="user_img">
                @if($school?->logoUrl())
                    <img class="img-responsive" src="{{ $school->logoUrl() }}" alt="{{ $school->school_name }}" />
                @else
                    <span class="school-mark">{{ strtoupper(substr($school->school_name ?? 'S', 0, 1)) }}</span>
                @endif
            </div>
            <div class="user_info">
                <h6>{{ $school->school_name ?? 'School' }}</h6>
                <p>{{ $portal }}</p>
            </div>
        </div>
    </div>
</div>
