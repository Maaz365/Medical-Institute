<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') | Medical Institute</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- dark mood CSS -->
    <link rel="stylesheet" href="{{ asset('css/dark-mood.css') }}">

    <!-- Admin CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin/admin.css') }}">
    <!-- Applications CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin/application.css') }}">
    <!-- Programs CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin/programs.css') }}">
    <!-- news CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin/news.css') }}">
    {{-- students CSS --}}
    <link rel="stylesheet" href="{{ asset('css/admin/students.css') }}">
    {{-- settings CSS --}}
    <link rel="stylesheet" href="{{ asset('css/admin/settings.css') }}">

    {{-- student dashboard CSS --}}
    <link rel="stylesheet" href="{{ asset('css/student/dashboard.css') }}">
    {{-- student my-profile CSS --}}
    <link rel="stylesheet" href="{{ asset('css/student/my-profile.css') }}">
    {{-- student my-program CSS --}}
    <link rel="stylesheet" href="{{ asset('css/student/my-program.css') }}">
    {{-- student change-password CSS --}}
    <link rel="stylesheet" href="{{ asset('css/student/change-password.css') }}">
    {{-- student announcements CSS --}}
    <link rel="stylesheet" href="{{ asset('css/student/announcements.css') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

</head>

<body>

    @include('partials.' . auth()->user()->role . '.sidebar')

    <div id="sidebar-overlay"></div>

    <div id="main-content">

        @include('partials.shared.navbar')

        <main class="content-wrapper">

            @yield('content')

        </main>

        @include('partials.shared.footer')

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            const toggle = document.getElementById("dark-toggle");
            const icon = toggle.querySelector("i");

            // Load saved theme
            if (localStorage.getItem("theme") === "dark") {
                document.body.classList.add("dark-mode");
                icon.classList.remove("fa-moon");
                icon.classList.add("fa-sun");
            }

            toggle.addEventListener("click", function () {

                document.body.classList.toggle("dark-mode");

                if (document.body.classList.contains("dark-mode")) {

                    localStorage.setItem("theme", "dark");

                    icon.classList.remove("fa-moon");
                    icon.classList.add("fa-sun");

                } else {

                    localStorage.setItem("theme", "light");

                    icon.classList.remove("fa-sun");
                    icon.classList.add("fa-moon");

                }

            });

        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/admin.js') }}"></script>
    @stack('scripts')

</body>

</html>