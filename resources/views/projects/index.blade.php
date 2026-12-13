@extends('layouts.app')

@section('title', 'Projects — TechWizi | Web, Software &amp; IT Solutions')
@section('description',
    'Explore TechWizi projects — web platforms, custom software, mobile apps, security systems and
    IT infrastructure delivered for growing businesses.')
@section('og_title', 'Projects — Wizi')
@section('og_description', 'Web platforms, custom software, mobile apps, security systems and IT infrastructure.')
@section('og_type', 'website')

@section('content')
    <main id="main" data-animate="auto">

        <!-- ===== Page hero ===== -->
        <section class="relative overflow-hidden bg-ink text-white" aria-labelledby="projects-hero-title">
            <div class="hero-grid pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-primary/25 blur-3xl"
                aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-primary-darker/40 blur-3xl"
                aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-10 text-center sm:px-6 sm:py-12 lg:px-8">
                <p
                    class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-orange-100">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                    Our Projects
                </p>
                <h1 id="projects-hero-title"
                    class="mx-auto mt-4 max-w-4xl text-3xl font-bold leading-[1.1] tracking-tight sm:text-4xl lg:text-5xl">
                    Work we’ve <span class="text-primary">delivered</span>
                </h1>
                <p class="mx-auto mt-4 max-w-2xl text-base text-orange-100/80 sm:text-lg">
                    A selection of platforms, systems and installations built for
                    clients across web, software, mobile, security and IT.
                </p>
                <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                    <a href="#projects-list" class="btn btn-lg bg-primary text-ink hover:bg-primary-dark">Browse projects
                        →</a>
                    <a href="{{ route('contact') }}"
                        class="btn btn-lg border border-white/25 bg-white/5 text-white hover:bg-white/10">Start a
                        project</a>
                </div>
            </div>
        </section>

        <!-- ===== Projects listing + category filter (REQ-031…036) ===== -->
        <section id="projects-list" class="scroll-mt-24 bg-surface" aria-labelledby="projects-list-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="max-w-2xl">
                    <p class="section-eyebrow">Our work</p>
                    <h2 id="projects-list-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        Recent projects
                    </h2>
                    <p class="mt-4 text-base text-slate sm:text-lg">
                        Filter by service category to see related work.
                    </p>
                </div>

                <div class="mt-8 flex justify-center">
                    <div class="flex flex-wrap justify-center gap-2" role="group" aria-label="Filter projects by category"
                        data-filter-group>
                        <button type="button" class="filter-btn" data-filter="all" aria-pressed="true">
                            All
                        </button>
                        <button type="button" class="filter-btn" data-filter="web-development" aria-pressed="false">
                            Web Development
                        </button>
                        <button type="button" class="filter-btn" data-filter="custom-software-development"
                            aria-pressed="false">
                            Custom Software
                        </button>
                        <button type="button" class="filter-btn" data-filter="mobile-app-development" aria-pressed="false">
                            Mobile Apps
                        </button>
                        <button type="button" class="filter-btn" data-filter="cctv-security-solutions"
                            aria-pressed="false">
                            CCTV &amp; Security
                        </button>
                        <button type="button" class="filter-btn" data-filter="it-solutions" aria-pressed="false">
                            IT Solutions
                        </button>
                    </div>
                </div>

                <p class="mt-4 text-center text-sm text-muted" role="status" aria-live="polite" data-filter-status>
                    5 projects shown
                </p>

                <ul class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3" data-project-list>
                    <!-- Project 1: Fintech Analytics Platform (Web Development) -->
                    <li class="card" data-category="web-development">
                        <img src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Fintech+Platform"
                            alt="Fintech analytics platform dashboard" width="600" height="400" class="card-media"
                            loading="lazy" />
                        <div class="card-body flex flex-col">
                            <span class="badge badge-primary mb-2">Web Development</span>
                            <h3 class="card-title">Fintech Analytics Platform</h3>
                            <p class="card-text">
                                A real-time analytics dashboard for a financial services client.
                            </p>
                            <a href="{{ route('projects.show', 'project-one') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>

                    <!-- Project 2: Inventory Management System (Custom Software) -->
                    <li class="card" data-category="custom-software-development">
                        <img src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Inventory+System"
                            alt="Inventory management system interface" width="600" height="400" class="card-media"
                            loading="lazy" />
                        <div class="card-body flex flex-col">
                            <span class="badge badge-primary mb-2">Custom Software Development</span>
                            <h3 class="card-title">Inventory Management System</h3>
                            <p class="card-text">
                                A custom stock and order system for a growing retailer.
                            </p>
                            <a href="{{ route('projects.show', 'project-two') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>

                    <!-- Project 3: Field Service Mobile App (Mobile Apps) -->
                    <li class="card" data-category="mobile-app-development">
                        <img src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Field+Service+App"
                            alt="Field service mobile app on a phone" width="600" height="400" class="card-media"
                            loading="lazy" />
                        <div class="card-body flex flex-col">
                            <span class="badge badge-primary mb-2">Mobile App Development</span>
                            <h3 class="card-title">Field Service Mobile App</h3>
                            <p class="card-text">
                                A mobile app that coordinates field teams in real time.
                            </p>
                            <a href="{{ route('projects.show', 'project-three') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>

                    <!-- Project 4: Retail Security Rollout (CCTV & Security) -->
                    <li class="card" data-category="cctv-security-solutions">
                        <img src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Retail+Security"
                            alt="CCTV coverage installed across a retail store" width="600" height="400"
                            class="card-media" loading="lazy" />
                        <div class="card-body flex flex-col">
                            <span class="badge badge-primary mb-2">CCTV &amp; Security Solutions</span>
                            <h3 class="card-title">Retail Security Rollout</h3>
                            <p class="card-text">
                                Multi-branch surveillance and access control for a retail chain.
                            </p>
                            <a href="{{ route('projects.show', 'project-four') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>

                    <!-- Project 5: Office IT Infrastructure Upgrade (IT Solutions) -->
                    <li class="card" data-category="it-solutions">
                        <img src="https://placehold.co/600x400/dbeafe/1e3a8a?text=Office+IT"
                            alt="Network and server equipment for an office upgrade" width="600" height="400"
                            class="card-media" loading="lazy" />
                        <div class="card-body flex flex-col">
                            <span class="badge badge-primary mb-2">IT Solutions</span>
                            <h3 class="card-title">Office IT Infrastructure Upgrade</h3>
                            <p class="card-text">
                                Network, cloud and backup modernisation for a 60-seat office.
                            </p>
                            <a href="{{ route('projects.show', 'project-five') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>
                </ul>

                <!-- Empty state (EC-10) — shown only if a filter matches nothing -->
                <p class="mt-10 text-center text-slate" data-project-empty hidden>
                    No projects in this category yet. Try another filter or
                    <button type="button" class="text-primary-darker font-semibold underline" data-filter-reset>
                        show all projects</button>.
                </p>
            </div>
        </section>

        <!-- ===== CTA ===== -->
        <section class="border-y border-border bg-cloud" aria-labelledby="projects-cta-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="relative overflow-hidden rounded-3xl bg-ink px-6 py-12 text-center sm:px-12 sm:py-16">
                    <div class="dot-grid-light pointer-events-none absolute inset-0 opacity-30" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-primary/25 blur-3xl"
                        aria-hidden="true"></div>
                    <div class="relative mx-auto max-w-2xl">
                        <div class="flex justify-center">
                            <p class="section-eyebrow section-eyebrow--light">
                                Start a project
                            </p>
                        </div>
                        <h2 id="projects-cta-title" class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
                            Have a project in mind?
                        </h2>
                        <p class="mt-4 text-base text-orange-100/80 sm:text-lg">
                            Tell us what you’re building and we’ll show you how we can help.
                        </p>
                        <a href="{{ route('contact') }}"
                            class="btn btn-lg bg-primary text-ink hover:bg-primary-dark mt-8">Start a conversation</a>
                    </div>
                </div>
            </div>
        </section>

    </main>
@endsection
