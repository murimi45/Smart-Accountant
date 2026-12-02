<div class="sidebar_blog_2">
    <h4>School</h4>
    <ul class="list-unstyled components">
        <li>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa fa-tachometer"></i>
                <span>Home</span>
            </a>
        </li>
        <li>
            <a href="{{ route('listStudents') }}" class="{{ request()->is('student*', 'teachers*', 'admins*', 'accountants*') ? 'active' : '' }}">
                <i class="fa fa-users"></i>
                <span>Users</span>
            </a>
        </li>
        <li>
            <a href="{{ route('academic.hub') }}" class="{{ request()->routeIs('academic.hub') || request()->is('academic/*') || request()->routeIs('subjects.*', 'exams.*', 'results.*', 'reports.*', 'attendance.index', 'grading-schemes.*') ? 'active' : '' }}">
                <i class="fa fa-graduation-cap"></i>
                <span>Academics</span>
            </a>
        </li>
        @module('accountant')
            <li>
                <a href="{{ route('invoices.index') }}" class="{{ request()->is('invoices*') ? 'active' : '' }}">
                    <i class="fa fa-credit-card-alt"></i>
                    <span>Finance</span>
                </a>
            </li>
        @endmodule
        <li>
            <a href="{{ route('settings.index') }}" class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <i class="fa fa-cog"></i>
                <span>Settings</span>
            </a>
        </li>
    </ul>
</div>
