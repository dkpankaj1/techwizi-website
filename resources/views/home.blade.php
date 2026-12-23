@extends('layouts.app')

@section('title', 'TechWizi — Web, Software &amp; IT Solutions')
@section('description',
    'TechWizi delivers web development, custom software, mobile apps, CCTV &amp; security and IT
    solutions. Explore our services and get in touch.')
@section('og_title', 'TechWizi — Web, Software &amp; IT Solutions')
@section('og_description', 'TechWizi delivers web, software, mobile and IT solutions.')
@section('og_type', 'website')

@section('content')
    <main id="main" data-animate>

        <!-- ===== Hero (TASK-005, REQ-001) ===== -->
        <section class="relative overflow-hidden bg-ink text-white" aria-labelledby="hero-title">
            <div class="hero-grid pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="hero-orb pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-primary/25 blur-3xl"
                aria-hidden="true"></div>
            <div class="hero-orb pointer-events-none absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-primary-darker/40 blur-3xl"
                aria-hidden="true"></div>

            <div
                class="relative mx-auto grid max-w-7xl gap-10 px-4 py-8 sm:px-6 sm:py-12 lg:grid-cols-2 lg:items-center lg:px-8">
                <div>
                    <p class="hero-in inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-orange-100"
                        style="--hero-delay: 60ms">
                        <span class="h-1.5 w-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                        Web · Software · IT Solutions
                    </p>
                    <h1 id="hero-title"
                        class="hero-in mt-4 text-3xl font-bold leading-[1.1] tracking-tight sm:text-4xl lg:text-5xl"
                        style="--hero-delay: 140ms">
                        Empowering businesses with
                        <span class="text-primary">smart technology</span> solutions
                    </h1>
                    <p class="hero-in mt-4 max-w-xl text-base text-orange-100/80 sm:text-lg" style="--hero-delay: 220ms">
                        TechWizi builds web platforms, custom software, mobile apps and
                        secure IT infrastructure that help your business grow with
                        confidence.
                    </p>
                    <div class="hero-in mt-6 flex flex-col gap-3 sm:flex-row" style="--hero-delay: 300ms">
                        <a href="{{ route('contact') }}"
                            class="btn btn-lg bg-primary text-ink shadow-lg hover:bg-primary-dark">Request a service</a>
                        <a href="{{ route('services.index') }}"
                            class="btn btn-lg border border-white/25 bg-white/5 text-white hover:bg-white/10">Explore
                            services →</a>
                    </div>
                    <ul class="hero-in mt-6 flex flex-wrap gap-x-6 gap-y-3 text-sm text-orange-100/90"
                        style="--hero-delay: 380ms">
                        <li class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            10+ years of experience
                        </li>
                        <li class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            50+ projects delivered
                        </li>
                        <li class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            Dedicated long-term support
                        </li>
                    </ul>
                </div>

                <div class="hero-in relative lg:block" style="--hero-delay: 220ms">
                    <div class="absolute -inset-4 rounded-3xl border border-white/10" aria-hidden="true"></div>
                    <div class="relative rounded-2xl border border-white/15 bg-white/5 p-2 shadow-2xl">
                        <picture>
                            <source media="(max-width: 1023px)"
                                srcset="{{ asset('images/hero/hero-banner-mobile.webp') }}" />
                            <img src="{{ asset('images/hero/hero-banner.webp') }}"
                                alt="TechWizi delivering technology solutions" width="1672" height="941"
                                class="aspect-4/5 w-full rounded-xl object-cover lg:aspect-video" fetchpriority="high"
                                decoding="async" loading="eager" />
                        </picture>
                    </div>
                    <div
                        class="hero-float absolute -bottom-6 -left-6 hidden rounded-xl border border-white/15 bg-ink/90 px-5 py-4 shadow-xl backdrop-blur lg:block">
                        <p class="font-heading text-2xl font-bold text-white">
                            50<span class="text-primary">+</span>
                        </p>
                        <p class="text-xs text-orange-100/80">Projects delivered</p>
                    </div>
                    <div class="hero-float absolute -right-4 top-8 hidden rounded-xl bg-primary px-4 py-3 text-ink shadow-xl lg:block"
                        style="--float-delay: 2s">
                        <p class="font-heading text-white text-xl font-bold">50+</p>
                        <p class="text-xs text-white font-medium">Happy clients</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== Overview (TASK-005, REQ-002) ===== -->
        <section class="bg-surface" aria-labelledby="overview-title">
            <div
                class="mx-auto grid max-w-7xl gap-12 px-4 py-16 sm:px-6 sm:py-24 lg:grid-cols-2 lg:items-center lg:gap-16 lg:px-8">
                <div data-reveal>
                    <p class="section-eyebrow">Who we are</p>
                    <h2 id="overview-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        A technology partner built on reliability and results
                    </h2>
                    <p class="mt-5 text-base text-slate sm:text-lg">
                        For over a decade, TechWizi has helped startups and established
                        businesses design, build and maintain digital products. We pair
                        engineering excellence with practical business insight.
                    </p>
                    <p class="mt-4 text-slate">
                        From the first line of code to long-term support, we focus on
                        outcomes that move your business forward.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        <a href="{{ route('about') }}" class="btn btn-primary">Learn more about us →</a>
                        <a href="{{ route('projects.index') }}" class="btn btn-ghost">See our work</a>
                    </div>
                </div>

                <div class="relative" data-reveal style="--reveal-delay: 120ms">
                    <div class="pointer-events-none absolute -bottom-5 -right-5 hidden h-full w-full rounded-3xl border-2 border-primary/25 sm:block"
                        aria-hidden="true"></div>
                    <div class="relative grid grid-cols-2 gap-4">
                        <img src="{{ asset('images/about/overview-team.webp') }}" alt="TechWizi engineers collaborating"
                            width="300" height="220" class="col-span-2 h-52 w-full rounded-2xl object-cover sm:h-64"
                            loading="lazy" />
                        <img src="{{ asset('images/about/overview-office.webp') }}" alt="TechWizi office" width="300"
                            height="220" class="h-36 w-full rounded-2xl object-cover sm:h-44" loading="lazy" />
                        <img src="{{ asset('images/about/overview-projects.webp') }}"
                            alt="TechWizi project dashboard displayed on a laptop and tablet" width="300"
                            height="220" class="h-36 w-full rounded-2xl object-cover sm:h-44" loading="lazy" />
                    </div>
                    <div
                        class="absolute -bottom-6 left-5 flex items-center gap-3 rounded-xl border border-border bg-surface px-4 py-3 shadow-lg">
                        <span
                            class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary-light text-primary-darker"
                            aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                        </span>
                        <span>
                            <span class="block font-heading text-lg font-bold text-ink">5+ years</span>
                            <span class="block text-xs text-muted">Delivering measurable results</span>
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== Why choose us (TASK-005, REQ-005) ===== -->
        <section class="relative overflow-hidden border-y border-orange-100 bg-primary-light/60"
            aria-labelledby="why-title">
            <div class="dot-grid pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div
                class="relative mx-auto grid max-w-7xl gap-10 px-4 py-16 sm:px-6 sm:py-24 lg:grid-cols-12 lg:items-start lg:gap-14 lg:px-8">
                <div class="lg:col-span-5" data-reveal>
                    <p class="section-eyebrow">Why Wizi</p>
                    <h2 id="why-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        Why choose Wizi
                    </h2>
                    <p class="mt-4 text-base text-slate sm:text-lg">
                        Practical engineering, transparent communication and a genuine
                        commitment to your success.
                    </p>
                    <a href="{{ route('about') }}" class="btn btn-secondary mt-7">Meet the team →</a>
                </div>
                <div class="grid gap-4 lg:col-span-7" data-reveal-group>
                    <div
                        class="flex gap-5 rounded-2xl border border-orange-100 bg-surface p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-md">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-primary-light text-primary-darker"
                            aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-baseline gap-3">
                                <span class="font-heading text-xs font-bold tracking-widest text-primary-darker"
                                    aria-hidden="true">01</span>
                                <h3 class="font-heading text-lg font-semibold text-ink">
                                    Proven expertise
                                </h3>
                            </div>
                            <p class="mt-2 text-sm text-slate">
                                A seasoned team delivering web, software and IT solutions
                                across industries.
                            </p>
                        </div>
                    </div>
                    <div
                        class="flex gap-5 rounded-2xl border border-orange-100 bg-surface p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-md">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-primary-light text-primary-darker"
                            aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"></circle>
                                <polyline points="12 7 12 12 16 14"></polyline>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-baseline gap-3">
                                <span class="font-heading text-xs font-bold tracking-widest text-primary-darker"
                                    aria-hidden="true">02</span>
                                <h3 class="font-heading text-lg font-semibold text-ink">
                                    On-time delivery
                                </h3>
                            </div>
                            <p class="mt-2 text-sm text-slate">
                                Clear milestones and disciplined delivery so your projects
                                launch when promised.
                            </p>
                        </div>
                    </div>
                    <div
                        class="flex gap-5 rounded-2xl border border-orange-100 bg-surface p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-md">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-primary-light text-primary-darker"
                            aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M3 12a9 9 0 0 1 18 0v4a2 2 0 0 1-2 2h-2"></path>
                                <path d="M3 16a2 2 0 0 0 2 2h2v-5H5a2 2 0 0 0-2 2z"></path>
                                <path d="M21 16a2 2 0 0 0-2-2h-2"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-baseline gap-3">
                                <span class="font-heading text-xs font-bold tracking-widest text-primary-darker"
                                    aria-hidden="true">03</span>
                                <h3 class="font-heading text-lg font-semibold text-ink">
                                    Dedicated support
                                </h3>
                            </div>
                            <p class="mt-2 text-sm text-slate">
                                Reliable maintenance and responsive support long after
                                go-live.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== How we work (client request 2026-12-13) ===== -->
        <section class="border-y border-border bg-cloud" aria-labelledby="process-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="max-w-2xl" data-reveal>
                    <p class="section-eyebrow">How we work</p>
                    <h2 id="process-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        A clear process from idea to launch
                    </h2>
                    <p class="mt-4 text-base text-slate sm:text-lg">
                        Every project follows the same disciplined path, so you always
                        know what happens next.
                    </p>
                </div>

                <ol class="mt-12 grid gap-10 sm:grid-cols-2 lg:mt-14 lg:grid-cols-4 lg:gap-8" data-reveal-group>
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">01</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">
                            Requirements &amp; discovery
                        </h3>
                        <p class="mt-2 text-sm text-slate">
                            We start by understanding your goals, users and constraints,
                            then agree the scope and success criteria together.
                        </p>
                    </li>
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">02</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">
                            Design &amp; planning
                        </h3>
                        <p class="mt-2 text-sm text-slate">
                            Wireframes, UI direction and technical architecture are agreed
                            before development begins, with clear milestones.
                        </p>
                    </li>
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">03</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">
                            Build &amp; test
                        </h3>
                        <p class="mt-2 text-sm text-slate">
                            We develop in short, reviewable stages and test each feature on
                            real browsers and devices as it lands.
                        </p>
                    </li>
                    <li class="process-step">
                        <span
                            class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full bg-primary font-heading text-lg font-bold text-ink shadow-sm">04</span>
                        <h3 class="mt-5 font-heading text-lg font-semibold text-ink">
                            Launch &amp; support
                        </h3>
                        <p class="mt-2 text-sm text-slate">
                            We deploy, monitor and hand over with documentation, then stay
                            available for maintenance and future improvements.
                        </p>
                    </li>
                </ol>

                <p class="mt-12 text-sm text-slate">
                    Have a project in mind?
                    <a href="{{ route('contact') }}"
                        class="font-semibold text-primary-darker underline underline-offset-4 hover:text-primary-dark">Tell
                        us about it →</a>
                </p>
            </div>
        </section>

        <!-- ===== Featured services (TASK-006, REQ-003) ===== -->
        <section class="bg-surface" aria-labelledby="services-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between" data-reveal>
                    <div>
                        <p class="section-eyebrow">What we do</p>
                        <h2 id="services-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                            Our services
                        </h2>
                        <p class="mt-3 text-base text-slate sm:text-lg">
                            End-to-end technology services tailored to your goals.
                        </p>
                    </div>
                    <a href="{{ route('services.index') }}" class="btn btn-secondary btn-sm self-start sm:self-auto">All
                        services</a>
                </div>

                <ul class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3" data-reveal-group>
                    <li
                        class="group relative flex flex-col overflow-hidden rounded-2xl border border-border bg-surface p-6 shadow-sm transition hover:-translate-y-1 hover:border-primary/40 hover:shadow-lg">
                        <span
                            class="pointer-events-none absolute right-6 top-5 select-none font-heading text-5xl font-bold text-border"
                            aria-hidden="true">01</span>
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary text-ink shadow-sm"
                            aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <polyline points="16 18 22 12 16 6"></polyline>
                                <polyline points="8 6 2 12 8 18"></polyline>
                            </svg>
                        </span>
                        <h3 class="mt-5 font-heading text-xl font-semibold text-ink">
                            Web Development
                        </h3>
                        <p class="mt-2 text-sm text-slate">
                            Fast, responsive websites and web apps built with modern
                            standards.
                        </p>
                        <a href="{{ route('services.show', 'web-development') }}"
                            class="mt-6 inline-flex items-center gap-1 border-t border-border pt-4 text-sm font-semibold text-primary-darker hover:text-primary-dark">View
                            details <span aria-hidden="true">→</span></a>
                    </li>
                    <li
                        class="group relative flex flex-col overflow-hidden rounded-2xl border border-border bg-surface p-6 shadow-sm transition hover:-translate-y-1 hover:border-primary/40 hover:shadow-lg">
                        <span
                            class="pointer-events-none absolute right-6 top-5 select-none font-heading text-5xl font-bold text-border"
                            aria-hidden="true">02</span>
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary text-ink shadow-sm"
                            aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                                <polyline points="2 17 12 22 22 17"></polyline>
                                <polyline points="2 12 12 17 22 12"></polyline>
                            </svg>
                        </span>
                        <h3 class="mt-5 font-heading text-xl font-semibold text-ink">
                            Custom Software Development
                        </h3>
                        <p class="mt-2 text-sm text-slate">
                            Tailored software systems that streamline and scale your
                            operations.
                        </p>
                        <a href="{{ route('services.show', 'custom-software-development') }}"
                            class="mt-6 inline-flex items-center gap-1 border-t border-border pt-4 text-sm font-semibold text-primary-darker hover:text-primary-dark">View
                            details <span aria-hidden="true">→</span></a>
                    </li>
                    <li
                        class="group relative flex flex-col overflow-hidden rounded-2xl border border-border bg-surface p-6 shadow-sm transition hover:-translate-y-1 hover:border-primary/40 hover:shadow-lg">
                        <span
                            class="pointer-events-none absolute right-6 top-5 select-none font-heading text-5xl font-bold text-border"
                            aria-hidden="true">03</span>
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary text-ink shadow-sm"
                            aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                                <line x1="12" y1="18" x2="12.01" y2="18"></line>
                            </svg>
                        </span>
                        <h3 class="mt-5 font-heading text-xl font-semibold text-ink">
                            Mobile App Development
                        </h3>
                        <p class="mt-2 text-sm text-slate">
                            Native and cross-platform apps that put your business in your
                            customers’ hands.
                        </p>
                        <a href="{{ route('services.show', 'mobile-app-development') }}"
                            class="mt-6 inline-flex items-center gap-1 border-t border-border pt-4 text-sm font-semibold text-primary-darker hover:text-primary-dark">View
                            details <span aria-hidden="true">→</span></a>
                    </li>
                </ul>
            </div>
        </section>

        <!-- ===== Featured projects (TASK-006, REQ-004) ===== -->
        <section class="relative overflow-hidden bg-ink text-white" aria-labelledby="projects-title">
            <div class="dot-grid-light pointer-events-none absolute inset-0 opacity-40" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-24 top-1/3 h-96 w-96 rounded-full bg-primary/10 blur-3xl"
                aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between" data-reveal>
                    <div>
                        <p class="section-eyebrow section-eyebrow--light">
                            Selected work
                        </p>
                        <h2 id="projects-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                            Featured projects
                        </h2>
                        <p class="mt-3 text-base text-orange-100/80 sm:text-lg">
                            A selection of work we’re proud of.
                        </p>
                    </div>
                    <a href="{{ route('projects.index') }}"
                        class="btn btn-sm self-start border border-white/25 bg-transparent text-white hover:bg-white/10 sm:self-auto">All
                        projects</a>
                </div>

                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3" data-reveal-group>
                    <article
                        class="group overflow-hidden rounded-2xl bg-surface text-ink shadow-lg transition hover:-translate-y-1">
                        <div class="relative overflow-hidden">
                            <img src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Fintech+Platform"
                                alt="Fintech analytics platform" width="600" height="400"
                                class="card-media transition duration-300 group-hover:scale-[1.03]" loading="lazy" />
                            <span class="badge badge-primary absolute left-4 top-4">Web Development</span>
                        </div>
                        <div class="card-body">
                            <h3 class="font-heading text-lg font-semibold text-ink">
                                Fintech Analytics Platform
                            </h3>
                            <p class="card-text mt-2">
                                A real-time analytics dashboard for a financial services
                                client.
                            </p>
                            <a href="{{ route('projects.show', 'project-one') }}" class="btn btn-ghost btn-sm mt-4">View
                                details →</a>
                        </div>
                    </article>
                    <article
                        class="group overflow-hidden rounded-2xl bg-surface text-ink shadow-lg transition hover:-translate-y-1">
                        <div class="relative overflow-hidden">
                            <img src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Inventory+System"
                                alt="Inventory management system" width="600" height="400"
                                class="card-media transition duration-300 group-hover:scale-[1.03]" loading="lazy" />
                            <span class="badge badge-primary absolute left-4 top-4">Custom Software Development</span>
                        </div>
                        <div class="card-body">
                            <h3 class="font-heading text-lg font-semibold text-ink">
                                Inventory Management System
                            </h3>
                            <p class="card-text mt-2">
                                A custom stock and order system for a growing retailer.
                            </p>
                            <a href="{{ route('projects.show', 'project-two') }}" class="btn btn-ghost btn-sm mt-4">View
                                details →</a>
                        </div>
                    </article>
                    <article
                        class="group overflow-hidden rounded-2xl bg-surface text-ink shadow-lg transition hover:-translate-y-1">
                        <div class="relative overflow-hidden">
                            <img src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Field+Service+App"
                                alt="Field service mobile app" width="600" height="400"
                                class="card-media transition duration-300 group-hover:scale-[1.03]" loading="lazy" />
                            <span class="badge badge-primary absolute left-4 top-4">Mobile App Development</span>
                        </div>
                        <div class="card-body">
                            <h3 class="font-heading text-lg font-semibold text-ink">
                                Field Service Mobile App
                            </h3>
                            <p class="card-text mt-2">
                                A mobile app that coordinates field teams in real time.
                            </p>
                            <a href="{{ route('projects.show', 'project-three') }}"
                                class="btn btn-ghost btn-sm mt-4">View details →</a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- ===== Stats (TASK-007, REQ-006) ===== -->
        <section class="relative overflow-hidden" style="background: linear-gradient(135deg, #9a3412 0%, #c2410c 100%)"
            aria-labelledby="stats-title">
            <div class="dot-grid-light pointer-events-none absolute inset-0 opacity-40" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-16 lg:px-8">
                <div class="flex justify-center" data-reveal>
                    <p class="section-eyebrow section-eyebrow--on-brand">
                        By the numbers
                    </p>
                </div>
                <h2 id="stats-title" class="sr-only">Our achievements</h2>
                <dl class="grid grid-cols-2 gap-y-10 lg:grid-cols-4 lg:gap-y-0" data-reveal-group>
                    <div
                        class="flex flex-col items-center px-4 text-center lg:border-l lg:border-white/20 lg:first:border-l-0">
                        <dt class="order-2 mt-2 text-sm font-medium text-orange-100">
                            Projects delivered
                        </dt>
                        <dd class="order-1 font-heading text-4xl font-bold text-white sm:text-5xl">
                            <span data-count="50">50</span><span class="text-orange-200">+</span>
                        </dd>
                    </div>
                    <div
                        class="flex flex-col items-center px-4 text-center lg:border-l lg:border-white/20 lg:first:border-l-0">
                        <dt class="order-2 mt-2 text-sm font-medium text-orange-100">
                            Happy clients
                        </dt>
                        <dd class="order-1 font-heading text-4xl font-bold text-white sm:text-5xl">
                            <span data-count="50">50</span><span class="text-orange-200">+</span>
                        </dd>
                    </div>
                    <div
                        class="flex flex-col items-center px-4 text-center lg:border-l lg:border-white/20 lg:first:border-l-0">
                        <dt class="order-2 mt-2 text-sm font-medium text-orange-100">
                            Years of experience
                        </dt>
                        <dd class="order-1 font-heading text-4xl font-bold text-white sm:text-5xl">
                            <span data-count="5">5</span><span class="text-orange-200">+</span>
                        </dd>
                    </div>
                    <div
                        class="flex flex-col items-center px-4 text-center lg:border-l lg:border-white/20 lg:first:border-l-0">
                        <dt class="order-2 mt-2 text-sm font-medium text-orange-100">
                            Service areas
                        </dt>
                        <dd class="order-1 font-heading text-4xl font-bold text-white sm:text-5xl">
                            <span data-count="5">5</span>
                        </dd>
                    </div>
                </dl>
            </div>
        </section>

        <!-- ===== Testimonials preview (TASK-007, REQ-007) ===== -->
        <section class="relative overflow-hidden border-y border-border bg-cloud" aria-labelledby="testimonials-title">
            <div class="dot-grid pointer-events-none absolute inset-0 opacity-70" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between" data-reveal>
                    <div>
                        <p class="section-eyebrow">Client stories</p>
                        <h2 id="testimonials-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                            What clients say
                        </h2>
                        <p class="mt-3 text-base text-slate sm:text-lg">
                            Trusted by businesses to deliver real results.
                        </p>
                    </div>
                    <a href="{{ route('testimonials') }}" class="btn btn-secondary btn-sm self-start sm:self-auto">All
                        testimonials</a>
                </div>

                <div data-reveal-group
                    class="testimonial-scroll mt-12 flex snap-x snap-mandatory gap-4 overflow-x-auto pb-2 md:grid md:grid-cols-3 md:gap-6 md:overflow-visible md:pb-0">
                    <figure class="relative flex flex-col rounded-2xl border border-border bg-surface p-6 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="pointer-events-none absolute right-5 top-5 h-9 w-9 text-primary-light"
                            aria-hidden="true">
                            <path
                                d="M10 11H6.5c0-2 1-3.1 3-3.4l-.4-2.1C5.3 6.1 4 8.3 4 11.5V18h6v-7zm10 0h-3.5c0-2 1-3.1 3-3.4l-.4-2.1c-3.8.6-5.1 2.8-5.1 6V18h6v-7z" />
                        </svg>
                        <div class="rating" aria-label="Rated 5 out of 5">
                            <span aria-hidden="true">★★★★★</span>
                        </div>
                        <blockquote class="mt-4 flex-1 text-slate">
                            “TechWizi delivered our platform ahead of schedule and the
                            quality was outstanding.”
                        </blockquote>
                        <figcaption class="mt-5 flex items-center gap-3 border-t border-border pt-5">
                            <span
                                class="flex h-11 w-11 items-center justify-center rounded-full bg-primary-light font-heading text-sm font-bold text-primary-darker"
                                aria-hidden="true">AK</span>
                            <span>
                                <span class="block font-semibold text-ink">Ayesha Khan</span>
                                <span class="block text-sm text-muted">CTO, FinEdge</span>
                            </span>
                        </figcaption>
                    </figure>

                    <figure class="relative flex flex-col rounded-2xl border border-border bg-surface p-6 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="pointer-events-none absolute right-5 top-5 h-9 w-9 text-primary-light"
                            aria-hidden="true">
                            <path
                                d="M10 11H6.5c0-2 1-3.1 3-3.4l-.4-2.1C5.3 6.1 4 8.3 4 11.5V18h6v-7zm10 0h-3.5c0-2 1-3.1 3-3.4l-.4-2.1c-3.8.6-5.1 2.8-5.1 6V18h6v-7z" />
                        </svg>
                        <div class="rating" aria-label="Rated 5 out of 5">
                            <span aria-hidden="true">★★★★★</span>
                        </div>
                        <blockquote class="mt-4 flex-1 text-slate">
                            “A dependable partner — clear communication and a team that
                            genuinely cares about outcomes.”
                        </blockquote>
                        <figcaption class="mt-5 flex items-center gap-3 border-t border-border pt-5">
                            <span
                                class="flex h-11 w-11 items-center justify-center rounded-full bg-primary-light font-heading text-sm font-bold text-primary-darker"
                                aria-hidden="true">DM</span>
                            <span>
                                <span class="block font-semibold text-ink">David Miller</span>
                                <span class="block text-sm text-muted">Operations Lead, RetailPro</span>
                            </span>
                        </figcaption>
                    </figure>

                    <figure class="relative flex flex-col rounded-2xl border border-border bg-surface p-6 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="pointer-events-none absolute right-5 top-5 h-9 w-9 text-primary-light"
                            aria-hidden="true">
                            <path
                                d="M10 11H6.5c0-2 1-3.1 3-3.4l-.4-2.1C5.3 6.1 4 8.3 4 11.5V18h6v-7zm10 0h-3.5c0-2 1-3.1 3-3.4l-.4-2.1c-3.8.6-5.1 2.8-5.1 6V18h6v-7z" />
                        </svg>
                        <div class="rating" aria-label="Rated 5 out of 5">
                            <span aria-hidden="true">★★★★★</span>
                        </div>
                        <blockquote class="mt-4 flex-1 text-slate">
                            “Our new app transformed how our field teams work. Support has
                            been excellent.”
                        </blockquote>
                        <figcaption class="mt-5 flex items-center gap-3 border-t border-border pt-5">
                            <span
                                class="flex h-11 w-11 items-center justify-center rounded-full bg-primary-light font-heading text-sm font-bold text-primary-darker"
                                aria-hidden="true">PN</span>
                            <span>
                                <span class="block font-semibold text-ink">Priya Nair</span>
                                <span class="block text-sm text-muted">Founder, FieldWorks</span>
                            </span>
                        </figcaption>
                    </figure>
                </div>
                <p class="mt-3 text-center text-xs text-muted md:hidden">
                    Swipe to read more →
                </p>
            </div>
        </section>

        <!-- ===== Contact CTA (TASK-007, REQ-008/009) ===== -->
        <section class="bg-surface" aria-labelledby="cta-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="relative overflow-hidden rounded-3xl bg-ink px-6 py-12 sm:px-12 sm:py-16" data-reveal>
                    <div class="dot-grid-light pointer-events-none absolute inset-0 opacity-30" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-primary/25 blur-3xl"
                        aria-hidden="true"></div>
                    <div class="relative grid gap-10 lg:grid-cols-[1.2fr_1fr] lg:items-center">
                        <div>
                            <p class="section-eyebrow section-eyebrow--light">
                                Start a project
                            </p>
                            <h2 id="cta-title" class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
                                Ready to build something great?
                            </h2>
                            <p class="mt-4 max-w-xl text-base text-orange-100/80 sm:text-lg">
                                Tell us about your project and we’ll get back to you.
                            </p>
                            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                                <a href="{{ route('contact') }}"
                                    class="btn btn-lg bg-primary text-ink hover:bg-primary-dark">Request a service</a>
                                <a href="#"
                                    class="btn btn-lg border border-white/25 bg-white/5 text-white hover:bg-white/10"
                                    data-site-href="phone">Call <span data-site="phone"></span></a>
                            </div>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
                            <p class="text-xs font-semibold uppercase tracking-widest text-orange-200">
                                Prefer email?
                            </p>
                            <a href="#"
                                class="mt-2 block break-words font-heading text-lg font-semibold text-white underline decoration-primary decoration-2 underline-offset-4 hover:text-orange-100"
                                data-site-href="email"><span data-site="email"></span></a>
                            <p class="mt-4 text-sm text-orange-100/70">
                                Reach out and our team will take it from there.
                            </p>
                            <a href="{{ route('contact') }}"
                                class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-primary hover:text-primary-dark">Go
                                to contact page <span aria-hidden="true">→</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>
@endsection
