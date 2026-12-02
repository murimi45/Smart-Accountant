@include('layouts.header')
<body class="dashboard">
<div class="full_container">
    <div class="inner_container">

        <nav id="sidebar">
            @include('layouts.partials.sidebar.brand')

            @if(auth()->user()->hasRole('admin', 'superadmin'))
                @include('layouts.partials.sidebar.admin')
            @elseif(auth()->user()->isAccountant())
                @include('layouts.partials.sidebar.accountant')
            @elseif(auth()->user()->isHrManager())
                @include('layouts.partials.sidebar.hr')
            @endif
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
