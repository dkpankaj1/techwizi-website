<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'TechWizi — Web, Software & IT Solutions')</title>
    <meta name="description" content="@yield('description', 'TechWizi delivers web development, custom software, mobile apps, CCTV & security and IT solutions. Explore our services and get in touch.')" />
    <meta name="theme-color" content="#f97316" />
    <!-- iOS standalone PWA: launch full-screen without the Safari URL bar -->
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="default" />
    <meta name="apple-mobile-web-app-title" content="Wizi" />
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/icons/favicon-32x32.png') }}" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/icons/favicon-16x16.png') }}" />
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/icons/favicon-96x96.png') }}" />
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}" />
    <link rel="apple-touch-icon" href="{{ asset('images/icons/apple-touch-icon.png') }}" />

    <!-- Open Graph -->
    <meta property="og:title" content="@yield('og_title', 'TechWizi — Web, Software & IT Solutions')" />
    <meta property="og:description" content="@yield('og_description', 'TechWizi delivers web, software, mobile and IT solutions.')" />
    <meta property="og:type" content="@yield('og_type', 'website')" />
    <meta property="og:image" content="{{ asset('images/logo.dark.png') }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <link rel="canonical" href="{{ url()->current() }}" />
    <!-- Fonts: Poppins (headings) + Inter (body) -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap"
        rel="stylesheet" />

    <!-- Tailwind CSS (Play CDN — no build toolchain; production CSS compiled later, REQ-082) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#f97316',
                            dark: '#ea580c',
                            darker: '#c2410c',
                            light: '#ffedd5',
                        },
                        ink: '#0f172a',
                        slate: '#334155',
                        muted: '#64748b',
                        border: '#e2e8f0',
                        cloud: '#f8fafc',
                        surface: '#ffffff',
                        bg: '#f8fafc',
                        success: '#16a34a',
                        error: '#dc2626',
                        warning: '#d97706',
                        info: '#0891b2',
                    },
                    fontFamily: {
                        heading: ['Poppins', 'system-ui', 'sans-serif'],
                        body: ['Inter', 'system-ui', 'sans-serif'],
                    },
                },
            },
        };
    </script>

    <!-- Base styles & design tokens -->
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
    <script>
        document.documentElement.classList.add('js');
    </script>
    @stack('head')
</head>

<body class="bg-bg text-ink font-body">
    <a class="skip-link" href="#main">Skip to content</a>

    @include('partials.header')

    @yield('content')

    @include('partials.footer')

    @include('partials.bottom-nav')

    <x-chat-widget />

    <script src="{{ asset('assets/js/site-config.js') }}" defer></script>
    <script src="{{ asset('assets/js/main.js') }}" defer></script>
    <script src="{{ asset('assets/js/chat.js') }}" defer></script>
    <script>
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>
    @stack('scripts')
</body>

</html>
