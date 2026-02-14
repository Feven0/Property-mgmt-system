<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Building Managment</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="{{asset('assets/style.css')}}" rel="stylesheet">
    <link id="pagestyle" href="{{ asset('assets/css/select2.min.css') }}" rel="stylesheet" />
    <link id="pagestyle" href="{{ asset('assets/css/jquery-ui.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

</head>

<body>
    <header id="header">
        <img src="{{ asset('images/logo.png') }}" alt="Logo">
        <div class="nav-links">
            <div class="admin-section">
            <p class="admin"> 
    {{ auth()->user()->name ?? 'Guest' }}
</p>
                <img src="{{ asset('images/adminicon.jpeg') }}" alt="Profile" class="profile-pic">
            </div>
        </div>
        
    </header>
    <div id="app">

 @if (auth()->user())
        @include('layouts.partials.sidenav')
        @endif  
                <main class="py-4" id="main">
            @if (session('success'))
            <span class="m-1 text-white" id="session">
                <div class="alert bg-success">
                    {{ session('success') }}
                </div>
            </span>
        @elseif(session('error'))
            <span class="m-1" id="session">
                <div class="alert bg-danger">
                    {{ session('error') }}
                </div>
            </span>
        @endif
            @yield('content')
        </main>
    </div>
    <script>
        const sidebar = document.querySelector('.sidebar');
        const collapseBtn = document.getElementById('collapse-btn');

        collapseBtn.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
        });

    document.querySelectorAll('.collapsible').forEach(item => {
    item.addEventListener('click', event => {
        const submenu = item.nextElementSibling;
        submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
        const arrow = item.querySelector('.arrow i');
        arrow.classList.toggle('fa-chevron-down');
        arrow.classList.toggle('fa-chevron-up');
    });
});

    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-ui.min.js') }}"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/moment/min/moment.min.js"></script>

    <script>
        $(document).ready(function() {
            setTimeout(() => {
                $('#session').hide();
            }, 3000);
        });
    </script>
    <script src="{{ asset('assets/js/select2.full.js') }}"></script>

    @stack('scripts')

</body>

</html>