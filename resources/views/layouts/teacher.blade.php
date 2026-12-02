@include('layouts.header')
<body class="dashboard">
<div class="full_container">
    <div class="inner_container">

        <nav id="sidebar">
            <div class="sidebar_blog_1">
                <div class="sidebar_user_info">
                    <div class="user_profle_side">
                        <div class="user_img">
                            <img class="img-responsive" src="{{ asset('images/layout_img/user_img.jpg') }}" alt="User" />
                        </div>
                        <div class="user_info">
                            <h6>{{ auth()->user()->school->school_name }}</h6>
                            <p><span class="online_animation"></span> Teachers Portal</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="sidebar_blog_2">
                <h4>Teaching</h4>
                <ul class="list-unstyled components">
                    <li>
                        <a href="{{ route('teacher.dashboard') }}"
                           class="{{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                            <i class="fa fa-tachometer blue_color"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('teacher.my-classes') }}"
                           class="{{ request()->routeIs('teacher.my-classes') ? 'active' : '' }}">
                            <i class="fa fa-chalkboard-teacher purple_color"></i>
                            <span>My Classes & Subjects</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('teacher.exams') }}"
                           class="{{ request()->routeIs('teacher.exams') ? 'active' : '' }}">
                            <i class="fa fa-file-text-o orange_color"></i>
                            <span>Exams</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('teacher.marks.index') }}"
                           class="{{ request()->routeIs('teacher.marks.*') ? 'active' : '' }}">
                            <i class="fa fa-pencil blue_color"></i>
                            <span>Marks</span>
                        </a>
                    </li>

                    <li>
                        <form id="logout-form" action="{{ route('logout.and.login') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-link text-start" style="color: #fff; text-decoration: none; padding-left: 20px;">
                                <i class="fa fa-sign-out red_color"></i>
                                <span>Logout & Login</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <div id="content">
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
