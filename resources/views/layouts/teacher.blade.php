@include('layouts.header')
<body class="dashboard">
<div class="full_container">
    <div class="inner_container">

        <nav id="sidebar">
            @include('layouts.partials.sidebar.brand')

            <div class="sidebar_blog_2">
                <h4>Teaching</h4>
                <ul class="list-unstyled components">
                    <li>
                        <a href="{{ route('teacher.dashboard') }}"
                           class="{{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                            <i class="fa-solid fa-gauge"></i>
                            <span>Home</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('teacher.my-classes') }}"
                           class="{{ request()->routeIs('teacher.my-classes') ? 'active' : '' }}">
                            <i class="fa-solid fa-chalkboard-user"></i>
                            <span>My classes</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('teacher.marks.index') }}"
                           class="{{ request()->routeIs('teacher.marks.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-pencil"></i>
                            <span>Marks</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('teacher.attendance.index') }}"
                           class="{{ request()->routeIs('teacher.attendance.*') ? 'active' : '' }}">
                            <i class="fa-regular fa-square-check"></i>
                            <span>Attendance</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('teacher.reports.index') }}"
                           class="{{ request()->routeIs('teacher.reports.*') ? 'active' : '' }}">
                            <i class="fa-regular fa-file-lines"></i>
                            <span>Reports</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <div id="content">
            @include('layouts.partials.topbar')
            <div class="midde_cont">
                @yield('main')
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/dashboard.js"></script>
@livewireScripts
</body>
</html>
