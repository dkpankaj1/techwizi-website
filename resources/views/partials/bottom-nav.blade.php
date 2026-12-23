<!-- ============================================================
     Canonical shared MOBILE BOTTOM NAV — DUPLICATE this fragment before </body>.
     Set aria-current="page" on the link matching the current page.
     Keep in sync with index.html. (TASK-003 / REQ-074)
     Hidden ≥lg via the `lg:hidden` class.
     TASK-031: the Services and Projects items are upgraded by main.js into
     bottom-sheet dialog triggers (REQ-120/121). They stay real links, so with JS
     disabled they simply navigate to the listing page (EC-21).
     ============================================================ -->
<nav aria-label="Mobile bottom navigation" class="bottom-nav lg:hidden">
    <ul class="bottom-nav-list">
        <li>
            <a href="{{ route('home') }}" class="bottom-nav-link"
                @if (request()->routeIs('home')) aria-current="page" @endif>
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M3 10.5 12 3l9 7.5" />
                    <path d="M5 9.5V21h14V9.5" />
                </svg>
                <span>Home</span>
            </a>
        </li>
        <li>
            <a href="{{ route('services.index') }}" class="bottom-nav-link"
                @if (request()->routeIs('services.*')) aria-current="page" @endif data-sheet-menu="services">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <rect x="3" y="3" width="7" height="7" />
                    <rect x="14" y="3" width="7" height="7" />
                    <rect x="3" y="14" width="7" height="7" />
                    <rect x="14" y="14" width="7" height="7" />
                </svg>
                <span>Services</span>
            </a>
        </li>
        <li>
            <a href="{{ route('projects.index') }}" class="bottom-nav-link"
                @if (request()->routeIs('projects.*')) aria-current="page" @endif data-sheet-menu="projects">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <rect x="3" y="7" width="18" height="13" rx="2" />
                    <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                </svg>
                <span>Projects</span>
            </a>
        </li>
        <li>
            <a href="{{ route('about') }}" class="bottom-nav-link"
                @if (request()->routeIs('about') || request()->routeIs('testimonials')) aria-current="page" @endif data-sheet-menu="more"
                data-sheet-about="{{ route('about') }}" data-sheet-testimonials="{{ route('testimonials') }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <line x1="12" y1="11" x2="12" y2="16" />
                    <line x1="12" y1="8" x2="12" y2="8" />
                </svg>
                <span>More</span>
            </a>
        </li>
        <li>
            <a href="{{ route('contact') }}" class="bottom-nav-link"
                @if (request()->routeIs('contact')) aria-current="page" @endif>
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <rect x="3" y="5" width="18" height="14" rx="2" />
                    <path d="m3 7 9 6 9-6" />
                </svg>
                <span>Contact</span>
            </a>
        </li>
    </ul>
</nav>
