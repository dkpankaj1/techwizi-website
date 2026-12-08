<!-- ============================================================
     Canonical shared HEADER — DUPLICATE this fragment into each page <body>.
     Set aria-current="page" on the link matching the current page.
     Keep in sync with index.html. (TASK-002/003 / REQ-063, REQ-064–067, REQ-113)
     TASK-030: < lg shows an optically centred logo + right-side call action;
     the hamburger and side drawer were REMOVED (REQ-118, REQ-119, REQ-131).
     ============================================================ -->
<header class="bg-surface border-b border-border sticky top-0 z-40">
  <div
    class="header-bar mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4"
  >
    <a
      href="{{ route('home') }}"
      class="header-brand flex items-center gap-2 shrink-0"
      aria-label="TechWizi home"
    >
      <img
        src="{{ asset('images/logo.dark.png') }}"
        alt="Wizi"
        width="330"
        height="100"
        class="h-9 w-auto"
      />
    </a>

    <nav aria-label="Primary" class="hidden lg:flex text-sm font-medium">
      <ul class="flex items-center gap-6">
        <li>
          <a href="{{ route('home') }}" class="nav-link" @if (request()->routeIs('home')) aria-current="page" @endif>Home</a>
        </li>
        <li><a href="{{ route('about') }}" class="nav-link" @if (request()->routeIs('about')) aria-current="page" @endif>About</a></li>
        <li class="relative" data-dropdown>
          <div class="flex items-center gap-1">
            <a href="{{ route('services.index') }}" class="nav-link" @if (request()->routeIs('services.*')) aria-current="page" @endif>Services</a>
            <button
              type="button"
              class="nav-caret"
              aria-expanded="false"
              aria-controls="services-menu"
              aria-label="Toggle services submenu"
              data-dropdown-toggle
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="14"
                height="14"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
              >
                <polyline points="6 9 12 15 18 9"></polyline>
              </svg>
            </button>
          </div>
          <ul id="services-menu" class="dropdown-menu" role="menu" hidden>
            <li role="none">
              <a role="menuitem" href="{{ route('services.index') }}" class="dropdown-link"
                >All Services</a
              >
            </li>
            <li role="none">
              <a
                role="menuitem"
                href="{{ route('services.show', 'web-development') }}"
                class="dropdown-link"
                >Web Development</a
              >
            </li>
            <li role="none">
              <a
                role="menuitem"
                href="{{ route('services.show', 'custom-software-development') }}"
                class="dropdown-link"
                >Custom Software Development</a
              >
            </li>
            <li role="none">
              <a
                role="menuitem"
                href="{{ route('services.show', 'mobile-app-development') }}"
                class="dropdown-link"
                >Mobile App Development</a
              >
            </li>
            <li role="none">
              <a
                role="menuitem"
                href="{{ route('services.show', 'cctv-security-solutions') }}"
                class="dropdown-link"
                >CCTV &amp; Security Solutions</a
              >
            </li>
            <li role="none">
              <a
                role="menuitem"
                href="{{ route('services.show', 'it-solutions') }}"
                class="dropdown-link"
                >IT Solutions</a
              >
            </li>
          </ul>
        </li>
        <li class="relative" data-dropdown>
          <div class="flex items-center gap-1">
            <a href="{{ route('projects.index') }}" class="nav-link" @if (request()->routeIs('projects.*')) aria-current="page" @endif>Projects</a>
            <button
              type="button"
              class="nav-caret"
              aria-expanded="false"
              aria-controls="projects-menu"
              aria-label="Toggle projects submenu"
              data-dropdown-toggle
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                width="14"
                height="14"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
              >
                <polyline points="6 9 12 15 18 9"></polyline>
              </svg>
            </button>
          </div>
          <ul id="projects-menu" class="dropdown-menu" role="menu" hidden>
            <li role="none">
              <a role="menuitem" href="{{ route('projects.index') }}" class="dropdown-link"
                >All Projects</a
              >
            </li>
            <li role="none">
              <a role="menuitem" href="{{ route('projects.index') }}" class="dropdown-link"
                >Web Development</a
              >
            </li>
            <li role="none">
              <a role="menuitem" href="{{ route('projects.index') }}" class="dropdown-link"
                >Custom Software Development</a
              >
            </li>
            <li role="none">
              <a role="menuitem" href="{{ route('projects.index') }}" class="dropdown-link"
                >Mobile App Development</a
              >
            </li>
            <li role="none">
              <a role="menuitem" href="{{ route('projects.index') }}" class="dropdown-link"
                >CCTV &amp; Security Solutions</a
              >
            </li>
            <li role="none">
              <a role="menuitem" href="{{ route('projects.index') }}" class="dropdown-link"
                >IT Solutions</a
              >
            </li>
          </ul>
        </li>
        <li><a href="{{ route('testimonials') }}" class="nav-link" @if (request()->routeIs('testimonials')) aria-current="page" @endif>Testimonials</a></li>
        <li><a href="{{ route('contact') }}" class="nav-link" @if (request()->routeIs('contact')) aria-current="page" @endif>Contact</a></li>
      </ul>
    </nav>

    <a
      href="{{ route('contact') }}"
      class="hidden lg:inline-flex items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-ink shadow-sm hover:bg-primary-dark"
    >
      Get a Quote
    </a>

    <!-- Mobile call action (TASK-030 / REQ-131). Hamburger + side drawer removed (REQ-119). -->
    <a
      href="tel:"
      class="mobile-call lg:hidden ml-auto"
      data-site-href="phone"
      aria-label="Call us"
    >
      <svg
        xmlns="http://www.w3.org/2000/svg"
        width="22"
        height="22"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
        aria-hidden="true"
      >
        <path
          d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.9a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.9.3 1.9.6 2.9.7a2 2 0 0 1 1.7 2Z"
        />
      </svg>
    </a>
  </div>
</header>
