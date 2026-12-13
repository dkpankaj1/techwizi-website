@extends('layouts.app')

@section('title', 'Office IT Infrastructure Upgrade — TechWizi Projects')
@section('description',
    'Case study: a network, cloud and backup modernisation project delivered by TechWizi for a
    60-seat office — structured cabling, managed Wi-Fi and tested recovery.')
@section('og_title', 'Web Development — Wizi')
@section('og_description', 'Responsive, fast-loading websites and web applications built with modern standards.')
@section('og_type', 'website')

@section('content')
    <main id="main" data-animate="auto">

        <!-- ===== Detail hero (REQ-023, REQ-024) ===== -->
        <section class="relative overflow-hidden bg-ink text-white" aria-labelledby="service-title">
            <div class="hero-grid pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-primary/25 blur-3xl"
                aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-primary-darker/40 blur-3xl"
                aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
                <nav aria-label="Breadcrumb" class="mb-3 text-sm text-orange-100/80">
                    <ol class="flex flex-wrap items-center gap-2">
                        <li><a href="{{ route('home') }}" class="hover:underline">Home</a></li>
                        <li aria-hidden="true">/</li>
                        <li>
                            <a href="{{ route('projects.index') }}" class="hover:underline">Projects</a>
                        </li>
                        <li aria-hidden="true">/</li>
                        <li>
                            <span aria-current="page">Office IT Infrastructure Upgrade</span>
                        </li>
                    </ol>
                </nav>
                <p
                    class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest text-orange-100">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                    Case study
                </p>
                <h1 id="service-title" class="mt-4 max-w-3xl text-3xl font-bold leading-[1.1] tracking-tight sm:text-4xl">
                    Office IT Infrastructure Upgrade
                </h1>
                <p class="mt-4 max-w-2xl text-base text-orange-100/80 sm:text-lg">
                    A full network, cloud and backup refresh for a 60-seat office,
                    delivered over a single weekend with no lost working days.
                </p>
                <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('contact') }}" class="btn btn-lg bg-primary text-ink hover:bg-primary-dark">Start a
                        similar project</a>
                    <a href="{{ route('projects.index') }}"
                        class="btn btn-lg border border-white/25 bg-white/5 text-white hover:bg-white/10">All projects</a>
                </div>
            </div>
        </section>

        <!-- ===== Featured image + description (REQ-024, REQ-025) ===== -->
        <section class="service-overview bg-surface" aria-labelledby="overview-title">
            <div
                class="mx-auto grid max-w-7xl gap-12 px-4 py-16 sm:px-6 sm:py-24 lg:grid-cols-2 lg:items-center lg:gap-16 lg:px-8">
                <img src="https://placehold.co/800x600/dbeafe/1e3a8a?text=Office+IT"
                    alt="Network cabinet and server equipment after the office upgrade" width="800" height="600"
                    class="h-72 w-full object-cover sm:h-96" loading="lazy" />
                <div>
                    <p class="section-eyebrow">Overview · IT Solutions</p>
                    <h2 id="overview-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        From dropouts and tape backups to a reliable foundation
                    </h2>
                    <p class="mt-4 text-slate">
                        A growing professional services office had outgrown its network:
                        Wi-Fi dropped in meeting rooms, file shares were slow and backups
                        had never been restored in anger.
                    </p>
                    <p class="mt-3 text-slate">
                        We replaced the switching and Wi-Fi, migrated file storage to
                        cloud services, and put tested daily backups in place — then
                        documented everything for the internal team.
                    </p>
                    <dl class="mt-6 grid gap-3 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-muted">Category</dt>
                            <dd class="font-semibold text-ink">IT Solutions</dd>
                        </div>
                        <div>
                            <dt class="text-muted">Duration</dt>
                            <dd class="font-semibold text-ink">3 weeks</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </section>

        <!-- ===== Gallery (REQ-039) ===== -->
        <section class="border-y border-border bg-cloud" aria-labelledby="gallery-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <div class="flex justify-center">
                        <p class="section-eyebrow">Gallery</p>
                    </div>
                    <h2 id="gallery-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        Project gallery
                    </h2>
                    <p class="mt-3 text-slate">Photos from the rollout.</p>
                </div>
                <div class="gallery mt-10">
                    <img src="https://placehold.co/800x600/ffedd5/c2410c?text=Network+Cabinet"
                        alt="New network cabinet with structured cabling" width="800" height="600" loading="lazy" />
                    <img src="https://placehold.co/800x600/ffedd5/c2410c?text=Wi-Fi+Access+Point"
                        alt="Ceiling-mounted Wi-Fi access point in an office" width="800" height="600"
                        loading="lazy" />
                    <img src="https://placehold.co/800x600/ffedd5/c2410c?text=Backup+Dashboard"
                        alt="Backup status dashboard showing successful jobs" width="800" height="600"
                        loading="lazy" />
                </div>
            </div>
        </section>

        <!-- ===== What we delivered ===== -->
        <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16" aria-labelledby="delivered-title">
            <div class="grid gap-10 lg:grid-cols-2 lg:items-start">
                <div>
                    <p class="section-eyebrow">Scope</p>
                    <h2 id="delivered-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        What we delivered
                    </h2>
                    <ul class="benefit-list mt-6 space-y-4">
                        <li class="flex gap-3">
                            <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                            <span class="text-slate">New switching, structured cabling and managed Wi-Fi.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                            <span class="text-slate">File storage migrated to cloud services with access
                                rules.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                            <span class="text-slate">Daily backups with a documented, tested restore
                                process.</span>
                        </li>
                        <li class="flex gap-3">
                            <span class="text-primary-darker font-bold" aria-hidden="true">✓</span>
                            <span class="text-slate">Handover session and as-built notes for the internal
                                team.</span>
                        </li>
                    </ul>
                </div>
                <div class="rounded-2xl bg-ink p-8 text-white">
                    <h3 class="font-heading text-xl font-semibold text-white">
                        Need something similar?
                    </h3>
                    <p class="mt-2 text-orange-100/80">
                        Tell us what’s slowing your team down and we’ll assess the
                        infrastructure.
                    </p>
                    <a href="{{ route('contact') }}" class="btn btn-primary mt-6">Discuss IT support</a>
                </div>
            </div>
        </section>

        <!-- ===== Client review / completion certificate ===== -->
        <section class="relative overflow-hidden border-y border-orange-100 bg-primary-light/60"
            aria-labelledby="client-review-title">
            <div class="dot-grid pointer-events-none absolute inset-0" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="mx-auto max-w-4xl">
                    <div
                        class="relative overflow-hidden rounded-3xl border-2 border-primary/25 bg-surface p-6 shadow-xl sm:p-10">
                        <span class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-primary to-primary-darker"
                            aria-hidden="true"></span>
                        <div class="flex flex-col gap-6 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p class="section-eyebrow">Client feedback</p>
                                <h2 id="client-review-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                                    Delivered and signed off
                                </h2>
                                <p class="mt-2 text-sm text-muted">Project completion certificate</p>
                            </div>
                            <div
                                class="flex items-center gap-3 rounded-2xl border border-orange-100 bg-primary-light/70 px-4 py-3">
                                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-primary text-ink"
                                    aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </span>
                                <span>
                                    <span class="block font-heading text-sm font-bold text-ink">Project completed</span>
                                    <span class="block text-xs text-muted">Delivered in 3 weeks</span>
                                </span>
                            </div>
                        </div>

                        <figure class="mt-8">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="h-10 w-10 text-primary-light" aria-hidden="true">
                                <path
                                    d="M10 11H6.5c0-2 1-3.1 3-3.4l-.4-2.1C5.3 6.1 4 8.3 4 11.5V18h6v-7zm10 0h-3.5c0-2 1-3.1 3-3.4l-.4-2.1c-3.8.6-5.1 2.8-5.1 6V18h6v-7z" />
                            </svg>
                            <blockquote class="mt-4 font-heading text-xl font-medium leading-relaxed text-ink sm:text-2xl">
                                “The migration happened over a weekend and nobody noticed anything except
                                that everything got faster.”
                            </blockquote>
                            <figcaption
                                class="mt-8 flex flex-col gap-6 border-t border-border pt-6 sm:flex-row sm:items-end sm:justify-between">
                                <div>
                                    <span class="block font-heading text-lg font-bold text-ink">Daniel Sorensen</span>
                                    <span class="block text-sm text-muted">Managing Partner, Halden &amp; Co.</span>
                                </div>
                                <div class="sm:text-right">
                                    <span
                                        class="block text-xs font-semibold uppercase tracking-widest text-muted">Project</span>
                                    <span class="block text-sm font-semibold text-ink">Office IT Infrastructure
                                        Upgrade</span>
                                </div>
                            </figcaption>
                        </figure>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== Related projects (REQ-044) ===== -->
        <section class="border-y border-border bg-cloud" aria-labelledby="related-title">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <div class="flex justify-center">
                        <p class="section-eyebrow">More work</p>
                    </div>
                    <h2 id="related-title" class="text-3xl font-bold tracking-tight sm:text-4xl">
                        Related projects
                    </h2>
                    <p class="mt-3 text-slate">
                        More work from our IT and security teams.
                    </p>
                </div>
                <ul class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <li class="card">
                        <div class="card-body">
                            <span class="badge badge-primary mb-2">CCTV &amp; Security Solutions</span>
                            <h3 class="card-title">Retail Security Rollout</h3>
                            <p class="card-text">
                                Multi-branch surveillance and access control for a retail
                                chain.
                            </p>
                            <a href="{{ route('projects.show', 'project-four') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <span class="badge badge-primary mb-2">Web Development</span>
                            <h3 class="card-title">Fintech Analytics Platform</h3>
                            <p class="card-text">
                                A real-time analytics dashboard for a financial services
                                client.
                            </p>
                            <a href="{{ route('projects.show', 'project-one') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>
                    <li class="card">
                        <div class="card-body">
                            <span class="badge badge-primary mb-2">Mobile App Development</span>
                            <h3 class="card-title">Field Service Mobile App</h3>
                            <p class="card-text">
                                A mobile app that coordinates field teams in real time.
                            </p>
                            <a href="{{ route('projects.show', 'project-three') }}"
                                class="btn btn-ghost btn-sm mt-4 self-start">View details →</a>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

    </main>
@endsection
