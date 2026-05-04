<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Asyam Putra — Software Engineer')</title>
    <meta name="description" content="@yield('description', 'Portfolio pribadi Asyam Putra, Software Engineer berbasis di Indonesia.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Mono:wght@400;500&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('home') }}" class="nav-logo">AP.</a>
        <div class="nav-links">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">work</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">about</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">contact</a>
            <a href="{{route('project')}}" class="{{ request()->routeIs('project') ? 'active' : '' }}">project</a>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <span class="footer-copy">&copy; {{ date('Y') }} Asyam Putra</span>
        <div class="footer-links">
            <a href="https://github.com/SamuelHyden" target="_blank">GitHub</a>
            <a href="https://www.linkedin.com/in/sam-resistor-1262aa221/" target="_blank">LinkedIn</a>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>